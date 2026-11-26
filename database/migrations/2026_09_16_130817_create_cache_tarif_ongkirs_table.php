
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cache_tarif_ongkir', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lokasi_asal_id');
            $table->unsignedBigInteger('lokasi_tujuan_id');
            $table->string('kurir', 30);
            $table->string('service', 50);
            $table->string('deskripsi')->nullable();
            $table->unsignedInteger('berat_gram');
            $table->unsignedBigInteger('biaya');
            $table->string('estimasi')->nullable();
            $table->enum('sumber', [
                'rajaongkir',
                'estimasi_lokal',
            ])->default('rajaongkir');
            $table->timestamp('dihitung_pada')->nullable();
            $table->timestamp('kedaluwarsa_pada')->nullable();
            $table->timestamps();
            $table->unique([
                'lokasi_asal_id',
                'lokasi_tujuan_id',
                'kurir',
                'service',
                'berat_gram',
            ], 'tarif_ongkir_unique');
            $table->index([
                'lokasi_asal_id',
                'lokasi_tujuan_id',
                'kedaluwarsa_pada',
            ], 'tarif_ongkir_route_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cache_tarif_ongkir');
    }
};
