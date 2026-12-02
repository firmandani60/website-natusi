<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageReply extends Model
{
    protected $fillable = [
        'consultation_message_id',
        'replied_by',
        'channel',
        'body',
    ];

    public function message(): BelongsTo
    {
        return $this->belongsTo(ConsultationMessage::class, 'consultation_message_id');
    }
}
