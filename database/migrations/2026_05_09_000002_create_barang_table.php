<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->double('panjang'); // in cm
            $table->double('lebar');   // in cm
            $table->double('tinggi');  // in cm
            $table->double('berat');   // in kg
            $table->string('warna')->default('#3B82F6'); // hex color code
            $table->string('jenis_barang')->default('Box'); // e.g. Box, Cylinder, Pallet
            $table->foreignId('kategori_barang_id')->constrained('kategori_barang')->onDelete('cascade');
            $table->boolean('status_fragile')->default(false);
            $table->integer('maksimal_tumpukan')->default(5);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
