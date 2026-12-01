<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('menu', 'gambar')) {
            Schema::table('menu', function (Blueprint $table) {
                $table->string('gambar')->nullable()->after('status_menu');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('menu', 'gambar')) {
            Schema::table('menu', function (Blueprint $table) {
                $table->dropColumn('gambar');
            });
        }
    }
};