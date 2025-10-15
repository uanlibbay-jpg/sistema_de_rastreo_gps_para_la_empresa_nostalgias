<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('operadoras', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 120);
            $table->string('apellido', 120)->nullable();
            $table->string('ci', 30)->unique();
            $table->string('celular', 30)->nullable();
            $table->date('fecha_ingreso'); 
            $table->enum('horario', ['mañana', 'tarde', 'noche']); // turnos fijos


            
            $table->string('foto')->nullable(); // ruta en storage/app/public/operadoras
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operadoras');
    }
};
