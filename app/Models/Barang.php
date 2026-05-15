<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'nama_barang',
        'panjang',
        'lebar',
        'tinggi',
        'berat',
        'warna',
        'jenis_barang',
        'kategori_barang_id',
        'status_fragile',
        'maksimal_tumpukan',
    ];

    protected $casts = [
        'status_fragile' => 'boolean',
        'panjang' => 'double',
        'lebar' => 'double',
        'tinggi' => 'double',
        'berat' => 'double',
        'maksimal_tumpukan' => 'integer',
    ];

    public function kategoriBarang()
    {
        return $this->belongsTo(KategoriBarang::class, 'kategori_barang_id');
    }

    public function detailSimulasi()
    {
        return $this->hasMany(DetailSimulasi::class, 'barang_id');
    }

    public function getVolumeAttribute()
    {
        return $this->panjang * $this->lebar * $this->tinggi;
    }
}
