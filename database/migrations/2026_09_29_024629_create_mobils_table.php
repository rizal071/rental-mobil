<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobils', function (Blueprint $table) {
        $table->id();
        $table->string('merk_tipe');
        $table->string('plat_nomor')->unique();
        $table->string('stnk_atas_nama')->default('Gunawan Ismail');
        $table->string('no_rangka')->nullable();
        $table->decimal('harga_jabodetabek', 12, 2)->default(0);
        $table->decimal('harga_luar_jabodetabek', 12, 2)->default(0);
        $table->enum('status', ['Tersedia', 'Disewa', 'Perawatan'])->default('Tersedia');
        $table->string('foto_mobil')->nullable();
        $table->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobils');
    }
};