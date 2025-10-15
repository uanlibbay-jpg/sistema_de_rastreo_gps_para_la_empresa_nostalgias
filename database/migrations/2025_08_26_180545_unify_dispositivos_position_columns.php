<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('dispositivos', function (Blueprint $table) {
            // Posición "actual"
            if (!Schema::hasColumn('dispositivos', 'lat')) {
                $table->decimal('lat', 10, 7)->nullable()->after('numero_movil');
            }
            if (!Schema::hasColumn('dispositivos', 'lng')) {
                $table->decimal('lng', 10, 7)->nullable()->after('lat');
            }

            // Última vez reportó algo el dispositivo
            if (!Schema::hasColumn('dispositivos', 'last_seen')) {
                $table->timestamp('last_seen')->nullable()->after('lng');
            }

            // (Opcional) última corrección/fix GPS
            if (!Schema::hasColumn('dispositivos', 'last_fix_at')) {
                $table->timestamp('last_fix_at')->nullable()->after('last_seen');
            }
        });

        // Si tuvieras columnas antiguas last_lat/last_lng, copiamos datos a lat/lng si están vacías.
        if (Schema::hasColumn('dispositivos', 'last_lat') && Schema::hasColumn('dispositivos', 'last_lng')) {
            DB::table('dispositivos')
                ->whereNull('lat')
                ->whereNull('lng')
                ->update([
                    'lat' => DB::raw('last_lat'),
                    'lng' => DB::raw('last_lng'),
                ]);
        }

        // Si tuvieras una columna vieja 'fix_at', volcamos a last_fix_at si no existe data (sin renombrar).
        if (Schema::hasColumn('dispositivos', 'fix_at') && Schema::hasColumn('dispositivos', 'last_fix_at')) {
            DB::table('dispositivos')
                ->whereNull('last_fix_at')
                ->update([
                    'last_fix_at' => DB::raw('fix_at'),
                ]);
        }
    }

    public function down(): void
    {
        // Si necesitas revertir, elimina solo las columnas nuevas (no toco last_lat/last_lng por si existían)
        Schema::table('dispositivos', function (Blueprint $table) {
            if (Schema::hasColumn('dispositivos', 'last_fix_at')) $table->dropColumn('last_fix_at');
            if (Schema::hasColumn('dispositivos', 'last_seen'))  $table->dropColumn('last_seen');
            if (Schema::hasColumn('dispositivos', 'lng'))       $table->dropColumn('lng');
            if (Schema::hasColumn('dispositivos', 'lat'))       $table->dropColumn('lat');
        });
    }
};
