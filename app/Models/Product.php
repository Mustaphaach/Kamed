<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'unit',
        'image',
        'images',
        'badge',
        'stock',
        'is_featured',
        'is_active',
        'order',
        // Extended fields
        'subtitle',
        'type',
        'volume',
        'usage',
        'artikel_nr',
        'gallery_images',
        'certifications',
        'badges',
        'technical_specs',
        'datasheet_url',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'images' => 'array',
        'gallery_images' => 'array',
        'certifications' => 'array',
        'badges' => 'array',
        'technical_specs' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Auto-generate slug
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}