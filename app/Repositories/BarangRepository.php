<?php

namespace App\Repositories;

use App\Models\Barang;

class BarangRepository
{
    public function all()
    {
        return Barang::with('kategoriBarang')->get();
    }

    public function find($id)
    {
        return Barang::with('kategoriBarang')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Barang::create($data);
    }

    public function update($id, array $data)
    {
        $barang = Barang::findOrFail($id);
        $barang->update($data);
        return $barang;
    }

    public function delete($id)
    {
        $barang = Barang::findOrFail($id);
        return $barang->delete();
    }
}
