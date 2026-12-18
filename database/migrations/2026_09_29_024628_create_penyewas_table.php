<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyewas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nik')->unique();
            $table->string('no_hp');
            $table->string('pekerjaan')->nullable();
            $table->text('alamat');
            $table->enum('status', ['Aman', 'Bermasalah'])->default('Aman');
            $table->text('catatan')->nullable(); // alasan blacklist
            $table->string('foto_ktp')->nullable();
            $table->string('foto_sim')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewas');
    }
};