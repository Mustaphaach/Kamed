<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Actualite;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FrontendController extends Controller
{
    /**
     * Display the home page
     */
    public function home()
    {
        $featuredProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->latest()
            ->take(6)
            ->get();
            
        $latestNews = Actualite::published()
            ->latest('published_at')
            ->take(3)
            ->get();
            
        return view('welcome', compact('featuredProducts', 'latestNews'));
    }

    /**
     * Display Kamed Distribution page with distribution products
     */
    public function kamedDistribution()
    {
        // Get distribution-related categories
        $distributionCategories = Category::where('is_active', true)
            ->whereIn('slug', ['lubrifiants', 'batteries', 'liquides'])
            ->with('products')
            ->get();
            
        // Get all active distribution products
        $products = Product::where('is_active', true)
            ->whereHas('category', function($query) {
                $query->where('is_active', true)
                      ->whereIn('slug', ['lubrifiants', 'batteries', 'liquides']);
            })
            ->with('category')
            ->orderBy('order')
            ->paginate(12);
            
        $categories = Category::where('is_active', true)
            ->whereIn('slug', ['lubrifiants', 'batteries', 'liquides'])
            ->get();
            
        return view('kamed-distribution', compact('products', 'categories', 'distributionCategories'));
    }

    /**
     * Display Kamed Transport page with transport-related products
     */
    public function kamedTransport()
    {
        // Get transport-related categories
        $transportCategories = Category::where('is_active', true)
            ->whereIn('slug', ['carburant', 'location', 'acier'])
            ->with('products')
            ->get();
            
        // Get all active transport products
        $products = Product::where('is_active', true)
            ->whereHas('category', function($query) {
                $query->where('is_active', true)
                      ->whereIn('slug', ['carburant', 'location', 'acier']);
            })
            ->with('category')
            ->orderBy('order')
            ->paginate(12);
            
        $categories = Category::where('is_active', true)
            ->whereIn('slug', ['carburant', 'location', 'acier'])
            ->get();
            
        return view('kamed-transport', compact('products', 'categories', 'transportCategories'));
    }

    /**
     * Display all actualités with filters
     */
    public function actualites(Request $request)
    {
        $query = Actualite::published()->latest('published_at');
        
        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }
        
        // Date filter
        if ($request->has('date') && $request->date) {
            $query->whereDate('published_at', $request->date);
        }
        
        $actualites = $query->paginate(9);
        
        // Get latest actualités for sidebar
        $latestActualites = Actualite::published()
            ->latest('published_at')
            ->take(5)
            ->get();
            
        // Get most viewed actualités
        $popularActualites = Actualite::published()
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();
        
        return view('actualites', compact('actualites', 'latestActualites', 'popularActualites'));
    }

    /**
     * Display single actualité
     */
    public function showActualite($slug)
    {
        $actualite = Actualite::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();
            
        // Increment views
        $actualite->increment('views');
        
        // Get related actualités
        $relatedActualites = Actualite::published()
            ->where('id', '!=', $actualite->id)
            ->latest('published_at')
            ->take(3)
            ->get();
        
        return view('actualite-single', compact('actualite', 'relatedActualites'));
    }

    /**
     * Display contact page
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Store contact form submission
     */
    public function storeContact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être valide.',
            'subject.required' => 'Le sujet est obligatoire.',
            'message.required' => 'Le message est obligatoire.',
            'message.max' => 'Le message ne peut pas dépasser 2000 caractères.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Save to database
        ContactMessage::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Votre message a été envoyé avec succès! Nous vous répondrons dans les plus brefs délais.');
    }

    /**
     * Display single product
     */
    public function showProduct($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with('category')
            ->firstOrFail();
            
        // Get related products from same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();
        
        return view('product-detail-dynamic', compact('product', 'relatedProducts'));
    }

    /**
     * Filter products by category
     */
    public function filterProducts(Request $request)
    {
        $query = Product::where('is_active', true)->with('category');
        
        // Category filter (accepts both slug and ID)
        if ($request->has('category') && $request->category) {
            $categoryValue = $request->category;
            
            // Check if it's a slug or ID
            if (is_numeric($categoryValue)) {
                $query->where('category_id', $categoryValue);
            } else {
                // It's a slug, find the category first
                $category = Category::where('slug', $categoryValue)->first();
                if ($category) {
                    $query->where('category_id', $category->id);
                }
            }
        }
        
        // Type filter
        if ($request->has('type') && $request->type) {
            $query->where('type', 'like', "%{$request->type}%");
        }
        
        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%");
            });
        }
        
        // Price filter
        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }
        
        // Badge filter
        if ($request->has('badge') && $request->badge) {
            $query->where('badge', $request->badge);
        }
        
        $products = $query->orderBy('order')->paginate(12);
        $categories = Category::where('is_active', true)->withCount('products')->get();
        
        return view('products', compact('products', 'categories'));
    }

    /**
     * Display services page
     */
    public function services()
    {
        return view('services');
    }

    /**
     * Display nos filiales page
     */
    public function nosFiliales()
    {
        return view('Nos filiales');
    }

    /**
     * Display les activites page
     */
    public function lesActivites()
    {
        return view('les activite');
    }
}
