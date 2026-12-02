<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalDocument extends Model
{
    protected $fillable = [
        'title',
        'authority',
        'number',
        'detail',
        'issued_date',
        'file_path',
        'file_size',
        'is_verified',
        'is_public',
        'stamp_color',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'is_public' => 'boolean',
        ];
    }
}
