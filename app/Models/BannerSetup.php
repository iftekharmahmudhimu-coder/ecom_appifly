<?php

namespace App\Models;

use App\Services\FileUploadService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BannerSetup extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'is_for_own_shop',
        'is_active',
    ];

    protected $casts = [
        'is_for_own_shop' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'image_url',
    ];

    public function getImageUrlAttribute(): string
    {
        return FileUploadService::getFileUrl($this->image);
    }
}
