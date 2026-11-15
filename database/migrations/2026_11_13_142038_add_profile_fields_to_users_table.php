<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    if (!Schema::hasColumn('users', 'username')) {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique();
        });
    }

    if (!Schema::hasColumn('users', 'no_whatsapp')) {
        Schema::table('users', function (Blueprint $table) {
            $table->string('no_whatsapp')->nullable();
        });
    }

    if (!Schema::hasColumn('users', 'alamat')) {
        Schema::table('users', function (Blueprint $table) {
            $table->string('alamat')->nullable();
        });
    }
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['no_whatsapp', 'alamat']);
    });
}
};
