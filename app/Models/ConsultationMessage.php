<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConsultationMessage extends Model
{
    protected $fillable = [
        'sender',
        'company',
        'email',
        'phone',
        'service',
        'source',
        'subject',
        'body',
        'status',
    ];

    public function replies(): HasMany
    {
        return $this->hasMany(MessageReply::class)->orderBy('created_at');
    }
}
