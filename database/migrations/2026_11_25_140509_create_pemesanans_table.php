<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();

            // Pelanggan yang melakukan pemesanan
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Paket yang dipesan (boleh kosong untuk custom)
            $table->foreignId('paket_id')
                ->nullable()
                ->constrained('pakets')
                ->nullOnDelete();

            $table->string('kode_pemesanan')->unique();

            // Paket atau custom
            $table->string('jenis_pemesanan')->default('paket');

            $table->unsignedInteger('jumlah_porsi');

            $table->decimal('total_harga', 15, 2)->default(0);

            // Jadwal acara/pengiriman
            $table->date('tanggal_acara');

            $table->time('waktu_pengiriman')->nullable();

            $table->text('alamat_pengiriman');

            $table->text('catatan')->nullable();

            // Status pesanan
            $table->string('status')->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
