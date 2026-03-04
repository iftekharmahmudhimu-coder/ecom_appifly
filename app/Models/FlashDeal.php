<?php

namespace App\Models;

use App\Services\FileUploadService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlashDeal extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'minimum_discount',
        'starts_at',
        'ends_at',
        'description',
        'thumbnail',
        'is_active',
    ];

    protected $casts = [
        'minimum_discount' => 'decimal:2',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'thumbnail_url',
    ];

    public function getThumbnailUrlAttribute(): string
    {
        return FileUploadService::getFileUrl($this->thumbnail);
    }
}
