<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EduApplicant extends Model
{
    protected $fillable = [
        'name',
        'origin',
        'program',
        'batch',
        'portfolio_url',
        'status',
        'applied_date_label',
    ];
}
