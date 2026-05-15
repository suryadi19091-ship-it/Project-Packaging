<?php

namespace App\Repositories;

use App\Models\Simulasi;
use App\Models\DetailSimulasi;
use Illuminate\Support\Facades\DB;

class SimulasiRepository
{
    public function all()
    {
        return Simulasi::orderBy('created_at', 'desc')->get();
    }

    public function find($id)
    {
        return Simulasi::with(['detailSimulasi.barang', 'detailSimulasi.kontainer'])->findOrFail($id);
    }

    public function createSimulation(array $simulationData, array $packedContainers)
    {
        return DB::transaction(function () use ($simulationData, $packedContainers) {
            // Create Simulasi master record
            $simulasi = Simulasi::create([
                'nama_simulasi' => $simulationData['nama_simulasi'],
                'tanggal_simulasi' => now(),
                'total_barang' => $simulationData['total_barang'],
                'total_berat' => $simulationData['total_berat'],
                'total_volume' => $simulationData['total_volume'],
            ]);

            $loadingOrder = 1;
            foreach ($packedContainers as $containerData) {
                $containerNum = $containerData['container_num'];
                foreach ($containerData['items'] as $item) {
                    DetailSimulasi::create([
                        'simulasi_id' => $simulasi->id,
                        'barang_id' => $item['id'],
                        'kontainer_id' => $simulationData['kontainer_id'],
                        'container_num' => $containerNum,
                        'pos_x' => $item['x'],
                        'pos_y' => $item['y'],
                        'pos_z' => $item['z'],
                        'rot_x' => 0.0, // Can store rotations if used
                        'rot_y' => 0.0,
                        'rot_z' => 0.0,
                        'is_packed' => true,
                        'urutan_loading' => $loadingOrder++,
                    ]);
                }
            }

            return $simulasi;
        });
    }

    public function delete($id)
    {
        $simulasi = Simulasi::findOrFail($id);
        return $simulasi->delete();
    }
}
