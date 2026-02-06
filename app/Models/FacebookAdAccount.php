<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacebookAdAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'facebook_id',
        'facebook_user_id',
        'account_id',
        'name',
        'account_status',
        'currency',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];
}


