<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simulasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_simulasi');
            $table->dateTime('tanggal_simulasi');
            $table->integer('total_barang')->default(0);
            $table->double('total_berat')->default(0.0); // in kg
            $table->double('total_volume')->default(0.0); // in cm3 or m3
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulasi');
    }
};
