<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('detail_sptjb', function (Blueprint $table) {
            $table->id();
            $table->string('kode_akun');
            $table->string('penerima');
            $table->foreignId('perjadin_id')->nullable();
            $table->string('uraian');
            $table->unsignedInteger('jumlah')->nullable();
            $table->double('ppn')->nullable();
            $table->double('pph')->nullable();
            $table->double('total')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_sptjb');
    }
};
