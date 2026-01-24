<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'sku',
        'price',
        'cost_price',
        'quantity',
        'category_id',
        'sub_category_id',
        'brand_id',
        'color_id',
        'size_id',
        'unit_id',
        'seller_id',
        'is_active',
        'image_url',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Generate slug from name
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = str()->slug($model->name);
            }
        });
    }

    /**
     * Get profit margin
     */
    public function getProfitMarginAttribute()
    {
        if ($this->cost_price == 0) {
            return 0;
        }
        return (($this->price - $this->cost_price) / $this->cost_price) * 100;
    }

    /**
     * Scope to filter active products
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the category this product belongs to
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the subcategory this product belongs to
     */
    public function sub_category()
    {
        return $this->belongsTo(SubCategory::class);
    }

    /**
     * Get the brand of this product
     */
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the color of this product
     */
    public function color()
    {
        return $this->belongsTo(Color::class);
    }

    /**
     * Get the size of this product
     */
    public function size()
    {
        return $this->belongsTo(Size::class);
    }

    /**
     * Get the unit of this product
     */
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Get the seller of this product
     */
    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
}
