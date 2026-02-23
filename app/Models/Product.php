<?php

namespace App\Models;

use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'sku',
        'price',
        'cost_price',
        'discount_price',
        'quantity',
        'min_order_qty',
        'category_id',
        'sub_category_id',
        'brand_id',
        'color_id',
        'size_id',
        'unit_id',
        'seller_id',
        'approval_status',
        'submitted_by',
        'reviewed_by',
        'reviewed_at',
        'review_note',
        'is_active',
        'image_url',
        'thumbnail',
        'additional_thumbnail',
        'video_type',
        'video_url',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_active' => 'boolean',
        'reviewed_at' => 'datetime',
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
     * Scope to filter approved products.
     */
    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'approved');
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
     * Get all available colors for this product.
     */
    public function colors()
    {
        return $this->belongsToMany(Color::class, 'product_color')
            ->withPivot('extra_price')
            ->withTimestamps();
    }

    /**
     * Get the size of this product
     */
    public function size()
    {
        return $this->belongsTo(Size::class);
    }

    /**
     * Get all available sizes for this product.
     */
    public function sizes()
    {
        return $this->belongsToMany(Size::class, 'product_size')
            ->withPivot('extra_price')
            ->withTimestamps();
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

    /**
     * User who submitted the product.
     */
    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    /**
     * User who reviewed the product request.
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get order items for this product.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
