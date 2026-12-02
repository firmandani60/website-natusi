<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminNotification extends Model
{
    protected $fillable = [
        'type',
        'title',
        'description',
        'target_route',
        'is_unread',
    ];

    protected function casts(): array
    {
        return [
            'is_unread' => 'boolean',
        ];
    }
}
