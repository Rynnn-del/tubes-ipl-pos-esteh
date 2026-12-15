<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Penanda sumber pesanan:
     * - 'self-order' : pelanggan pesan sendiri, bayar QRIS, masuk antrean
     * - 'kasir'      : diinput petugas, bayar Cash
     *
     * Data lama otomatis dianggap 'kasir' (nilai default).
     */
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->string('sumber_pesanan', 20)->default('kasir')->after('status_pesanan');
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn('sumber_pesanan');
        });
    }
};