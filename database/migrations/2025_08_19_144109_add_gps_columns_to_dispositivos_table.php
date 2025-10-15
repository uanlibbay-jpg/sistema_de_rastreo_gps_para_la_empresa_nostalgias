<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('dispositivos', function (Blueprint $table) {
            if (!Schema::hasColumn('dispositivos', 'lat')) {
                $table->decimal('lat', 10, 7)->nullable()->after('numero_movil');
            }
            if (!Schema::hasColumn('dispositivos', 'lng')) {
                $table->decimal('lng', 10, 7)->nullable()->after('lat');
            }
            if (!Schema::hasColumn('dispositivos', 'last_seen')) {
                $table->timestamp('last_seen')->nullable()->after('lng');
            }
        });
    }

    public function down(): void
    {
        Schema::table('dispositivos', function (Blueprint $table) {
            if (Schema::hasColumn('dispositivos', 'last_seen')) $table->dropColumn('last_seen');
            if (Schema::hasColumn('dispositivos', 'lng')) $table->dropColumn('lng');
            if (Schema::hasColumn('dispositivos', 'lat')) $table->dropColumn('lat');
        });
    }
};
