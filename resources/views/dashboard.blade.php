<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Dashboard Analitik') }}
            </h2>
            <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1.5 rounded-lg border border-gray-200">
                Waktu Lokal: {{ now()->translatedFormat('d F Y') }}
            </span>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Cards Grid: Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Card 1: Total Barang -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex items-center justify-between hover:shadow-md transition duration-300 transform hover:-translate-y-0.5">
                    <div class="space-y-2">
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Jenis Barang</p>
                        <h3 class="text-3xl font-bold text-slate-800">{{ $totalBarang }}</h3>
                        <p class="text-xs text-emerald-600 flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            Tersedia di database
                        </p>
                    </div>
                    <div class="p-4 bg-blue-50 text-blue-600 rounded-2xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                </div>

                <!-- Card 2: Total Kontainer -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex items-center justify-between hover:shadow-md transition duration-300 transform hover:-translate-y-0.5">
                    <div class="space-y-2">
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Tipe Kontainer</p>
                        <h3 class="text-3xl font-bold text-slate-800">{{ $totalKontainer }}</h3>
                        <p class="text-xs text-slate-400">Siap untuk simulasi</p>
                    </div>
                    <div class="p-4 bg-emerald-50 text-emerald-600 rounded-2xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </div>
                </div>

                <!-- Card 3: Total Simulasi -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex items-center justify-between hover:shadow-md transition duration-300 transform hover:-translate-y-0.5">
                    <div class="space-y-2">
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Total Simulasi</p>
                        <h3 class="text-3xl font-bold text-slate-800">{{ $totalSimulasi }}</h3>
                        <p class="text-xs text-emerald-600">Disimpan di sistem</p>
                    </div>
                    <div class="p-4 bg-indigo-50 text-indigo-600 rounded-2xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                </div>

                <!-- Card 4: Total Berat Dikirim -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex items-center justify-between hover:shadow-md transition duration-300 transform hover:-translate-y-0.5">
                    <div class="space-y-2">
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Total Muatan</p>
                        <h3 class="text-2xl font-bold text-slate-800">{{ number_format($totalWeightShipped, 1) }} kg</h3>
                        <p class="text-xs text-slate-500">{{ $totalBarangShipped }} barang terhitung</p>
                    </div>
                    <div class="p-4 bg-amber-50 text-amber-600 rounded-2xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                    </div>
                </div>

            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Main Chart -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 lg:col-span-2 space-y-4">
                    <div class="flex items-center justify-between">
                        <h4 class="font-semibold text-lg text-slate-800">Tren Kapasitas Simulasi</h4>
                        <span class="text-xs text-slate-400 bg-slate-100 px-2 py-1 rounded">7 Simulasi Terakhir</span>
                    </div>
                    <div class="h-80 w-full relative">
                        @if(count($chartLabels) > 0)
                            <canvas id="capacityChart"></canvas>
                        @else
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-400">
                                <svg class="w-12 h-12 mb-2 stroke-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <p class="text-sm">Belum ada data simulasi untuk ditampilkan</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Action & Info -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <h4 class="font-semibold text-lg text-slate-800">Mulai Simulasi Baru</h4>
                        <p class="text-sm text-slate-500 leading-relaxed">
                            Simulasikan penyusunan barang Anda ke dalam kontainer kapal laut dengan visualisasi 3D interaktif secara presisi, bebas dari overlap, dan mengoptimalkan kapasitas muat.
                        </p>
                        <div class="p-4 bg-blue-50/50 rounded-xl border border-blue-100 space-y-2 text-sm text-blue-800">
                            <span class="font-semibold block">💡 Fitur Unggulan:</span>
                            <ul class="list-disc list-inside space-y-1 text-xs text-blue-700">
                                <li>Algoritma First Fit Decreasing (FFD)</li>
                                <li>Multi Container Auto-packing</li>
                                <li>Interaksi 3D Drag & Drop</li>
                                <li>Prioritas Barang Fragile & Ringan</li>
                            </ul>
                        </div>
                    </div>
                    <a href="{{ route('simulasi.create') }}" class="w-full py-4 px-6 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-xl font-medium text-center hover:from-emerald-700 hover:to-teal-700 shadow-md hover:shadow-lg transition-all duration-300">
                        Buat Simulasi Baru 🚀
                    </a>
                </div>

            </div>

            <!-- History Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <h4 class="font-semibold text-lg text-slate-800">Riwayat Simulasi Terbaru</h4>
                    <a href="{{ route('simulasi.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lihat Semua →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 uppercase text-xs font-semibold tracking-wider">
                                <th class="p-4 pl-6">Nama Simulasi</th>
                                <th class="p-4">Tanggal</th>
                                <th class="p-4 text-center">Jumlah Barang</th>
                                <th class="p-4 text-right">Total Berat</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @forelse($history as $sim)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="p-4 pl-6 font-medium text-slate-800">{{ $sim->nama_simulasi }}</td>
                                    <td class="p-4 text-slate-500">{{ $sim->tanggal_simulasi->format('d M Y H:i') }}</td>
                                    <td class="p-4 text-center">
                                        <span class="bg-indigo-50 text-indigo-700 font-semibold px-2.5 py-1 rounded-full text-xs">
                                            {{ $sim->total_barang }} unit
                                        </span>
                                    </td>
                                    <td class="p-4 text-right font-semibold text-slate-800">{{ number_format($sim->total_berat, 1) }} kg</td>
                                    <td class="p-4 text-center">
                                        <div class="flex items-center justify-center space-x-2">
                                            <a href="{{ route('simulasi.show', $sim->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-xl transition duration-200" title="Visualisasi 3D">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                            <a href="{{ route('simulasi.export_pdf', $sim->id) }}" target="_blank" class="p-2 text-rose-600 hover:bg-rose-50 rounded-xl transition duration-200" title="Export PDF">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-slate-400">
                                        Belum ada riwayat simulasi. Klik "Buat Simulasi Baru" untuk memulai!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js and Custom logic -->
    @if(count($chartLabels) > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const ctx = document.getElementById('capacityChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($chartLabels) !!},
                        datasets: [
                            {
                                label: 'Total Berat Muatan (kg)',
                                data: {!! json_encode($chartWeightData) !!},
                                borderColor: '#3B82F6',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4
                            },
                            {
                                label: 'Total Barang (Unit)',
                                data: {!! json_encode($chartBarangData) !!},
                                borderColor: '#8B5CF6',
                                backgroundColor: 'rgba(139, 92, 246, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4,
                                yAxisID: 'y1'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                            }
                        },
                        scales: {
                            y: {
                                type: 'linear',
                                display: true,
                                position: 'left',
                                title: {
                                    display: true,
                                    text: 'Berat (kg)'
                                }
                            },
                            y1: {
                                type: 'linear',
                                display: true,
                                position: 'right',
                                grid: {
                                    drawOnChartArea: false,
                                },
                                title: {
                                    display: true,
                                    text: 'Unit'
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif
</x-app-layout>
