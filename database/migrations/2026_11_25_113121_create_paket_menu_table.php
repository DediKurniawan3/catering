<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_menu', function (Blueprint $table) {
            $table->id();

            $table->foreignId('paket_id')
                ->constrained('pakets')
                ->cascadeOnDelete();

            $table->foreignId('menu_id')
                ->constrained('menus')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['paket_id', 'menu_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_menu');
    }
};
