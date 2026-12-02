<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('user_ayat_progress', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('ayat_id')
                ->constrained('ayats')
                ->cascadeOnDelete();

            $table->boolean('is_memorized')->default(false);

            $table->timestamps();

            $table->unique(['user_id', 'ayat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_ayat_progress');
    }

};
