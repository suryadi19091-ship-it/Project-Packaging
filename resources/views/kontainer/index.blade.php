<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Kelola Master Kontainer') }}
            </h2>
            <button onclick="openAddModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm flex items-center gap-2 shadow transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Kontainer
            </button>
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

            <!-- Containers Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($containers as $container)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-between space-y-6 hover:shadow-md transition duration-200">
                        <div class="space-y-4">
                            <!-- Title & Badge -->
                            <div class="flex items-start justify-between">
                                <div class="space-y-1">
                                    <h3 class="font-bold text-lg text-slate-800">{{ $container->nama_kontainer }}</h3>
                                    <span class="text-xs text-slate-400 bg-slate-100 px-2 py-1 rounded border border-slate-100 font-medium">
                                        Tipe: {{ $container->jenis_kontainer }}
                                    </span>
                                </div>
                                <div class="p-2.5 bg-blue-50 text-blue-600 rounded-xl">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                </div>
                            </div>

                            <!-- Specs -->
                            <div class="grid grid-cols-2 gap-4 pt-2 text-sm">
                                <div class="space-y-1">
                                    <span class="text-xs text-slate-400 font-medium uppercase">Kapasitas Berat</span>
                                    <span class="font-semibold text-slate-800 block">{{ number_format($container->kapasitas_berat, 0) }} kg</span>
                                </div>
                                <div class="space-y-1">
                                    <span class="text-xs text-slate-400 font-medium uppercase">Volume Ruang</span>
                                    <span class="font-semibold text-slate-800 block">{{ number_format($container->volume / 1000000, 2) }} m³</span>
                                </div>
                                <div class="space-y-1 col-span-2">
                                    <span class="text-xs text-slate-400 font-medium uppercase block">Dimensi Internal (P x L x T)</span>
                                    <span class="font-mono text-slate-700 font-medium block">
                                        {{ $container->panjang }} x {{ $container->lebar }} x {{ $container->tinggi }} cm
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                            <button onclick="openEditModal({{ json_encode($container) }})" class="p-2 text-blue-600 hover:bg-blue-50 rounded-xl transition flex items-center gap-1.5 text-xs font-semibold" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Edit Specs
                            </button>
                            <form action="{{ route('kontainer.destroy', $container->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kontainer ini?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-xl transition flex items-center gap-1.5 text-xs font-semibold" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl p-8 text-center text-slate-400 border border-slate-100">
                        Belum ada data kontainer. Klik "Tambah Kontainer" untuk memulai!
                    </div>
                @endforelse
            </div>

        </div>
    </div>

    <!-- ADD/EDIT MODAL -->
    <div id="containerModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-100 overflow-hidden transform transition-all">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h3 id="modalTitle" class="text-lg font-bold text-slate-800">Tambah Kontainer Baru</h3>
                <button onclick="closeModal('containerModal')" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form id="containerForm" method="POST" action="{{ route('kontainer.store') }}" class="p-6 space-y-4">
                @csrf
                <div id="methodContainer"></div>

                <div class="space-y-1">
                    <label class="text-xs font-semibold uppercase text-slate-500">Nama Kontainer</label>
                    <input type="text" name="nama_kontainer" id="nama_kontainer" required class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-semibold uppercase text-slate-500">Jenis Kontainer</label>
                        <input type="text" name="jenis_kontainer" id="jenis_kontainer" required placeholder="Contoh: 20ft Standard, 40ft HQ" class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-semibold uppercase text-slate-500">Kapasitas Berat (kg)</label>
                        <input type="number" step="0.1" name="kapasitas_berat" id="kapasitas_berat" required class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="space-y-1">
                        <label class="text-xs font-semibold uppercase text-slate-500">Panjang (cm)</label>
                        <input type="number" step="0.1" name="panjang" id="panjang" required class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-semibold uppercase text-slate-500">Lebar (cm)</label>
                        <input type="number" step="0.1" name="lebar" id="lebar" required class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-semibold uppercase text-slate-500">Tinggi (cm)</label>
                        <input type="number" step="0.1" name="tinggi" id="tinggi" required class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2 bg-slate-50 -mx-6 -my-4 p-4 mt-6">
                    <button type="button" onclick="closeModal('containerModal')" class="px-4 py-2 border border-slate-200 hover:bg-slate-50 text-slate-600 text-sm font-semibold rounded-xl">Batal</button>
                    <button type="submit" style="background-color: #2563eb; color: #ffffff;" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Kontainer Baru';
            document.getElementById('containerForm').action = "{{ route('kontainer.store') }}";
            document.getElementById('methodContainer').innerHTML = '';
            
            // Clear fields
            document.getElementById('nama_kontainer').value = '';
            document.getElementById('jenis_kontainer').value = '';
            document.getElementById('kapasitas_berat').value = '';
            document.getElementById('panjang').value = '';
            document.getElementById('lebar').value = '';
            document.getElementById('tinggi').value = '';
            
            openModal('containerModal');
        }

        function openEditModal(container) {
            document.getElementById('modalTitle').textContent = 'Perbarui Spesifikasi Kontainer';
            document.getElementById('containerForm').action = `/kontainer/${container.id}`;
            document.getElementById('methodContainer').innerHTML = '<input type="hidden" name="_method" value="PUT">';
            
            // Populate fields
            document.getElementById('nama_kontainer').value = container.nama_kontainer;
            document.getElementById('jenis_kontainer').value = container.jenis_kontainer;
            document.getElementById('kapasitas_berat').value = container.kapasitas_berat;
            document.getElementById('panjang').value = container.panjang;
            document.getElementById('lebar').value = container.lebar;
            document.getElementById('tinggi').value = container.tinggi;
            
            openModal('containerModal');
        }
    </script>
</x-app-layout>
