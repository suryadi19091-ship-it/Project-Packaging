<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailSimulasi extends Model
{
    use HasFactory;

    protected $table = 'detail_simulasi';

    protected $fillable = [
        'simulasi_id',
        'barang_id',
        'kontainer_id',
        'container_num',
        'pos_x',
        'pos_y',
        'pos_z',
        'rot_x',
        'rot_y',
        'rot_z',
        'is_packed',
        'urutan_loading',
    ];

    protected $casts = [
        'container_num' => 'integer',
        'pos_x' => 'double',
        'pos_y' => 'double',
        'pos_z' => 'double',
        'rot_x' => 'double',
        'rot_y' => 'double',
        'rot_z' => 'double',
        'is_packed' => 'boolean',
        'urutan_loading' => 'integer',
    ];

    public function simulasi()
    {
        return $this->belongsTo(Simulasi::class, 'simulasi_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function kontainer()
    {
        return $this->belongsTo(Kontainer::class, 'kontainer_id');
    }
}
