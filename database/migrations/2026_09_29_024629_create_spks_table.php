<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spks', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_spk')->unique();
            $table->foreignId('penyewa_id')->constrained('penyewas')->onDelete('cascade');
            $table->foreignId('mobil_id')->constrained('mobils')->onDelete('cascade');
            $table->dateTime('tgl_mulai');
            $table->dateTime('tgl_selesai');
            $table->string('tujuan_kota')->default('Jabodetabek');
            $table->string('wilayah')->default('Jabodetabek');
            $table->decimal('total_biaya', 12, 2);
            $table->enum('status_pembayaran', ['DP 50%', 'Lunas', 'Belum Bayar'])->default('Belum Bayar');

            // Alur pemesanan online
            $table->string('status')->default('Terkonfirmasi'); 
            $table->timestamp('expired_at')->nullable();
            $table->string('kode', 12)->nullable()->unique();
            $table->string('sumber')->default('admin');       
            $table->boolean('dengan_supir')->default(false);
            $table->unsignedInteger('biaya_supir')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spks');
    }
};