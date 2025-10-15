<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ubicaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dispositivo_id')->constrained('dispositivos')->cascadeOnDelete();
            $table->decimal('lat', 10, 6)->nullable();
            $table->decimal('lng', 10, 6)->nullable();
            $table->decimal('velocidad_kmh', 6, 2)->nullable();
            $table->unsignedSmallInteger('rumbo')->nullable();
            $table->unsignedTinyInteger('sats')->nullable();
            $table->dateTime('fecha_gps')->nullable();
            $table->longText('payload_hex');      // trama cruda para depurar
            $table->dateTime('recibido_at');
            $table->timestamps();
            $table->index(['dispositivo_id', 'fecha_gps']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('ubicaciones');
    }
};
