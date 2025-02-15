<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sptjb', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sptjb');
            $table->string('kode_satker');
            $table->string('nama_satker');
            $table->date('tanggal_dipa');
            $table->string('nomor_dipa');
            $table->foreignId('akun_belanja_perjadin_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sptjb');
    }
};
