<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Username (si no existía)
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username', 120)->nullable()->unique()->after('email');
            }

            // Teléfono (para SMS/WhatsApp)
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 30)->nullable()->after('username');
            }

            // Rol (admin, operadora, conductor)
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 50)->default('conductor')->after('phone');
            }

            // Activo / inactivo
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }

            // Relación opcional con conductor
            if (!Schema::hasColumn('users', 'conductor_id')) {
                $table->unsignedBigInteger('conductor_id')->nullable()->after('is_active');
            }

            // Relación opcional con operadora
            if (!Schema::hasColumn('users', 'operadora_id')) {
                $table->unsignedBigInteger('operadora_id')->nullable()->after('conductor_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username',
                'phone',
                'role',
                'is_active',
                'conductor_id',
                'operadora_id',
            ]);
        });
    }
};
