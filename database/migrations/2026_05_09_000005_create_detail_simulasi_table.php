<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_simulasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simulasi_id')->constrained('simulasi')->onDelete('cascade');
            $table->foreignId('barang_id')->constrained('barang')->onDelete('cascade');
            $table->foreignId('kontainer_id')->constrained('kontainer')->onDelete('cascade');
            $table->integer('container_num')->default(1); // 1 for Container #1, 2 for Container #2, etc.
            $table->double('pos_x')->default(0.0);
            $table->double('pos_y')->default(0.0);
            $table->double('pos_z')->default(0.0);
            $table->double('rot_x')->default(0.0);
            $table->double('rot_y')->default(0.0);
            $table->double('rot_z')->default(0.0);
            $table->boolean('is_packed')->default(true);
            $table->integer('urutan_loading')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_simulasi');
    }
};
