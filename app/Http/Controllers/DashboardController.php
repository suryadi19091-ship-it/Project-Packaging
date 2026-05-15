<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kontainer;
use App\Models\Simulasi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalKontainer = Kontainer::count();
        $totalSimulasi = Simulasi::count();
        
        $totalBarangShipped = Simulasi::sum('total_barang');
        $totalWeightShipped = Simulasi::sum('total_berat');
        
        $history = Simulasi::orderBy('tanggal_simulasi', 'desc')->take(5)->get();

        // Prepare chart data (last 7 simulations)
        $recentSimulations = Simulasi::orderBy('tanggal_simulasi', 'desc')->take(7)->get()->reverse();
        $chartLabels = [];
        $chartWeightData = [];
        $chartBarangData = [];

        foreach ($recentSimulations as $sim) {
            $chartLabels[] = $sim->nama_simulasi;
            $chartWeightData[] = $sim->total_berat;
            $chartBarangData[] = $sim->total_barang;
        }

        return view('dashboard', compact(
            'totalBarang',
            'totalKontainer',
            'totalSimulasi',
            'totalBarangShipped',
            'totalWeightShipped',
            'history',
            'chartLabels',
            'chartWeightData',
            'chartBarangData'
        ));
    }
}
