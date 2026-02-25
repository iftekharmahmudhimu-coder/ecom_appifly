<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FirebaseConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_account_json',
        'is_active',
    ];
}

