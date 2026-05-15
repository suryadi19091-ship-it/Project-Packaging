<?php

namespace App\Http\Controllers;

use App\Repositories\KontainerRepository;
use Illuminate\Http\Request;

class KontainerController extends Controller
{
    protected $kontainerRepo;

    public function __construct(KontainerRepository $kontainerRepo)
    {
        $this->kontainerRepo = $kontainerRepo;
    }

    public function index()
    {
        $containers = $this->kontainerRepo->all();
        return view('kontainer.index', compact('containers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kontainer' => 'required|string|max:255',
            'panjang' => 'required|numeric|min:1',
            'lebar' => 'required|numeric|min:1',
            'tinggi' => 'required|numeric|min:1',
            'kapasitas_berat' => 'required|numeric|min:1',
            'jenis_kontainer' => 'required|string|max:100',
        ]);

        $this->kontainerRepo->create($validated);

        return redirect()->route('kontainer.index')->with('success', 'Kontainer berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_kontainer' => 'required|string|max:255',
            'panjang' => 'required|numeric|min:1',
            'lebar' => 'required|numeric|min:1',
            'tinggi' => 'required|numeric|min:1',
            'kapasitas_berat' => 'required|numeric|min:1',
            'jenis_kontainer' => 'required|string|max:100',
        ]);

        $this->kontainerRepo->update($id, $validated);

        return redirect()->route('kontainer.index')->with('success', 'Kontainer berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $this->kontainerRepo->delete($id);
        return redirect()->route('kontainer.index')->with('success', 'Kontainer berhasil dihapus!');
    }
}
