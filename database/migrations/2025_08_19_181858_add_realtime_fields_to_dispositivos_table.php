<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('dispositivos', function (Blueprint $table) {
            // Verificar si las columnas ya existen antes de crearlas
            if (!Schema::hasColumn('dispositivos', 'last_lat')) {
                $table->decimal('last_lat', 10, 7)->nullable()->after('estado');
            }
            if (!Schema::hasColumn('dispositivos', 'last_lng')) {
                $table->decimal('last_lng', 10, 7)->nullable()->after('last_lat');
            }
            if (!Schema::hasColumn('dispositivos', 'last_fix_at')) {
                $table->dateTime('last_fix_at')->nullable()->after('last_lng');
            }
            
            // Verificar si el índice ya existe
            if (!Schema::hasIndex('dispositivos', ['last_lat', 'last_lng'])) {
                $table->index(['last_lat', 'last_lng']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('dispositivos', function (Blueprint $table) {
            // Solo eliminar el índice si existe
            if (Schema::hasIndex('dispositivos', ['last_lat', 'last_lng'])) {
                $table->dropIndex(['last_lat', 'last_lng']);
            }
            
            // Solo eliminar columnas si existen
            if (Schema::hasColumn('dispositivos', 'last_lat')) {
                $table->dropColumn('last_lat');
            }
            if (Schema::hasColumn('dispositivos', 'last_lng')) {
                $table->dropColumn('last_lng');
            }
            if (Schema::hasColumn('dispositivos', 'last_fix_at')) {
                $table->dropColumn('last_fix_at');
            }
        });
    }
};