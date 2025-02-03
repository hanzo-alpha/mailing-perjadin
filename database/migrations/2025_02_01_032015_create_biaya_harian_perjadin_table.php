<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('biaya_harian_perjadin', function (Blueprint $table) {
            $table->id();
            $table->string('provinsi');
            $table->string('satuan');
            $table->float('luar_kota')->nullable()->default(0);
            $table->float('dalam_kota')->nullable()->default(0);
            $table->float('diklat')->nullable()->default(0);
            $table->string('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biaya_harian_perjadin');
    }
};
