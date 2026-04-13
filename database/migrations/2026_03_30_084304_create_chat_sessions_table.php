<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->json('data');
            $table->tinyInteger('is_typing')->default(0)->comment('1 is typing. 0 is no typing');  // 1 is typing. 0 is no typing
            $table->tinyInteger('chat_type')->default(1)->comment('1 is duo chat, 2 is group chat');  // 1 is duo chat, 2 is group chat 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_sessions');
    }
};
