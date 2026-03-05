<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pokemon extends Model
{
    protected $table = 'pokemon';

    protected $fillable = [
        'name',
        'data',
        'is_custom',
    ];

    protected $casts = [
        'data' => 'array',
        'is_custom' => 'boolean',
    ];
}