<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id();

            // Enlace con conductor (opcional pero recomendado)
            $table->unsignedBigInteger('conductor_id')->nullable();
            $table->foreign('conductor_id')->references('id')->on('conductors')->nullOnDelete();

            // Enlace lógico por numero_movil (lo que tú pediste)
            $table->string('numero_movil', 20)->unique();

            // Datos del vehículo
            $table->string('placa', 20)->unique();
            $table->string('marca', 60);
            $table->string('modelo', 60);
            $table->string('tipo', 60);   // sedan, vagoneta, etc.
            $table->string('color', 40);
            $table->string('foto')->nullable(); // ruta imagen opcional

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
