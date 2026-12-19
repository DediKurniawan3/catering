<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pakets', function (Blueprint $table) {
            $table->id();

            $table->string('nama_paket');
            $table->string('jenis_acara');
            $table->text('deskripsi')->nullable();

            $table->decimal('harga_per_porsi', 12, 2);

            $table->unsignedInteger('minimal_porsi')->default(1);

            $table->string('foto')->nullable();

            $table->boolean('tersedia')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pakets');
    }
};
