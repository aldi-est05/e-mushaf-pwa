<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ayats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('surah_id')
                ->constrained('surahs')
                ->cascadeOnDelete();

            $table->unsignedInteger('nomor_ayat');

            $table->text('teks_arab');

            $table->text('teks_latin')->nullable();

            $table->text('terjemahan')->nullable();

            $table->timestamps();

            $table->unique(['surah_id', 'nomor_ayat']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ayats');
    }
};