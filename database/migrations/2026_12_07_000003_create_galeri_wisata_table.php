<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeri_wisata', function (Blueprint $table) {
            $table->id();
            $table->foreignId('objek_wisata_id')->constrained('objek_wisata')->cascadeOnDelete();
            $table->string('judul_foto', 100);
            $table->string('file_foto', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeri_wisata');
    }
};
