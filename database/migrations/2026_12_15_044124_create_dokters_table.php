<?php

// create_dokter_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('dokter', function (Blueprint $table) {
            $table->id();
            $table->string('kode_dokter', 20)->unique();
            $table->string('nama_dokter');
            $table->string('spesialisasi', 100);
            $table->string('foto_dokter')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('dokter');
    }
};