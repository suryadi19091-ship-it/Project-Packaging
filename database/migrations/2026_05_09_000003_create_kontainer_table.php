<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kontainer', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kontainer');
            $table->double('panjang'); // in cm
            $table->double('lebar');   // in cm
            $table->double('tinggi');  // in cm
            $table->double('kapasitas_berat'); // in kg
            $table->string('jenis_kontainer')->default('20ft'); // e.g. 20ft, 40ft, 40ft HQ
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontainer');
    }
};
