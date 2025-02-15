<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('akun_belanja_perjadin', function (Blueprint $table) {
            $table->id();
            $table->string('kode_akun');
            $table->string('kategori')->nullable();
            $table->string('deskripsi');
            $table->double('jumlah_pagu')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('akun_belanja_perjadin');
    }
};
