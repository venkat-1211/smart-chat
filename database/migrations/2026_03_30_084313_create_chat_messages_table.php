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
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_session_id');
            $table->foreignId('user_id');
            $table->text('message');
            $table->enum('message_type', ['text', 'emoj', 'file_upload', 'video']);
            $table->tinyInteger('delete_for_everyone')->default('0')->comment('1 is deleted');
            $table->tinyInteger('is_read')->default('0')->comment('1 is readed');
            $table->tinyInteger('is_forward')->default('0')->comment('1 is forwarded');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
