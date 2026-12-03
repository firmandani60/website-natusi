<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeAboutContent extends Model
{
    protected $fillable = [
        'lang',
        'hero_eyebrow',
        'hero_title',
        'hero_subtitle',
        'hero_cta_primary',
        'hero_cta_secondary',
        'logo_path',
        'hero_background_path',
        'about_badge',
        'about_title',
        'about_desc',
        'about_years',
        'about_projects',
        'about_clients',
        'cta_banner_title',
        'cta_banner_subtitle',
    ];
}
