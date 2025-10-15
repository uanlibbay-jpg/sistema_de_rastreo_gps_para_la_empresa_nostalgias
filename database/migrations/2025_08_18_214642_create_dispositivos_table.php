<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dispositivos', function (Blueprint $table) {
            $table->id();

            $table->string('imei', 30)->unique();          // Identificador del GPS
            $table->string('numero_serie', 50)->nullable(); // Serie física del equipo
            $table->string('tipo', 30)->default('GPS');     // GPS, AVL, OBD, etc.
            $table->enum('estado', ['activo','inactivo','mantenimiento'])->default('activo');
            $table->timestamp('asignado_at')->nullable();   // cuándo se asignó a un móvil
            $table->text('descripcion')->nullable();        // notas

            // Enlace opcional a Vehículo
            $table->unsignedBigInteger('vehiculo_id')->nullable();
            $table->foreign('vehiculo_id')
                  ->references('id')->on('vehiculos')
                  ->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispositivos');
    }
};
