<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Riwayat Simulasi Packaging') }}
            </h2>
            <a href="{{ route('simulasi.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm flex items-center gap-2 shadow transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Buat Simulasi Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Success Alert -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-3 text-emerald-800 text-sm shadow-sm">
                    <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Simulations Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-bold text-lg text-slate-800">Daftar Simulasi</h3>
                    <span class="text-xs text-slate-400 bg-slate-100 px-3 py-1.5 rounded-lg border border-slate-100 font-semibold">
                        Total: {{ count($simulations) }} Simulasi
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 uppercase text-xs font-semibold tracking-wider">
                                <th class="p-4 pl-6">Nama Simulasi</th>
                                <th class="p-4">Tanggal Dibuat</th>
                                <th class="p-4 text-center">Jumlah Barang</th>
                                <th class="p-4 text-right">Total Berat (kg)</th>
                                <th class="p-4 text-right">Total Volume (m³)</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @forelse($simulations as $sim)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="p-4 pl-6 font-semibold text-slate-800">{{ $sim->nama_simulasi }}</td>
                                    <td class="p-4 text-slate-500">{{ $sim->tanggal_simulasi->format('d M Y H:i') }}</td>
                                    <td class="p-4 text-center">
                                        <span class="bg-indigo-50 text-indigo-700 font-semibold px-3 py-1 rounded-full text-xs">
                                            {{ $sim->total_barang }} unit
                                        </span>
                                    </td>
                                    <td class="p-4 text-right font-mono font-medium text-slate-800">{{ number_format($sim->total_berat, 1) }}</td>
                                    <td class="p-4 text-right font-mono font-medium text-slate-800">{{ number_format($sim->total_volume / 1000000, 2) }}</td>
                                    <td class="p-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('simulasi.show', $sim->id) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-xl transition flex items-center gap-1 text-xs font-semibold" title="Buka Visualisasi 3D">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                Visual 3D
                                            </a>
                                            <a href="{{ route('simulasi.export_pdf', $sim->id) }}" target="_blank" class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-xl transition flex items-center gap-1 text-xs font-semibold" title="Cetak PDF">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                Cetak PDF
                                            </a>
                                            <form action="{{ route('simulasi.destroy', $sim->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus simulasi ini?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-xl transition flex items-center gap-1 text-xs font-semibold" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-slate-400">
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
</x-app-layout>
