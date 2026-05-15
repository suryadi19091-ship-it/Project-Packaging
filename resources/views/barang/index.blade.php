<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Kelola Master Barang') }}
            </h2>
            <div class="flex items-center gap-3">
                <button onclick="openModal('importModal')" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl text-sm flex items-center gap-2 shadow transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Import CSV
                </button>
                <button onclick="openAddModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm flex items-center gap-2 shadow transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Barang
                </button>
            </div>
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

            <!-- Items Table & Filters -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="relative w-full md:w-80">
                        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Cari barang..." class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-blue-500 transition">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <span class="text-xs text-slate-400 bg-slate-100 px-3 py-1.5 rounded-lg border border-slate-100 self-start md:self-auto">
                        Total: {{ count($items) }} Barang
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="itemsTable">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 uppercase text-xs font-semibold tracking-wider">
                                <th class="p-4 pl-6">Barang</th>
                                <th class="p-4">Kategori / Jenis</th>
                                <th class="p-4">Dimensi (P x L x T)</th>
                                <th class="p-4">Berat</th>
                                <th class="p-4">Tumpukan Max</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @forelse($items as $item)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <!-- Name and Color -->
                                    <td class="p-4 pl-6">
                                        <div class="flex items-center gap-3">
                                            <span class="w-4 h-4 rounded-md border border-slate-200 shrink-0 shadow-sm" style="background-color: {{ $item->warna }}"></span>
                                            <div class="space-y-0.5">
                                                <span class="font-semibold text-slate-800">{{ $item->nama_barang }}</span>
                                                <div class="flex items-center gap-1.5">
                                                    @if($item->status_fragile)
                                                        <span class="bg-rose-50 text-rose-600 text-[10px] font-bold px-1.5 py-0.5 rounded border border-rose-100 tracking-wider uppercase">Fragile ⚠️</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <!-- Category & Type -->
                                    <td class="p-4">
                                        <div class="space-y-0.5">
                                            <span class="text-slate-800 font-medium">{{ $item->kategoriBarang->nama_kategori ?? 'Umum' }}</span>
                                            <span class="text-xs text-slate-400 block">{{ $item->jenis_barang }}</span>
                                        </div>
                                    </td>
                                    <!-- Dimensions -->
                                    <td class="p-4 font-mono text-slate-600">
                                        {{ $item->panjang }} x {{ $item->lebar }} x {{ $item->tinggi }} cm
                                        <span class="text-xs text-slate-400 block">Vol: {{ number_format($item->volume / 1000, 1) }} L</span>
                                    </td>
                                    <!-- Weight -->
                                    <td class="p-4 font-semibold text-slate-800">{{ $item->berat }} kg</td>
                                    <!-- Max Stack -->
                                    <td class="p-4 text-center">
                                        <span class="bg-blue-50 text-blue-700 font-medium px-2.5 py-1 rounded-lg text-xs border border-blue-100">
                                            {{ $item->maksimal_tumpukan }} Tumpuk
                                        </span>
                                    </td>
                                    <!-- Actions -->
                                    <td class="p-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <button onclick="openEditModal({{ json_encode($item) }})" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </button>
                                            <form action="{{ route('barang.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-slate-400">
                                        Belum ada data barang. Klik "Tambah Barang" untuk memulai!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- ADD/EDIT MODAL -->
    <div id="itemModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-2xl max-w-4xl w-full shadow-2xl border border-slate-100 overflow-hidden transform transition-all">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h3 id="modalTitle" class="text-lg font-bold text-slate-800">Tambah Barang Baru</h3>
                <button onclick="closeModal('itemModal')" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form id="itemForm" method="POST" action="{{ route('barang.store') }}" class="p-6">
                @csrf
                <div id="methodContainer"></div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 1.5rem;">
                    <!-- Left Column: Inputs -->
                    <div class="space-y-4">
                        <div class="space-y-1">
                            <label class="text-xs font-semibold uppercase text-slate-500">Nama Barang</label>
                            <input type="text" name="nama_barang" id="nama_barang" required class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-xs font-semibold uppercase text-slate-500">Kategori</label>
                                <select name="kategori_barang_id" id="kategori_barang_id" required class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition">
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-semibold uppercase text-slate-500">Jenis Object</label>
                                <select name="jenis_barang" id="jenis_barang" required class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition">
                                    <option value="Box">Box (Kardus/Kubus)</option>
                                    <option value="Cylinder">Cylinder (Tabung/Drum)</option>
                                    <option value="Pallet">Pallet (Mebel/Papan)</option>
                                </select>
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

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-xs font-semibold uppercase text-slate-500">Berat (kg)</label>
                                <input type="number" step="0.1" name="berat" id="berat" required class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition">
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-semibold uppercase text-slate-500">Maks Tumpukan</label>
                                <input type="number" name="maksimal_tumpukan" id="maksimal_tumpukan" value="5" required class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 items-center">
                            <div class="space-y-1">
                                <label class="text-xs font-semibold uppercase text-slate-500">Warna Object 3D</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" name="warna" id="warna" value="#3B82F6" class="w-10 h-10 border border-slate-200 rounded-xl cursor-pointer p-1">
                                    <span class="text-xs text-slate-400">Klik untuk pilih warna</span>
                                </div>
                            </div>
                            <div class="flex items-center mt-4">
                                <input type="checkbox" name="status_fragile" id="status_fragile" value="1" class="w-4 h-4 text-blue-600 border-slate-200 rounded focus:ring-blue-500">
                                <label for="status_fragile" class="ml-2 text-sm font-semibold text-rose-600">⚠️ Barang Fragile</label>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: 3D Preview Canvas -->
                    <div class="flex flex-col h-full space-y-2">
                        <label class="text-xs font-semibold uppercase text-slate-500">Pratinjau Bentuk 3D (Real-Time) 📦</label>
                        <div id="item_3d_preview" class="w-full bg-slate-950 rounded-2xl overflow-hidden border border-slate-800 relative shadow-inner flex items-center justify-center" style="height: 320px; min-height: 320px; background-color: #020617; border: 1px solid #1e293b; border-radius: 1rem; position: relative;">
                            <!-- Canvas gets embedded here -->
                            <div class="absolute bottom-3 left-3 bg-slate-900/80 text-white text-[10px] px-2.5 py-1 rounded-lg border border-slate-700 font-medium pointer-events-none z-10" style="background-color: rgba(15, 23, 42, 0.85); color: #ffffff; padding: 4px 10px; border-radius: 8px;">
                                🖱️ Drag untuk memutar | Scroll untuk zoom
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2 bg-slate-50 -mx-6 -my-4 p-4 mt-6">
                    <button type="button" onclick="closeModal('itemModal')" class="px-4 py-2 border border-slate-200 hover:bg-slate-50 text-slate-600 text-sm font-semibold rounded-xl">Batal</button>
                    <button type="submit" style="background-color: #2563eb; color: #ffffff;" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- IMPORT CSV MODAL -->
    <div id="importModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden transform transition-all">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h3 class="text-lg font-bold text-slate-800">Import Barang dari CSV</h3>
                <button onclick="closeModal('importModal')" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('barang.import') }}" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <div class="p-4 bg-blue-50 text-blue-800 text-xs rounded-xl space-y-2 border border-blue-100 leading-relaxed">
                    <span class="font-bold">Format Kolom CSV (Tanpa Baris Header Spasi):</span>
                    <pre class="bg-slate-800 text-slate-100 p-2.5 rounded-lg overflow-x-auto text-[10px] font-mono leading-normal">
