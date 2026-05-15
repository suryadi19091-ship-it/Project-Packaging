<?php

namespace App\Repositories;

use App\Models\Kontainer;

class KontainerRepository
{
    public function all()
    {
        return Kontainer::all();
    }

    public function find($id)
    {
        return Kontainer::findOrFail($id);
    }

    public function create(array $data)
    {
        return Kontainer::create($data);
    }

    public function update($id, array $data)
    {
        $kontainer = Kontainer::findOrFail($id);
        $kontainer->update($data);
        return $kontainer;
    }

    public function delete($id)
    {
        $kontainer = Kontainer::findOrFail($id);
        return $kontainer->delete();
    }
}
