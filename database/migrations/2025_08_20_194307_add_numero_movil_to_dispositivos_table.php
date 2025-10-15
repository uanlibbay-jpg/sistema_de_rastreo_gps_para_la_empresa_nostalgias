<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_numero_movil_to_dispositivos_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('dispositivos', function (Blueprint $table) {
            if (!Schema::hasColumn('dispositivos','numero_movil')) {
                $table->string('numero_movil', 50)->nullable()->after('tipo'); // ajusta 'tipo' a una columna que SÍ exista
            }
        });
    }

    public function down(): void
    {
        Schema::table('dispositivos', function (Blueprint $table) {
            if (Schema::hasColumn('dispositivos','numero_movil')) {
                $table->dropColumn('numero_movil');
            }
        });
    }
};