nama_barang,panjang,lebar,tinggi,berat,warna,jenis_barang,kategori_id,fragile,max_stack
TV LED 55,140,20,85,18.5,#8B5CF6,Box,1,true,3
Karton Pakaian,60,40,40,12.5,#10B981,Box,5,false,6
                    </pre>
                    <span class="block">Kategori ID: 1=Electronics, 2=Furniture, 3=Automotive Parts, 4=Glass & Fragile, 5=General Goods</span>
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-semibold uppercase text-slate-500">Pilih File CSV</label>
                    <input type="file" name="file_csv" required accept=".csv" class="w-full border border-slate-200 rounded-xl text-sm py-2 px-3 focus:outline-none focus:border-blue-500 transition">
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2 bg-slate-50 -mx-6 -my-4 p-4 mt-6">
                    <button type="button" onclick="closeModal('importModal')" class="px-4 py-2 border border-slate-200 hover:bg-slate-50 text-slate-600 text-sm font-semibold rounded-xl">Batal</button>
                    <button type="submit" style="background-color: #059669; color: #ffffff;" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl shadow-md">Upload & Import</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Load Three.js & OrbitControls for real-time 3D item preview -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>

    <script>
        let previewScene, previewCamera, previewRenderer, previewControls;
        let previewMesh;

        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            if (id === 'itemModal') {
                // Wait for the modal animation/render to finish so clientWidth/clientHeight is accurate
                setTimeout(() => {
                    if (!previewRenderer) {
                        initPreview3D();
                    } else {
                        // Re-trigger resize and sync mesh
                        const container = document.getElementById('item_3d_preview');
                        if (container && previewCamera && previewRenderer) {
                            const width = container.clientWidth;
                            const height = container.clientHeight;
                            previewCamera.aspect = width / height;
                            previewCamera.updateProjectionMatrix();
                            previewRenderer.setSize(width, height);
                        }
                        updatePreviewMesh();
                    }
                }, 150);
            }
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        function initPreview3D() {
            const container = document.getElementById('item_3d_preview');
            if (!container) return;

            const width = container.clientWidth;
            const height = container.clientHeight;

            // Scene
            previewScene = new THREE.Scene();
            previewScene.background = new THREE.Color(0x0a0f1d); // Sleek slate-950

            // Camera
            previewCamera = new THREE.PerspectiveCamera(45, width / height, 1, 2000);
            previewCamera.position.set(180, 180, 180);

            // Renderer
            previewRenderer = new THREE.WebGLRenderer({ antialias: true });
            previewRenderer.setSize(width, height);
            previewRenderer.shadowMap.enabled = true;
            container.appendChild(previewRenderer.domElement);

            // Orbit Controls
            previewControls = new THREE.OrbitControls(previewCamera, previewRenderer.domElement);
            previewControls.enableDamping = true;
            previewControls.dampingFactor = 0.05;
            previewControls.maxPolarAngle = Math.PI / 2 - 0.02; // Don't go under floor
            previewControls.minDistance = 30;
            previewControls.maxDistance = 1000;

            // Lights
            const ambient = new THREE.AmbientLight(0xffffff, 0.55);
            previewScene.add(ambient);

            const dirLight = new THREE.DirectionalLight(0xffffff, 0.6);
            dirLight.position.set(150, 300, 150);
            previewScene.add(dirLight);

            const pointLight = new THREE.PointLight(0x38bdf8, 0.4, 800);
            pointLight.position.set(-150, 150, -150);
            previewScene.add(pointLight);

            // Floor Grid Helper
            const grid = new THREE.GridHelper(400, 25, 0x3b82f6, 0x1e293b);
            grid.position.y = -60;
            previewScene.add(grid);

            // Draw Initial Mesh
            updatePreviewMesh();

            // Register Input Listeners for Live Updates
            ['panjang', 'lebar', 'tinggi', 'warna', 'jenis_barang'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.addEventListener('input', updatePreviewMesh);
                    el.addEventListener('change', updatePreviewMesh);
                }
            });

            // Render loop
            function animatePreview() {
                if (!previewRenderer) return;
                requestAnimationFrame(animatePreview);
                previewControls.update();

                // Soft continuous mesh rotation
                if (previewMesh) {
                    previewMesh.rotation.y += 0.004;
                }
                previewRenderer.render(previewScene, previewCamera);
            }
            animatePreview();
        }

        function updatePreviewMesh() {
            if (!previewScene) return;

            // Remove existing preview mesh
            if (previewMesh) {
                previewScene.remove(previewMesh);
                previewMesh.geometry.dispose();
                if (Array.isArray(previewMesh.material)) {
                    previewMesh.material.forEach(m => m.dispose());
                } else {
                    previewMesh.material.dispose();
                }
                previewMesh = null;
            }

            // Fetch live dimension values with elegant defaults
            const p = parseFloat(document.getElementById('panjang').value) || 60;
            const l = parseFloat(document.getElementById('lebar').value) || 50;
            const t = parseFloat(document.getElementById('tinggi').value) || 40;
            const warna = document.getElementById('warna').value || '#3b82f6';
            const jenis = document.getElementById('jenis_barang').value || 'Box';

            let geometry;
            if (jenis === 'Cylinder') {
                // Cylindrical shape
                const radius = Math.min(p, l) / 2;
                geometry = new THREE.CylinderGeometry(radius, radius, t, 32);
            } else if (jenis === 'Pallet') {
                // Flat palette shape
                geometry = new THREE.BoxGeometry(p, Math.max(t * 0.15, 6), l);
            } else {
                // Standard Box shape
                geometry = new THREE.BoxGeometry(p, t, l);
            }

            const material = new THREE.MeshStandardMaterial({
                color: new THREE.Color(warna),
                roughness: 0.45,
                metalness: 0.12,
                flatShading: true
            });

            previewMesh = new THREE.Mesh(geometry, material);
            
            // Align bottom of mesh with the grid floor (floor is at y = -60)
            const actualHeight = (jenis === 'Pallet') ? Math.max(t * 0.15, 6) : t;
            previewMesh.position.y = (actualHeight / 2) - 60;

            // Elegant black wireframe outline
            const outlineGeom = new THREE.EdgesGeometry(geometry);
            const outlineMat = new THREE.LineBasicMaterial({ color: 0x000000, linewidth: 1.5 });
            const outline = new THREE.LineSegments(outlineGeom, outlineMat);
            previewMesh.add(outline);

            previewScene.add(previewMesh);

            // Re-center OrbitControls camera target
            previewControls.target.set(0, (actualHeight / 2) - 60, 0);
        }

        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Barang Baru';
            document.getElementById('itemForm').action = "{{ route('barang.store') }}";
            document.getElementById('methodContainer').innerHTML = '';
            
            // Clear fields
            document.getElementById('nama_barang').value = '';
            document.getElementById('panjang').value = '60';
            document.getElementById('lebar').value = '50';
            document.getElementById('tinggi').value = '40';
            document.getElementById('berat').value = '10';
            document.getElementById('maksimal_tumpukan').value = '5';
            document.getElementById('warna').value = '#3B82F6';
            document.getElementById('status_fragile').checked = false;
            
            openModal('itemModal');
        }

        function openEditModal(item) {
            document.getElementById('modalTitle').textContent = 'Perbarui Data Barang';
            document.getElementById('itemForm').action = `/barang/${item.id}`;
            document.getElementById('methodContainer').innerHTML = '<input type="hidden" name="_method" value="PUT">';
            
            // Populate fields
            document.getElementById('nama_barang').value = item.nama_barang;
            document.getElementById('kategori_barang_id').value = item.kategori_barang_id;
            document.getElementById('jenis_barang').value = item.jenis_barang;
            document.getElementById('panjang').value = item.panjang;
            document.getElementById('lebar').value = item.lebar;
            document.getElementById('tinggi').value = item.tinggi;
            document.getElementById('berat').value = item.berat;
            document.getElementById('maksimal_tumpukan').value = item.maksimal_tumpukan;
            document.getElementById('warna').value = item.warna;
            document.getElementById('status_fragile').checked = item.status_fragile;
            
            openModal('itemModal');
        }

        function searchTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('itemsTable');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                let td = tr[i].getElementsByTagName('td')[0];
                if (td) {
                    let textValue = td.textContent || td.innerText;
                    if (textValue.toLowerCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>
</x-app-layout>
