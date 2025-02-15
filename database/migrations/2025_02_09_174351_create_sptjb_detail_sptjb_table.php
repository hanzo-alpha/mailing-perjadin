<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sptjb_detail_sptjb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sptjb_id')
                ->constrained('sptjb');
            $table->foreignId('detail_sptjb_id')
                ->constrained('detail_sptjb');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sptjb_detail_sptjb');
    }
};
