<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = [
        'chat_session_id',
        'user_id',
        'message',
        'message_type',
        'delete_for_everyone',
        'is_read',
        'is_forward'
    ];
}
