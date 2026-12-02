<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surahs', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('nomor')->unique();
            $table->string('nama_arab');
            $table->string('nama_latin');
            $table->string('arti');
            $table->unsignedInteger('jumlah_ayat');
            $table->string('tempat_turun')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surahs');
    }
};