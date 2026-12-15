<?php

// create_pasien_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pasien', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 20)->unique();
            $table->string('nama');
            $table->date('tanggal_lahir');
            $table->string('no_hp', 20);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('pasien');
    }
};