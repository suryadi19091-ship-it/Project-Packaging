<?php

namespace App\Http\Controllers;

use App\Repositories\BarangRepository;
use App\Repositories\KontainerRepository;
use App\Repositories\SimulasiRepository;
use App\Services\PackingService;
use App\Models\Simulasi;
use Illuminate\Http\Request;

class SimulasiController extends Controller
{
    protected $barangRepo;
    protected $kontainerRepo;
    protected $simulasiRepo;
    protected $packingService;

    public function __construct(
        BarangRepository $barangRepo,
        KontainerRepository $kontainerRepo,
        SimulasiRepository $simulasiRepo,
        PackingService $packingService
    ) {
        $this->barangRepo = $barangRepo;
        $this->kontainerRepo = $kontainerRepo;
        $this->simulasiRepo = $simulasiRepo;
        $this->packingService = $packingService;
    }

    public function index()
    {
        $simulations = $this->simulasiRepo->all();
        return view('simulasi.index', compact('simulations'));
    }

    public function create()
    {
        $items = $this->barangRepo->all();
        $containers = $this->kontainerRepo->all();
        return view('simulasi.create', compact('items', 'containers'));
    }

    /**
     * Run the packing simulation (REST API / View).
     */
    public function run(Request $request)
    {
        // Filter out items with quantity = 0 or null before validating
        if ($request->has('items')) {
            $filteredItems = array_filter($request->input('items'), function($item) {
                return isset($item['qty']) && intval($item['qty']) > 0;
            });
            $request->merge(['items' => $filteredItems]);
        }

        $request->validate([
            'nama_simulasi' => 'required|string|max:255',
            'kontainer_id' => 'required|exists:kontainer,id',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:barang,id',
            'items.*.qty' => 'required|integer|min:1',
            'multi_container' => 'nullable|boolean',
        ]);

        $namaSimulasi = $request->input('nama_simulasi');
        $containerId = $request->input('kontainer_id');
        $itemsInput = $request->input('items');
        $multiContainer = $request->has('multi_container') || $request->input('multi_container') == 1;

        // Run Packing Service
        $result = $this->packingService->packItems($itemsInput, $containerId, $multiContainer);

        $containerType = $result['container_type'];
        $packedContainers = $result['packed_containers'];
        $unpackedItems = $result['unpacked_items'];

        // Calculate totals across all containers
        $totalItemsCount = 0;
        $totalWeight = 0.0;
        $totalVolume = 0.0;

        foreach ($packedContainers as $c) {
            $totalItemsCount += count($c['items']);
            $totalWeight += $c['total_weight'];
            $totalVolume += $c['total_volume'];
        }

        // Check overload capacity and weight
        $isWeightOverload = false;
        foreach ($packedContainers as $c) {
            if ($c['total_weight'] > $containerType->kapasitas_berat) {
                $isWeightOverload = true;
            }
        }

        return view('simulasi.run', compact(
            'namaSimulasi',
            'containerId',
            'containerType',
            'packedContainers',
            'unpackedItems',
            'totalItemsCount',
            'totalWeight',
            'totalVolume',
            'isWeightOverload',
            'itemsInput',
            'multiContainer'
        ));
    }

