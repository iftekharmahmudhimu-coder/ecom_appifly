<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PusherConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'app_id',
        'app_key',
        'app_secret',
        'app_cluster',
        'is_active',
    ];
}

