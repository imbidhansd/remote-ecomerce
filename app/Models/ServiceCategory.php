<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    protected $fillable = [
        'icon',
        'name',
        'description',
        'status',
    ];

    protected $casts = [
        'status' => 'integer',
    ];
}
