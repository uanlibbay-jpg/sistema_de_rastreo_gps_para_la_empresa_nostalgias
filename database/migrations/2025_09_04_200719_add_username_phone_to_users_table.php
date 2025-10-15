<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_username_phone_to_users_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users','username')) {
                $table->string('username')->nullable()->unique()->after('email');
            }
            if (!Schema::hasColumn('users','phone')) {
                $table->string('phone', 30)->nullable()->after('username');
            }
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users','phone')) $table->dropColumn('phone');
            if (Schema::hasColumn('users','username')) $table->dropColumn('username');
        });
    }
};
