<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('conductors', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 120);
            $table->string('apellido', 120);
            $table->string('ci', 30)->unique();
            $table->string('licencia', 30)->nullable();
            $table->string('celular', 30)->nullable();
            $table->string('numero_movil', 20)->nullable();
            $table->string('foto')->nullable(); // Aquí guardaremos la ruta de la imagen
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conductors');
    }
};
