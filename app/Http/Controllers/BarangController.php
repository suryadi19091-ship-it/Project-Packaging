<?php

namespace App\Http\Controllers;

use App\Repositories\BarangRepository;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    protected $barangRepo;

    public function __construct(BarangRepository $barangRepo)
    {
        $this->barangRepo = $barangRepo;
    }

    public function index()
    {
        $items = $this->barangRepo->all();
        $categories = KategoriBarang::all();
        return view('barang.index', compact('items', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'panjang' => 'required|numeric|min:0.1',
            'lebar' => 'required|numeric|min:0.1',
            'tinggi' => 'required|numeric|min:0.1',
            'berat' => 'required|numeric|min:0.1',
            'warna' => 'required|string|size:7', // Hex color #RRGGBB
            'jenis_barang' => 'required|string|in:Box,Cylinder,Pallet',
            'kategori_barang_id' => 'required|exists:kategori_barang,id',
            'status_fragile' => 'nullable|boolean',
            'maksimal_tumpukan' => 'required|integer|min:1',
        ]);

        $validated['status_fragile'] = $request->has('status_fragile') ? true : false;

        $this->barangRepo->create($validated);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'panjang' => 'required|numeric|min:0.1',
            'lebar' => 'required|numeric|min:0.1',
            'tinggi' => 'required|numeric|min:0.1',
            'berat' => 'required|numeric|min:0.1',
            'warna' => 'required|string|size:7',
            'jenis_barang' => 'required|string|in:Box,Cylinder,Pallet',
            'kategori_barang_id' => 'required|exists:kategori_barang,id',
            'status_fragile' => 'nullable|boolean',
            'maksimal_tumpukan' => 'required|integer|min:1',
        ]);

        $validated['status_fragile'] = $request->has('status_fragile') ? true : false;

        $this->barangRepo->update($id, $validated);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $this->barangRepo->delete($id);
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }

    /**
     * Import items from CSV file.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt'
        ]);

        $file = $request->file('file_csv');
        $handle = fopen($file->getPathname(), 'r');
        
        // Skip header row
        $header = fgetcsv($handle, 1000, ',');

        $importedCount = 0;
        while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
            // Check if we have at least necessary columns:
            // 0: nama_barang, 1: panjang, 2: lebar, 3: tinggi, 4: berat, 5: warna, 6: jenis_barang, 7: kategori_id, 8: fragile, 9: max_stack
            if (count($data) >= 8) {
                // Find or use default category
                $catId = (int)$data[7];
                if (!KategoriBarang::find($catId)) {
                    $catId = KategoriBarang::first()->id ?? 1;
                }

                $this->barangRepo->create([
                    'nama_barang' => $data[0],
                    'panjang' => (double)$data[1],
                    'lebar' => (double)$data[2],
                    'tinggi' => (double)$data[3],
                    'berat' => (double)$data[4],
                    'warna' => $data[5] ?: '#3B82F6',
                    'jenis_barang' => in_array($data[6], ['Box', 'Cylinder', 'Pallet']) ? $data[6] : 'Box',
                    'kategori_barang_id' => $catId,
                    'status_fragile' => isset($data[8]) ? filter_var($data[8], FILTER_VALIDATE_BOOLEAN) : false,
                    'maksimal_tumpukan' => isset($data[9]) ? (int)$data[9] : 5,
                ]);
                $importedCount++;
            }
        }
        fclose($handle);

        return redirect()->route('barang.index')->with('success', "$importedCount Barang berhasil diimport dari CSV!");
    }
}
