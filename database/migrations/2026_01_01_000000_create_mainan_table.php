<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mainan', function (Blueprint $table) {
            $table->bigIncrements('id_mainan');
            $table->string('gambar');
            $table->string('nama_mainan');
            $table->string('usia_rekomendasi', 10);
            $table->string('bahan', 100);
            $table->unsignedBigInteger('harga');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mainan');
    }
};
