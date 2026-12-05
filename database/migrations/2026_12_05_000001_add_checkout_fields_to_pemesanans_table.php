<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->json('kursi')->nullable()->after('jumlah_tiket');
            $table->string('metode_pembayaran')->nullable()->after('total_harga');
            $table->string('kode_tiket')->nullable()->unique()->after('status');
            $table->timestamp('dibayar_at')->nullable()->after('kode_tiket');
        });
    }

    public function down(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->dropColumn(['kursi', 'metode_pembayaran', 'kode_tiket', 'dibayar_at']);
        });
    }
};
