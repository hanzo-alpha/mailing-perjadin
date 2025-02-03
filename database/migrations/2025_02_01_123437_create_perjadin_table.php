<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('perjadin', function (Blueprint $table) {
            $table->id();
            $table->string('uuid_perjadin')->nullable();
            $table->string('no_kuitansi');
            $table->string('no_surat_tugas');
            $table->date('tgl_surat_tugas')->nullable();
            $table->date('start_dinas')->default(today());
            $table->date('end_dinas')->default(today()->addDays(3));
            $table->char('provinsi', 2);
            $table->char('kabupaten', 4);
            $table->string('tujuan_dinas');
            $table->foreignId('pegawai_id')->nullable();
            $table->date('tgl_pergi')->default(today());
            $table->date('tgl_pulang')->default(today()->addDays(3));
            $table->float('biaya_transportasi')->nullable();
            $table->float('biaya_tiket')->nullable();
            $table->float('biaya_penginapan')->nullable();
            $table->unsignedInteger('jumlah_hari')->nullable()->default(1);
            $table->foreignId('biaya_harian_perjadin_id')->nullable();
            $table->float('jumlah')->nullable()->default(0);
            $table->float('total')->nullable()->default(0);
            $table->string('kategori_biaya')->nullable();
            $table->string('terbilang')->nullable();
            $table->string('status_perjadin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perjadin');
    }
};