    /**
     * Store the simulation results in the database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_simulasi' => 'required|string|max:255',
            'kontainer_id' => 'required|exists:kontainer,id',
            'total_barang' => 'required|integer',
            'total_berat' => 'required|numeric',
            'total_volume' => 'required|numeric',
            'packed_containers_json' => 'required|string',
        ]);

        $simulationData = [
            'nama_simulasi' => $request->input('nama_simulasi'),
            'kontainer_id' => $request->input('kontainer_id'),
            'total_barang' => $request->input('total_barang'),
            'total_berat' => $request->input('total_berat'),
            'total_volume' => $request->input('total_volume'),
        ];

        $packedContainers = json_decode($request->input('packed_containers_json'), true);

        $simulasi = $this->simulasiRepo->createSimulation($simulationData, $packedContainers);

        return redirect()->route('simulasi.index')->with('success', 'Simulasi berhasil disimpan!');
    }

    /**
     * Show a saved simulation in 3D.
     */
    public function show($id)
    {
        $simulasi = $this->simulasiRepo->find($id);

        // Group details by container number
        $packedContainers = [];
        $containerType = null;

        foreach ($simulasi->detailSimulasi as $detail) {
            if (!$containerType) {
                $containerType = $detail->kontainer;
            }

            $cNum = $detail->container_num;
            if (!isset($packedContainers[$cNum])) {
                $packedContainers[$cNum] = [
                    'container_num' => $cNum,
                    'items' => [],
                    'total_weight' => 0.0,
                    'total_volume' => 0.0,
                ];
            }

            $b = $detail->barang;
            $packedContainers[$cNum]['items'][] = [
                'id' => $b->id,
                'nama_barang' => $b->nama_barang,
                'x' => $detail->pos_x,
                'y' => $detail->pos_y,
                'z' => $detail->pos_z,
                'w' => $b->panjang, // We use original or placed dimensions
                'h' => $b->tinggi,
                'd' => $b->lebar,
                'weight' => $b->berat,
                'warna' => $b->warna,
                'jenis_barang' => $b->jenis_barang,
                'fragile' => $b->status_fragile,
            ];

            $packedContainers[$cNum]['total_weight'] += $b->berat;
            $packedContainers[$cNum]['total_volume'] += $b->panjang * $b->tinggi * $b->lebar;
        }

        // Calculate utilization percentages
        $cW = $containerType->panjang;
        $cH = $containerType->tinggi;
        $cD = $containerType->lebar;
        $maxWeight = $containerType->kapasitas_berat;

        foreach ($packedContainers as &$c) {
            $c['weight_utilization'] = ($c['total_weight'] / $maxWeight) * 100;
            $c['volume_utilization'] = ($c['total_volume'] / ($cW * $cH * $cD)) * 100;
        }

        return view('simulasi.show', compact('simulasi', 'containerType', 'packedContainers'));
    }

    public function destroy($id)
    {
        $this->simulasiRepo->delete($id);
        return redirect()->route('simulasi.index')->with('success', 'Simulasi berhasil dihapus!');
    }

    /**
     * Printable/PDF-friendly report of a saved simulation.
     */
    public function exportPdf($id)
    {
        $simulasi = $this->simulasiRepo->find($id);
        
        // Group details by container number
        $packedContainers = [];
        $containerType = null;

        foreach ($simulasi->detailSimulasi as $detail) {
            if (!$containerType) {
                $containerType = $detail->kontainer;
            }

            $cNum = $detail->container_num;
            if (!isset($packedContainers[$cNum])) {
                $packedContainers[$cNum] = [
                    'container_num' => $cNum,
                    'items' => [],
                    'total_weight' => 0.0,
                    'total_volume' => 0.0,
                ];
            }

            $b = $detail->barang;
            $packedContainers[$cNum]['items'][] = [
                'nama_barang' => $b->nama_barang,
                'x' => $detail->pos_x,
                'y' => $detail->pos_y,
                'z' => $detail->pos_z,
                'w' => $b->panjang,
                'h' => $b->tinggi,
                'd' => $b->lebar,
                'weight' => $b->berat,
                'warna' => $b->warna,
                'jenis_barang' => $b->jenis_barang,
                'fragile' => $b->status_fragile,
            ];

            $packedContainers[$cNum]['total_weight'] += $b->berat;
            $packedContainers[$cNum]['total_volume'] += $b->panjang * $b->tinggi * $b->lebar;
        }

        $cW = $containerType->panjang;
        $cH = $containerType->tinggi;
        $cD = $containerType->lebar;
        $maxWeight = $containerType->kapasitas_berat;

        foreach ($packedContainers as &$c) {
            $c['weight_utilization'] = ($c['total_weight'] / $maxWeight) * 100;
            $c['volume_utilization'] = ($c['total_volume'] / ($cW * $cH * $cD)) * 100;
        }

        return view('simulasi.pdf', compact('simulasi', 'containerType', 'packedContainers'));
    }
}
