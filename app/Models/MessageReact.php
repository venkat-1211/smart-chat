<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageReact extends Model
{
    protected $fillable = [
        'chat_message_id',
        'react',
        'user_id',
    ];
}
