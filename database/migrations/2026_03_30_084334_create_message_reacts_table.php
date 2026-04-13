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
        Schema::create('message_reacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_message_id');
            $table->string('react');
            $table->foreignId('user_id')->comment('reacted by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('message_reacts');
    }
};
