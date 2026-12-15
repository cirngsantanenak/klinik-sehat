<?php

// create_kartu_berobat_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('kartu_berobat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->unique()
                ->constrained('pasien')->cascadeOnDelete();
            $table->string('no_rm', 30)->unique();
            $table->string('golongan_darah', 5);
            $table->string('foto_pasien')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('kartu_berobat');
    }
};