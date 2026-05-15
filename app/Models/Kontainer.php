<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kontainer extends Model
{
    use HasFactory;

    protected $table = 'kontainer';

    protected $fillable = [
        'nama_kontainer',
        'panjang',
        'lebar',
        'tinggi',
        'kapasitas_berat',
        'jenis_kontainer',
    ];

    protected $casts = [
        'panjang' => 'double',
        'lebar' => 'double',
        'tinggi' => 'double',
        'kapasitas_berat' => 'double',
    ];

    public function detailSimulasi()
    {
        return $this->hasMany(DetailSimulasi::class, 'kontainer_id');
    }

    public function getVolumeAttribute()
    {
        return $this->panjang * $this->lebar * $this->tinggi;
    }
}
