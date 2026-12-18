<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('mobil_id')->constrained('mobils')->cascadeOnDelete(); // sesuaikan nama tabel mobil
            $t->dateTime('tgl_mulai');
            $t->dateTime('tgl_selesai');
            $t->string('keterangan')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servis');
    }
};
