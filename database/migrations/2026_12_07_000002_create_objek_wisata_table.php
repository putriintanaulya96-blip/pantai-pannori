<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('objek_wisata', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wisata', 100);
            $table->text('deskripsi');
            $table->string('alamat', 255);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('jam_operasional', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('objek_wisata');
    }
};
