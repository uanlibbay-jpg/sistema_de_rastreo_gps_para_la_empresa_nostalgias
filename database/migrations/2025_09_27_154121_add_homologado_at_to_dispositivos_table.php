<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('dispositivos', function (Blueprint $t) {
            if (!Schema::hasColumn('dispositivos','lat'))  $t->decimal('lat',10,7)->nullable()->after('numero_movil');
            if (!Schema::hasColumn('dispositivos','lng'))  $t->decimal('lng',10,7)->nullable()->after('lat');
            if (!Schema::hasColumn('dispositivos','last_seen'))   $t->timestamp('last_seen')->nullable()->after('lng');
            if (!Schema::hasColumn('dispositivos','last_fix_at')) $t->timestamp('last_fix_at')->nullable()->after('last_seen');
            if (!Schema::hasColumn('dispositivos','homologado_at')) $t->timestamp('homologado_at')->nullable()->index()->after('last_fix_at');
        });
    }

    public function down(): void
    {
        Schema::table('dispositivos', function (Blueprint $t) {
            foreach (['homologado_at','last_fix_at','last_seen','lng','lat'] as $c) {
                if (Schema::hasColumn('dispositivos',$c)) $t->dropColumn($c);
            }
        });
    }
};
