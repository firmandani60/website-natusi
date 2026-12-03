<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteVisit extends Model
{
    protected $fillable = [
        'session_id',
        'ip_hash',
        'page_path',
    ];
}
