<?php

namespace App\Models;

use App\Services\FileUploadService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Seller extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'shop_name',
        'shop_slug',
        'shop_description',
        'contact_person',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'bank_account_name',
        'bank_account_number',
        'bank_name',
        'commission_rate',
        'logo_url',
        'banner_url',
        'is_verified',
        'is_active',
        'total_earnings',
        'total_products',
        'total_orders',
        'rating',
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'total_earnings' => 'decimal:2',
        'rating' => 'decimal:2',
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'logo_image_url',
        'banner_image_url',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->shop_slug)) {
                $model->shop_slug = Str::slug($model->shop_name);
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('shop_name') && empty($model->shop_slug)) {
                $model->shop_slug = Str::slug($model->shop_name);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function promoCodes()
    {
        return $this->belongsToMany(PromoCode::class, 'promo_code_seller');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function getLogoImageUrlAttribute(): string
    {
        return FileUploadService::getFileUrl($this->logo_url);
    }

    public function getBannerImageUrlAttribute(): string
    {
        return FileUploadService::getFileUrl($this->banner_url);
    }
}
