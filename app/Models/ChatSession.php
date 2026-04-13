<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatSession extends Model
{

    protected $casts = [
        'data' => 'array',
    ];
    protected $fillable = ['data', 'is_typing', 'chat_type'];

}
