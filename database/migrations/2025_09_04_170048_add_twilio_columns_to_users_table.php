<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('twilio_number')->nullable()->after('email'); // número asignado
        $table->string('twilio_sid')->nullable();   // opcional si quieres guardar SID por usuario
        $table->string('twilio_token')->nullable(); // opcional
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['twilio_number', 'twilio_sid', 'twilio_token']);
    });
}

};
