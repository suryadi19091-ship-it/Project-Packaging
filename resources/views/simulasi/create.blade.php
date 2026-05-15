<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Buat Simulasi Packaging Baru') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm shadow-sm">
                    <span class="font-bold block mb-1">⚠️ Gagal Memulai Simulasi:</span>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('simulasi.run') }}" method="POST" id="simForm" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                @csrf
                
                <!-- Left Panel: Settings -->
                <div class="space-y-6 lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-5">
                        <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                            <span class="p-1.5 bg-blue-50 text-blue-600 rounded-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                            </span>
                            Pengaturan Simulasi
                        </h3>

                        <!-- Simulation Name -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold uppercase text-slate-500">Nama Simulasi</label>
                            <input type="text" name="nama_simulasi" required value="Simulasi - {{ now()->format('d/m/Y H:i') }}" class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition font-medium">
                        </div>

                        <!-- Container Type -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold uppercase text-slate-500">Pilih Tipe Kontainer</label>
                            <select name="kontainer_id" id="kontainer_select" required class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition font-medium">
                                @foreach($containers as $c)
                                    <option value="{{ $c->id }}" data-vol="{{ number_format($c->volume / 1000000, 2) }}" data-weight="{{ number_format($c->kapasitas_berat, 0) }}">
                                        {{ $c->nama_kontainer }} ({{ $c->jenis_kontainer }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Container Quick Stats Info Box -->
                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2 text-xs text-slate-600" id="containerInfoBox">
                            <span class="font-bold block text-slate-800">Spesifikasi Kontainer:</span>
                            <div class="flex justify-between">
                                <span>Kapasitas Volume:</span>
                                <span class="font-bold text-slate-800" id="infoVol">0.0 m³</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Batas Maks Berat:</span>
                                <span class="font-bold text-slate-800" id="infoWeight">0 kg</span>
                            </div>
                        </div>

                        <!-- Multi-container Toggle -->
                        <div class="flex items-center gap-3 pt-2">
                            <input type="checkbox" name="multi_container" id="multi_container" value="1" checked class="w-4 h-4 text-blue-600 border-slate-200 rounded focus:ring-blue-500">
                            <div class="space-y-0.5">
                                <label for="multi_container" class="text-sm font-semibold text-slate-800">Simulasi Multi-Kontainer</label>
                                <span class="text-xs text-slate-400 block leading-tight">Gunakan kontainer tambahan jika barang melebihi kapasitas</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-xl font-bold text-center hover:from-emerald-700 hover:to-teal-700 shadow-md hover:shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                            Mulai Simulasi 3D 🚀
                        </button>
                    </div>
                </div>

                <!-- Right Panel: Items Selection Grid -->
                <div class="space-y-6 lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-100 pb-3 gap-3">
                            <h3 class="font-bold text-lg text-slate-800 flex items-center gap-2">
                                <span class="p-1.5 bg-indigo-50 text-indigo-600 rounded-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                </span>
                                Pilih Barang & Jumlah Muat
                            </h3>
                            <span class="text-xs text-slate-400 bg-slate-100 px-2.5 py-1.5 rounded-lg border border-slate-100 font-semibold self-start sm:self-auto">
                                Masukkan jumlah pada barang yang akan dikirim
                            </span>
                        </div>

                        <!-- Card Grid for items with quantity input -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($items as $index => $item)
                                <div class="bg-slate-50/50 border border-slate-200/60 rounded-2xl p-4 flex flex-col justify-between space-y-4 hover:border-blue-300 hover:bg-slate-50 transition-all duration-200">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-3.5 h-3.5 rounded-md border border-slate-200 shrink-0" style="background-color: {{ $item->warna }}"></span>
                                            <div class="space-y-0.5">
                                                <span class="font-bold text-slate-800 text-sm block leading-tight">{{ $item->nama_barang }}</span>
                                                <span class="text-[11px] text-slate-400 font-medium bg-white border border-slate-100 px-1.5 py-0.5 rounded uppercase">{{ $item->jenis_barang }}</span>
                                            </div>
                                        </div>
                                        @if($item->status_fragile)
                                            <span class="bg-rose-50 text-rose-600 text-[9px] font-bold px-1.5 py-0.5 rounded border border-rose-100 whitespace-nowrap">FRAGILE ⚠️</span>
                                        @endif
                                    </div>

                                    <!-- Specs -->
                                    <div class="grid grid-cols-2 gap-2 text-xs text-slate-500 bg-white p-2.5 border border-slate-200/40 rounded-xl">
                                        <div>P x L x T: <strong class="text-slate-700 font-semibold">{{ $item->panjang }}x{{ $item->lebar }}x{{ $item->tinggi }} cm</strong></div>
                                        <div>Berat: <strong class="text-slate-700 font-semibold">{{ $item->berat }} kg</strong></div>
                                        <div class="col-span-2 text-[11px]">Kategori: <strong class="text-slate-700 font-semibold">{{ $item->kategoriBarang->nama_kategori ?? 'Umum' }}</strong></div>
                                    </div>

                                    <!-- Qty Input -->
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="text-xs font-semibold text-slate-400 uppercase">Jumlah Unit</span>
                                        <div class="flex items-center gap-1.5 w-32">
                                            <!-- Hidden ID to send with array -->
                                            <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                                            
                                            <!-- Numeric Qty Input -->
                                            <button type="button" onclick="adjustQty({{ $index }}, -1)" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center font-bold text-slate-500 hover:bg-slate-100 transition">-</button>
                                            <input type="number" name="items[{{ $index }}][qty]" id="qty_{{ $index }}" value="0" min="0" class="w-12 border border-slate-200 rounded-lg text-center text-sm py-1 px-1 focus:outline-none focus:border-blue-500 font-bold text-slate-800">
                                            <button type="button" onclick="adjustQty({{ $index }}, 1)" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center font-bold text-slate-500 hover:bg-slate-100 transition">+</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('kontainer_select');
            
            function updateContainerInfo() {
                const selectedOption = select.options[select.selectedIndex];
                const vol = selectedOption.getAttribute('data-vol');
                const weight = selectedOption.getAttribute('data-weight');
                
                document.getElementById('infoVol').textContent = `${vol} m³`;
                document.getElementById('infoWeight').textContent = `${weight} kg`;
            }
            
            select.addEventListener('change', updateContainerInfo);
            updateContainerInfo(); // initial call
        });

        function adjustQty(index, amount) {
            const input = document.getElementById(`qty_${index}`);
            let val = parseInt(input.value) || 0;
            val = Math.max(0, val + amount);
            input.value = val;
        }

        // Form validation to ensure at least one item has quantity > 0
        document.getElementById('simForm').addEventListener('submit', function(e) {
            const inputs = document.querySelectorAll('input[id^="qty_"]');
            let hasItems = false;
            
            inputs.forEach(input => {
                if (parseInt(input.value) > 0) {
                    hasItems = true;
                }
            });
            
            if (!hasItems) {
                e.preventDefault();
                alert('Silakan masukkan jumlah unit minimal 1 barang untuk disimulasikan!');
            }
        });
    </script>
</x-app-layout>
