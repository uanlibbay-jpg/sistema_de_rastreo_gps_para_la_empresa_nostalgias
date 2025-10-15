<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehiculos', function (Blueprint $table) {
            // evita duplicados si ya existe
            if (!Schema::hasColumn('vehiculos', 'conductor_id')) {
                $table->unsignedBigInteger('conductor_id')->nullable()->after('id');

                // Si quieres la FK y la tabla conductors existe:
                // $table->foreign('conductor_id')
                //       ->references('id')->on('conductors')
                //       ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('vehiculos', function (Blueprint $table) {
            // si hay FK, suéltala primero (usa el nombre correcto del índice)
            if (Schema::hasColumn('vehiculos', 'conductor_id')) {
                // Si agregaste la FK arriba, descomenta la línea de abajo y
                // ajusta el nombre si tu gestor generó uno distinto:
                // $table->dropForeign(['conductor_id']);

                $table->dropColumn('conductor_id');
            }
        });
    }
};
