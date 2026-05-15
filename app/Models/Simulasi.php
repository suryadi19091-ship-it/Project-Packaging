<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Simulasi extends Model
{
    use HasFactory;

    protected $table = 'simulasi';

    protected $fillable = [
        'nama_simulasi',
        'tanggal_simulasi',
        'total_barang',
        'total_berat',
        'total_volume',
    ];

    protected $casts = [
        'tanggal_simulasi' => 'datetime',
        'total_barang' => 'integer',
        'total_berat' => 'double',
        'total_volume' => 'double',
    ];

    public function detailSimulasi()
    {
        return $this->hasMany(DetailSimulasi::class, 'simulasi_id');
    }
}
