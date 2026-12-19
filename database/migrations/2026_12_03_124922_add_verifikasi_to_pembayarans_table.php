<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->string('bukti_pembayaran')->nullable()->after('metode_pembayaran');

            $table->string('status_verifikasi')
                ->default('diterima')
                ->after('bukti_pembayaran');

            $table->text('catatan_admin')->nullable()->after('catatan');
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropColumn([
                'bukti_pembayaran',
                'status_verifikasi',
                'catatan_admin',
            ]);
        });
    }
};
