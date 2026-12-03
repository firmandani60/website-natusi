<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'category',
        'title',
        'title_en',
        'description',
        'description_en',
        'icon',
        'items',
        'items_en',
        'is_active',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'items_en' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }
}
