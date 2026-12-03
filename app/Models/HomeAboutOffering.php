<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeAboutOffering extends Model
{
    protected $fillable = [
        'lang',
        'icon',
        'title',
        'description',
        'image_path',
        'sort_order',
    ];
}
