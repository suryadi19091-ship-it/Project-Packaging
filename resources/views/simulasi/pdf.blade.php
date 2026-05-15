<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Simulasi - {{ $simulasi->nama_simulasi }}</title>
    <!-- Use Tailwind CDN for printable layout styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body {
                background: white;
                color: black;
                font-size: 12px;
            }
            .no-print {
                display: none !important;
            }
            .print-break-inside-avoid {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans p-6 md:p-12">

    <!-- Print Button -->
    <div class="max-w-4xl mx-auto mb-6 no-print flex justify-between items-center bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <span class="text-xs text-slate-500 font-medium">Laporan Cetak PDF - Silakan klik Cetak untuk mengunduh laporan PDF</span>
        <div class="flex gap-2">
            <button onclick="window.close()" class="px-4 py-2 border border-slate-200 hover:bg-slate-50 text-slate-600 font-semibold rounded-lg text-xs transition">
                Tutup
            </button>
            <button onclick="window.print()" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs shadow transition flex items-center gap-1">
                Cetak Laporan 🖨️
            </button>
        </div>
    </div>

    <!-- Main Printable Area -->
    <main class="max-w-4xl mx-auto bg-white p-8 border border-slate-200 rounded-2xl shadow-sm space-y-8">
        
        <!-- Header -->
        <div class="flex justify-between items-start border-b border-slate-200 pb-6">
            <div class="space-y-1">
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Laporan Pengemasan Kontainer</span>
                <h1 class="text-2xl font-bold text-slate-800">{{ $simulasi->nama_simulasi }}</h1>
                <p class="text-xs text-slate-500">Tanggal Simulasi: {{ $simulasi->tanggal_simulasi->format('d F Y H:i') }}</p>
            </div>
            <div class="text-right space-y-1 text-xs">
                <strong class="text-slate-800 text-sm block">Sistem Packaging 3D</strong>
                <span class="text-slate-500 block">Antigravity Cargo Ltd.</span>
                <span class="text-slate-500 block">www.cargo-packaging3d.com</span>
            </div>
        </div>

        <!-- Master Statistics Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Tipe Kontainer</span>
                <strong class="text-slate-800 text-sm block mt-1">{{ $containerType->nama_kontainer }}</strong>
                <span class="text-[10px] text-slate-400 font-mono">{{ $containerType->panjang }}x{{ $containerType->lebar }}x{{ $containerType->tinggi }} cm</span>
            </div>
            <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Berat</span>
                <strong class="text-slate-800 text-sm block mt-1">{{ number_format($simulasi->total_berat, 1) }} kg</strong>
                <span class="text-[10px] text-slate-400 font-mono">Batas: {{ number_format($containerType->kapasitas_berat, 0) }} kg</span>
            </div>
            <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Volume Terpakai</span>
                <strong class="text-slate-800 text-sm block mt-1">{{ number_format($simulasi->total_volume / 1000000, 2) }} m³</strong>
                <span class="text-[10px] text-slate-400 font-mono">Max: {{ number_format($containerType->volume / 1000000, 2) }} m³</span>
            </div>
            <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Jumlah Barang</span>
                <strong class="text-slate-800 text-sm block mt-1">{{ $simulasi->total_barang }} unit</strong>
                <span class="text-[10px] text-emerald-600 font-bold block mt-0.5">Tersusun Rapih ✅</span>
            </div>
        </div>

        <!-- Container Placement Details -->
        @foreach($packedContainers as $cNum => $cData)
            <div class="space-y-3 print-break-inside-avoid">
                <h3 class="font-bold text-base text-slate-800 border-l-4 border-blue-600 pl-3">
                    Kontainer #{{ $cNum }} - Utilisasi & Rincian Muatan
                </h3>
                
                <!-- Quick Utilization Stats -->
                <div class="grid grid-cols-2 gap-4 text-xs font-semibold bg-slate-50 p-4 border border-slate-100 rounded-xl">
                    <div class="space-y-1">
                        <span class="text-slate-500">Pemanfaatan Volume Kontainer #{{ $cNum }}:</span>
                        <strong class="text-blue-600 text-sm block">{{ number_format($cData['volume_utilization'], 1) }}%</strong>
                        <span class="text-[10px] text-slate-400 font-mono">Terpakai: {{ number_format($cData['total_volume'] / 1000000, 2) }} m³</span>
                    </div>
                    <div class="space-y-1">
                        <span class="text-slate-500">Pemanfaatan Berat Kontainer #{{ $cNum }}:</span>
                        <strong class="text-teal-600 text-sm block">{{ number_format($cData['weight_utilization'], 1) }}%</strong>
                        <span class="text-[10px] text-slate-400 font-mono">Terpakai: {{ number_format($cData['total_weight'], 1) }} kg</span>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="overflow-hidden border border-slate-200 rounded-xl">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200 text-[10px]">
                                <th class="p-3 pl-4">No. Load</th>
                                <th class="p-3">Nama Barang</th>
                                <th class="p-3">Dimensi (P x L x T)</th>
                                <th class="p-3 text-right">Berat (kg)</th>
                                <th class="p-3 text-center">Posisi Koordinat (X, Y, Z)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach($cData['items'] as $index => $item)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="p-3 pl-4 font-semibold text-slate-500 font-mono">#{{ $index + 1 }}</td>
                                    <td class="p-3 font-semibold text-slate-800">
                                        {{ $item['nama_barang'] }}
                                        @if($item['fragile'])
                                            <span class="ml-1.5 bg-rose-50 text-rose-600 text-[9px] font-bold px-1 py-0.5 rounded border border-rose-100 uppercase tracking-wider">FRAGILE</span>
                                        @endif
                                    </td>
                                    <td class="p-3 font-mono text-slate-500">{{ $item['w'] }} x {{ $item['d'] }} x {{ $item['h'] }} cm</td>
                                    <td class="p-3 text-right font-semibold text-slate-800">{{ number_format($item['weight'], 1) }}</td>
                                    <td class="p-3 text-center font-mono text-slate-600 bg-slate-50/30">
                                        ({{ number_format($item['x'], 0) }}, {{ number_format($item['y'], 0) }}, {{ number_format($item['z'], 0) }})
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach

        <!-- Signatures / Footer -->
        <div class="grid grid-cols-2 gap-8 pt-12 print-break-inside-avoid text-xs border-t border-slate-200">
            <div class="space-y-12">
                <span class="font-bold text-slate-600 uppercase tracking-wider block border-b border-slate-100 pb-1">Disetujui Oleh:</span>
                <div class="space-y-0.5">
                    <strong class="text-slate-800 block text-sm">_________________________</strong>
                    <span class="text-slate-500 block">Supervisor Logistik & Operasional</span>
                </div>
            </div>
            <div class="space-y-12 text-right">
                <span class="font-bold text-slate-600 uppercase tracking-wider block border-b border-slate-100 pb-1 text-right">Dibuat Oleh:</span>
                <div class="space-y-0.5">
                    <strong class="text-slate-800 block text-sm">{{ Auth::user()->name }}</strong>
                    <span class="text-slate-500 block">Operator Logistik Kapal Laut</span>
                </div>
            </div>
        </div>

    </main>

    <script>
        // Auto trigger browser print upon load
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                window.print();
            }, 600);
        });
    </script>
</body>
</html>
