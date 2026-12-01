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
        Schema::create('pesan_chat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chats_id')->constrained('chats')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('isi_pesan');
            $table->string('jenis_pesan', 20)->default('text');
            $table->timestamp('dibaca_pada')->nullable();
            $table->timestamps();
            $table->index(['chats_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesan_chat');
    }
};
