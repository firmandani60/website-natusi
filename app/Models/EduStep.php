<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EduStep extends Model
{
    protected $fillable = [
        'step',
        'title',
        'duration',
        'description',
    ];
}
