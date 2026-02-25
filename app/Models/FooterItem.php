<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FooterItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'footer_section_id',
        'label',
        'item_type',
        'value',
        'position',
        'is_active',
    ];
}

