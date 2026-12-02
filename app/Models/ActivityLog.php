<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $fillable = ['user_name', 'action', 'badge'];

    public static function record(string $action, string $badge): void
    {
        static::create([
            'user_name' => Auth::user()?->name ?? 'Arif Rahkman Hadi',
            'action' => $action,
            'badge' => $badge,
        ]);
    }
}
