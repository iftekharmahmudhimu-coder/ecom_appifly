<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteMenu extends Model
{
    use HasFactory;

    protected $fillable = [
        'navigation_label',
        'open_in',
        'custom_page_id',
        'custom_url',
        'is_active',
        'position',
    ];
}

