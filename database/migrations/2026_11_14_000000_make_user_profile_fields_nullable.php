<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'no_whatsapp')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('no_whatsapp')->nullable()->change();
            });
        }

        if (Schema::hasColumn('users', 'alamat')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('alamat')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        // Keep these columns nullable so existing accounts without profile
        // details remain valid when rolling back unrelated migrations.
    }
};
