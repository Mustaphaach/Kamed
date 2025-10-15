<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('description', 'like', '%'.$request->search.'%');
            });
        }

        $products = $query->latest()->paginate(15);
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'type' => 'nullable|string|max:255',
            'volume' => 'nullable|string|max:255',
            'usage' => 'nullable|string|max:500',
            'artikel_nr' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'image' => 'nullable|image|max:2048',
            'gallery_images.*' => 'nullable|image|max:2048',
            'certifications.*' => 'nullable|string|max:255',
            'badges.*' => 'nullable|string|max:255',
            'spec_property.*' => 'nullable|string|max:255',
            'spec_unit.*' => 'nullable|string|max:100',
            'spec_value.*' => 'nullable|string|max:255',
            'spec_standard.*' => 'nullable|string|max:255',
            'datasheet_file' => 'nullable|file|mimes:pdf|max:10240',
            'datasheet_url' => 'nullable|url|max:500',
            'badge' => 'nullable|string|max:50',
            'stock' => 'required|integer|min:0',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Handle main image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Handle gallery images
        $galleryImages = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $galleryImages[] = $image->store('products', 'public');
            }
        }
        $validated['gallery_images'] = $galleryImages;

        // Handle datasheet PDF file upload (priority over URL)
        if ($request->hasFile('datasheet_file')) {
            $pdfPath = $request->file('datasheet_file')->store('datasheets', 'public');
            $validated['datasheet_url'] = asset('storage/' . $pdfPath);
        }

        // Process certifications - filter empty values
        $certifications = array_filter($request->input('certifications', []), fn($value) => !empty($value));
        $validated['certifications'] = array_values($certifications);

        // Process badges - filter empty values
        $badges = array_filter($request->input('badges', []), fn($value) => !empty($value));
        $validated['badges'] = array_values($badges);

        // Process technical specifications
        $technicalSpecs = [];
        $properties = $request->input('spec_property', []);
        $units = $request->input('spec_unit', []);
        $values = $request->input('spec_value', []);
        $standards = $request->input('spec_standard', []);

        for ($i = 0; $i < count($properties); $i++) {
            if (!empty($properties[$i]) || !empty($values[$i])) {
                $technicalSpecs[] = [
                    'property' => $properties[$i] ?? '',
                    'unit' => $units[$i] ?? '',
                    'value' => $values[$i] ?? '',
                    'standard' => $standards[$i] ?? '',
                ];
            }
        }
        $validated['technical_specs'] = $technicalSpecs;

        // Generate unique slug
        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;
        
        // Check if slug exists and append number if needed
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        $validated['slug'] = $slug;

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit créé avec succès avec toutes ses spécifications!');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'type' => 'nullable|string|max:255',
            'volume' => 'nullable|string|max:255',
            'usage' => 'nullable|string|max:500',
            'artikel_nr' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'image' => 'nullable|image|max:2048',
            'gallery_images.*' => 'nullable|image|max:2048',
            'certifications.*' => 'nullable|string|max:255',
            'badges.*' => 'nullable|string|max:255',
            'spec_property.*' => 'nullable|string|max:255',
            'spec_unit.*' => 'nullable|string|max:100',
            'spec_value.*' => 'nullable|string|max:255',
            'spec_standard.*' => 'nullable|string|max:255',
            'datasheet_file' => 'nullable|file|mimes:pdf|max:10240',
            'datasheet_url' => 'nullable|url|max:500',
            'badge' => 'nullable|string|max:50',
            'stock' => 'required|integer|min:0',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Handle main image
        if ($request->hasFile('image')) {
            if ($product->image) {
                \Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            // Delete old gallery images if exists
            if ($product->gallery_images) {
                foreach ($product->gallery_images as $oldImage) {
                    \Storage::disk('public')->delete($oldImage);
                }
            }
            
            $galleryImages = [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryImages[] = $image->store('products', 'public');
            }
            $validated['gallery_images'] = $galleryImages;
        }

        // Handle datasheet PDF file upload (priority over URL)
        if ($request->hasFile('datasheet_file')) {
            // Delete old datasheet if it exists and is stored locally
            if ($product->datasheet_url && str_contains($product->datasheet_url, 'storage/datasheets')) {
                $oldPath = str_replace(asset('storage/'), '', $product->datasheet_url);
                \Storage::disk('public')->delete($oldPath);
            }
            
            $pdfPath = $request->file('datasheet_file')->store('datasheets', 'public');
            $validated['datasheet_url'] = asset('storage/' . $pdfPath);
        }

        // Process certifications - filter empty values
        $certifications = array_filter($request->input('certifications', []), fn($value) => !empty($value));
        $validated['certifications'] = array_values($certifications);

        // Process badges - filter empty values
        $badges = array_filter($request->input('badges', []), fn($value) => !empty($value));
        $validated['badges'] = array_values($badges);

        // Process technical specifications
        $technicalSpecs = [];
        $properties = $request->input('spec_property', []);
        $units = $request->input('spec_unit', []);
        $values = $request->input('spec_value', []);
        $standards = $request->input('spec_standard', []);

        for ($i = 0; $i < count($properties); $i++) {
            if (!empty($properties[$i]) || !empty($values[$i])) {
                $technicalSpecs[] = [
                    'property' => $properties[$i] ?? '',
                    'unit' => $units[$i] ?? '',
                    'value' => $values[$i] ?? '',
                    'standard' => $standards[$i] ?? '',
                ];
            }
        }
        $validated['technical_specs'] = $technicalSpecs;

        // Generate unique slug only if name changed
        if ($validated['name'] !== $product->name) {
            $slug = Str::slug($validated['name']);
            $originalSlug = $slug;
            $counter = 1;
            
            // Check if slug exists (excluding current product) and append number if needed
            while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
            
            $validated['slug'] = $slug;
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit mis à jour avec succès!');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            \Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit supprimé avec succès!');
    }
}

