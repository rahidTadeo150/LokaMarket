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
        Schema::create('chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('toko_id')->constrained('toko')->cascadeOnDelete();
            $table->timestamp('last_message_at')->nullable();
            $table->timestamp('dihapus_customer_pada')->nullable();
            $table->timestamp('dihapus_seller_pada')->nullable();
            $table->timestamps();
            $table->unique(['customer_id', 'toko_id'], 'chats_customer_toko_unique');
            $table->index('last_message_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};
