<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Asegura la columna username (única) y vuelve opcional el email
        // sin romper si el índice unique de email no existe.
        // NOTA: para change() necesitas doctrine/dbal:
        // composer require doctrine/dbal
        // (solo una vez en el proyecto)

        // 1) Agregar username si no existe
        if (!Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('username', 120)->unique()->after('name');
            });
        }

        // 2) Hacer email nullable y quitar índice único SOLO si existe
        //    (MySQL: nombre por defecto suele ser 'users_email_unique')
        $emailUniqueExists = false;
        try {
            $indexes = DB::select("SHOW INDEX FROM `users`");
            foreach ($indexes as $idx) {
                // En MySQL la propiedad se llama Key_name
                if (isset($idx->Key_name) && $idx->Key_name === 'users_email_unique') {
                    $emailUniqueExists = true;
                    break;
                }
            }
        } catch (\Throwable $e) {
            // Ignora: si falla el SHOW INDEX, seguimos sin dropear
        }

        Schema::table('users', function (Blueprint $table) use ($emailUniqueExists) {
            // quita unique si existe
            if ($emailUniqueExists) {
                $table->dropUnique('users_email_unique');
            }
            // vuelve el email opcional
            $table->string('email')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Revertir: quitar username (si existe) y volver email a NOT NULL
        if (Schema::hasColumn('users', 'username')) {
            // quitar unique de username si existe (nombre típico: users_username_unique)
            $usernameUniqueExists = false;
            try {
                $indexes = DB::select("SHOW INDEX FROM `users`");
                foreach ($indexes as $idx) {
                    if (isset($idx->Key_name) && $idx->Key_name === 'users_username_unique') {
                        $usernameUniqueExists = true;
                        break;
                    }
                }
            } catch (\Throwable $e) {}

            Schema::table('users', function (Blueprint $table) use ($usernameUniqueExists) {
                if ($usernameUniqueExists) {
                    $table->dropUnique('users_username_unique');
                }
                $table->dropColumn('username');
            });
        }

        // volver email obligatorio y (si quieres) único de nuevo
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
            // recrea el índice único de email si lo necesitas
            try { $table->unique('email'); } catch (\Throwable $e) {}
        });
    }
};
