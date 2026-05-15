<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    {{ __('Visualisasi Hasil Simulasi') }}
                </h2>
                <p class="text-sm text-slate-500 mt-0.5">Nama Simulasi: <strong>{{ $simulasi->nama_simulasi }}</strong></p>
            </div>
            
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('simulasi.index') }}" class="px-4 py-2 border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold rounded-xl text-sm transition">
                    Kembali Ke Riwayat
                </a>
                <a href="{{ route('simulasi.export_pdf', $simulasi->id) }}" target="_blank" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm shadow-md hover:shadow-lg transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Cetak PDF 📄
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Visualizer Canvas Container and Sidebars -->
    <div class="py-6 bg-slate-950 min-h-screen text-slate-200">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
                
                <!-- Left Control Panel: Stats and Controls -->
                <div class="xl:col-span-1 space-y-6">
                    
                    <!-- Container Switcher (For Multi-container) -->
                    @if(count($packedContainers) > 1)
                        <div class="bg-slate-900 rounded-2xl border border-slate-800 p-5 space-y-3 shadow-xl">
                            <span class="text-xs font-bold text-blue-400 uppercase tracking-wider block">Multi-Kontainer Terdeteksi ({{ count($packedContainers) }} Kontainer)</span>
                            <label class="text-sm text-slate-300 font-semibold">Pilih Kontainer Aktif:</label>
                            <select id="container_num_selector" onchange="switchContainer(this.value)" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3 text-sm text-white focus:outline-none focus:border-blue-500 transition">
                                @foreach($packedContainers as $index => $c)
                                    <option value="{{ $c['container_num'] }}">Kontainer #{{ $c['container_num'] }} ({{ count($c['items']) }} Barang)</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <!-- Capacity Panel -->
                    <div class="bg-slate-900 rounded-2xl border border-slate-800 p-5 space-y-4 shadow-xl">
                        <h3 class="font-bold text-base text-white border-b border-slate-800 pb-3 flex items-center gap-2">
                            <span class="p-1.5 bg-blue-950 text-blue-400 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </span>
                            Kapasitas & Muatan Kontainer
                        </h3>

                        <!-- Volume Utilization -->
                        <div class="space-y-1">
                            <div class="flex justify-between text-xs font-semibold">
                                <span class="text-slate-400">Pemanfaatan Volume</span>
                                <span class="text-blue-400" id="statVolUtil">0.0%</span>
                            </div>
                            <div class="w-full bg-slate-950 h-2.5 rounded-full overflow-hidden border border-slate-800">
                                <div id="statVolBar" class="bg-gradient-to-r from-blue-500 to-indigo-500 h-full transition-all duration-500" style="width: 0%"></div>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-500 font-mono">
                                <span id="statVolUsed">0 m³</span>
                                <span>Max: {{ number_format($containerType->volume / 1000000, 2) }} m³</span>
                            </div>
                        </div>

                        <!-- Weight Utilization -->
                        <div class="space-y-1">
                            <div class="flex justify-between text-xs font-semibold">
                                <span class="text-slate-400">Pemanfaatan Berat</span>
                                <span class="text-blue-400" id="statWeightUtil">0.0%</span>
                            </div>
                            <div class="w-full bg-slate-950 h-2.5 rounded-full overflow-hidden border border-slate-800">
                                <div id="statWeightBar" class="bg-gradient-to-r from-teal-500 to-emerald-500 h-full transition-all duration-500" style="width: 0%"></div>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-500 font-mono">
                                <span id="statWeightUsed">0 kg</span>
                                <span>Max: {{ number_format($containerType->kapasitas_berat, 0) }} kg</span>
                            </div>
                        </div>

                        <!-- General Stats Boxes -->
                        <div class="grid grid-cols-2 gap-3 pt-2 text-xs">
                            <div class="bg-slate-950 p-3 rounded-xl border border-slate-800 text-center space-y-1">
                                <span class="text-[10px] uppercase text-slate-500 font-bold block">Sisa Ruang</span>
                                <strong id="statEmptySpace" class="text-white text-sm font-mono block">0.0 m³</strong>
                            </div>
                            <div class="bg-slate-950 p-3 rounded-xl border border-slate-800 text-center space-y-1">
                                <span class="text-[10px] uppercase text-slate-500 font-bold block">Total Barang</span>
                                <strong id="statTotalItems" class="text-white text-sm font-mono block">0 unit</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Visualizer Controls Panel -->
                    <div class="bg-slate-900 rounded-2xl border border-slate-800 p-5 space-y-4 shadow-xl">
                        <h3 class="font-bold text-base text-white border-b border-slate-800 pb-3 flex items-center gap-2">
                            💡 Alat Kontrol 3D
                        </h3>
                        
                        <div class="space-y-2">
                            <!-- Play Loading Animation Button -->
                            <button onclick="playLoadingAnimation()" class="w-full py-2.5 px-4 bg-slate-800 hover:bg-slate-700 text-white font-semibold rounded-xl text-xs transition flex items-center justify-center gap-2 border border-slate-700">
                                <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                                Putar Animasi Loading
                            </button>
                            <!-- Reset Camera View -->
                            <button onclick="resetCamera()" class="w-full py-2 px-4 bg-slate-800/50 hover:bg-slate-800 text-slate-400 hover:text-white font-semibold rounded-xl text-xs transition flex items-center justify-center gap-2">
                                Atur Ulang Pandangan Kamera
                            </button>
                            <!-- Ocean Wave Toggle -->
                            <div class="flex items-center justify-between p-2.5 bg-slate-950 border border-slate-800 rounded-xl mt-1.5">
                                <span class="text-[11px] font-semibold text-slate-300 flex items-center gap-1.5">
                                    🌊 Ombak Laut Aktif
                                </span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="wave_toggle" checked onchange="toggleWave(this.checked)" class="sr-only peer">
                                    <div class="w-8 h-4.5 bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2.5px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3.5 after:w-3.5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            <!-- Cage & Wrapping Toggle -->
                            <div class="flex items-center justify-between p-2.5 bg-slate-950 border border-slate-800 rounded-xl mt-1.5">
                                <span class="text-[11px] font-semibold text-slate-300 flex items-center gap-1.5">
                                    ⛓️ Cage & Plastic Wrap
                                </span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="cage_toggle" onchange="toggleCage(this.checked)" class="sr-only peer">
                                    <div class="w-8 h-4.5 bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2.5px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3.5 after:w-3.5 after:transition-all peer-checked:bg-emerald-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Center Panel: 3D Canvas -->
                <div class="xl:col-span-3 space-y-6">
                    <div class="relative bg-slate-950 rounded-2xl border border-slate-800 overflow-hidden shadow-2xl h-[700px] w-full" id="canvas_parent">
                        
                        <!-- Floating Hover Tooltip -->
                        <div id="boxTooltip" class="absolute hidden bg-slate-900/90 border border-slate-700 text-slate-100 p-3 rounded-lg text-xs font-semibold pointer-events-none shadow-xl z-20 space-y-1 max-w-[200px]">
                            <p id="tipName" class="font-bold text-blue-400 border-b border-slate-700 pb-1 mb-1"></p>
                            <p id="tipDims"></p>
                            <p id="tipWeight"></p>
                        </div>

                        <!-- 3D Canvas -->
                        <div id="3d_canvas" class="w-full h-full"></div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Load Three.js and OrbitControls via CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
    
    <script>
        // Global variables
        let scene, camera, renderer, controls;
        let containerMesh, containerOutline;
        let boxesData = @json($packedContainers);
        let activeContainerNum = 1;
        let boxMeshes = [];
        let shipGroup;
        let waveActive = true;
        let cageActive = false;

        // Container Inner Dimensions
        const cW = {{ $containerType->panjang }};
        const cH = {{ $containerType->tinggi }};
        const cD = {{ $containerType->lebar }};
        const cWeightMax = {{ $containerType->kapasitas_berat }};

        document.addEventListener('DOMContentLoaded', function () {
            init3D();
            switchContainer(1);
            animate();
        });

        function toggleWave(active) {
            waveActive = active;
            if (!waveActive && shipGroup) {
                shipGroup.position.y = 0;
                shipGroup.rotation.x = 0;
                shipGroup.rotation.z = 0;
            }
        }

        function toggleCage(active) {
            cageActive = active;
            switchContainer(activeContainerNum); // Rebuild boxes with or without cages
        }

        function init3D() {
            const containerDiv = document.getElementById('3d_canvas');
            const width = containerDiv.clientWidth;
            const height = containerDiv.clientHeight;

            // 1. Initialize Scene and Fog
            scene = new THREE.Scene();
            scene.background = new THREE.Color(0x0a1628); // Deep ocean dark blue
            scene.fog = new THREE.FogExp2(0x0a1628, 0.00018); // Maritime fog

            // Create Ship Group (all container elements sit inside and sway together)
            shipGroup = new THREE.Group();
            scene.add(shipGroup);

            // 2. Initialize Camera
            camera = new THREE.PerspectiveCamera(45, width / height, 1, 15000);
            camera.position.set(cW * 1.6, cH * 2.2, cD * 2.2);

            // 3. Initialize Renderer
            renderer = new THREE.WebGLRenderer({ antialias: true });
            renderer.setSize(width, height);
            renderer.shadowMap.enabled = true;
            renderer.shadowMap.type = THREE.PCFSoftShadowMap;
            containerDiv.appendChild(renderer.domElement);

            // 4. Initialize OrbitControls
            controls = new THREE.OrbitControls(camera, renderer.domElement);
            controls.enableDamping = true;
            controls.dampingFactor = 0.05;
            controls.maxPolarAngle = Math.PI / 2 - 0.05; // Prevent going under the ocean
            controls.minDistance = 50;
            controls.maxDistance = 8000;

            // 5. Add Realistic Lights
            const ambientLight = new THREE.AmbientLight(0xffffff, 0.4);
            scene.add(ambientLight);

            const dirLight = new THREE.DirectionalLight(0xffffff, 0.65);
            dirLight.position.set(cW * 2, cH * 5, cD * 2);
            dirLight.castShadow = true;
            dirLight.shadow.mapSize.width = 2048;
            dirLight.shadow.mapSize.height = 2048;
            scene.add(dirLight);

            const pointLight = new THREE.PointLight(0x38bdf8, 0.35, 4000);
            pointLight.position.set(-cW, cH * 3, -cD);
            scene.add(pointLight);

            // 6. Massive Animated Ocean Floor
            const oceanGeom = new THREE.PlaneGeometry(30000, 30000, 30, 30);
            const oceanMat = new THREE.MeshPhongMaterial({
                color: 0x0c2744,
                roughness: 0.5,
                metalness: 0.2,
                flatShading: true,
                shininess: 45
            });
            const ocean = new THREE.Mesh(oceanGeom, oceanMat);
            ocean.rotation.x = -Math.PI / 2;
            ocean.position.y = -180; // Well below the ship deck
            scene.add(ocean);

            // 7. Stylized Container Cargo Ship Hull
            const hullGeom = new THREE.BoxGeometry(cW * 2.8, 140, cD * 2.2);
            const hullMat = new THREE.MeshPhongMaterial({ color: 0x111827, roughness: 0.6, metalness: 0.3 });
            const shipHull = new THREE.Mesh(hullGeom, hullMat);
            shipHull.position.set(cW / 2, -70.5, cD / 2);
            shipHull.castShadow = true;
            shipHull.receiveShadow = true;
            shipGroup.add(shipHull);

            // Red anti-fouling hull bottom
            const bottomGeom = new THREE.BoxGeometry(cW * 2.8, 30, cD * 2.2);
            const bottomMat = new THREE.MeshPhongMaterial({ color: 0x851c1c, roughness: 0.7 });
            const shipBottom = new THREE.Mesh(bottomGeom, bottomMat);
            shipBottom.position.set(cW / 2, -155.5, cD / 2);
            shipGroup.add(shipBottom);

            // Pointed ship bow at the front
            const bowGeom = new THREE.ConeGeometry(cD * 1.1, cW * 0.8, 4);
            const bowMat = new THREE.MeshPhongMaterial({ color: 0x111827, roughness: 0.6 });
            const bow = new THREE.Mesh(bowGeom, bowMat);
            bow.rotation.z = -Math.PI / 2;
            bow.rotation.y = Math.PI / 4;
            bow.position.set(cW * 1.8, -70.5, cD / 2);
            shipGroup.add(bow);

            // White bridge cabin at the rear
            const cabinGeom = new THREE.BoxGeometry(cW * 0.45, 180, cD * 1.4);
            const cabinMat = new THREE.MeshPhongMaterial({ color: 0xf1f5f9, roughness: 0.5 });
            const cabin = new THREE.Mesh(cabinGeom, cabinMat);
            cabin.position.set(-cW * 0.9, 20.5, cD / 2);
            shipGroup.add(cabin);

            // Windows on ship cabin
            const windowsGeom = new THREE.BoxGeometry(cW * 0.1, 20, cD * 1.0);
            const windowsMat = new THREE.MeshBasicMaterial({ color: 0x38bdf8 });
            const windows = new THREE.Mesh(windowsGeom, windowsMat);
            windows.position.set(-cW * 0.84, 75.5, cD / 2);
            shipGroup.add(windows);

            // 8. Container Deck Floor Grid
            const gridHelper = new THREE.GridHelper(Math.max(cW, cD) * 2, 20, 0x3b82f6, 0x1e293b);
            gridHelper.position.y = -0.5;
            shipGroup.add(gridHelper);

            // 9. Semi-transparent Container
            const cGeom = new THREE.BoxGeometry(cW, cH, cD);
            const cMat = new THREE.MeshPhongMaterial({
                color: 0x475569,
                transparent: true,
                opacity: 0.08,
                depthWrite: false,
                side: THREE.DoubleSide
            });
            containerMesh = new THREE.Mesh(cGeom, cMat);
            containerMesh.position.set(cW / 2, cH / 2, cD / 2);
            shipGroup.add(containerMesh);

            // Container Outline
            containerOutline = new THREE.BoxHelper(containerMesh, 0x3b82f6);
            shipGroup.add(containerOutline);

            window.addEventListener('resize', onWindowResize);
        }

        function switchContainer(cNum) {
            activeContainerNum = parseInt(cNum);
            const activeContainer = boxesData[activeContainerNum];
            if (!activeContainer) return;

            // Update stats panel
            document.getElementById('statVolUtil').textContent = `${activeContainer.volume_utilization.toFixed(1)}%`;
            document.getElementById('statVolBar').style.width = `${activeContainer.volume_utilization}%`;
            document.getElementById('statVolUsed').textContent = `${(activeContainer.total_volume / 1000000).toFixed(2)} m³`;
            
            document.getElementById('statWeightUtil').textContent = `${activeContainer.weight_utilization.toFixed(1)}%`;
            document.getElementById('statWeightBar').style.width = `${activeContainer.weight_utilization}%`;
            document.getElementById('statWeightUsed').textContent = `${activeContainer.total_weight.toFixed(1)} kg`;

            const emptySpaceM3 = ((cW * cH * cD) - activeContainer.total_volume) / 1000000;
            document.getElementById('statEmptySpace').textContent = `${emptySpaceM3.toFixed(2)} m³`;
            document.getElementById('statTotalItems').textContent = `${activeContainer.items.length} unit`;

            // Remove previous box meshes
            boxMeshes.forEach(mesh => shipGroup.remove(mesh));
            boxMeshes = [];

            // Add new box meshes to scene
            activeContainer.items.forEach(item => {
                const w = item.w;
                const h = item.h;
                const d = item.d;

                const boxGeom = new THREE.BoxGeometry(w, h, d);
                const boxMat = new THREE.MeshStandardMaterial({
                    color: new THREE.Color(item.warna),
                    roughness: 0.4,
                    metalness: 0.1,
                    flatShading: true,
                    transparent: true,
                    opacity: 0.95
                });
                const mesh = new THREE.Mesh(boxGeom, boxMat);
                mesh.position.set(item.x + w / 2, item.y + h / 2, item.z + d / 2);
                mesh.castShadow = true;
                mesh.receiveShadow = true;

                mesh.userData = {
                    nama_barang: item.nama_barang,
                    w: w,
                    h: h,
                    d: d,
                    weight: item.weight,
                    fragile: item.fragile
                };

                const outlineGeom = new THREE.EdgesGeometry(boxGeom);
                const outlineMat = new THREE.LineBasicMaterial({ color: 0x000000, linewidth: 1.5 });
                const outline = new THREE.LineSegments(outlineGeom, outlineMat);
                mesh.add(outline);

                // Add 3D Steel Cage & Plastic Wrapping Overlays if toggled
                if (cageActive) {
                    const cageGroup = new THREE.Group();
                    cageGroup.name = "cage_wrap";

                    // 1. Semi-transparent glowing Plastic Wrap (slightly larger than box)
                    const wrapGeom = new THREE.BoxGeometry(w * 1.04, h * 1.04, d * 1.04);
                    const wrapMat = new THREE.MeshStandardMaterial({
                        color: 0xbae6fd, // Beautiful glossy cyan plastic
                        transparent: true,
                        opacity: 0.32,
                        roughness: 0.1,
                        metalness: 0.9,
                        side: THREE.DoubleSide
                    });
                    const wrapMesh = new THREE.Mesh(wrapGeom, wrapMat);
                    cageGroup.add(wrapMesh);

                    // 2. Heavy-duty Steel Cage Bars (using cylinders on 12 edges)
                    const steelMat = new THREE.MeshStandardMaterial({
                        color: 0x64748b, // Dark structural steel
                        roughness: 0.3,
                        metalness: 0.95
                    });

                    const barRadius = Math.max(1.8, Math.min(w, h, d) * 0.04); // Dynamic thickness

                    // 4 Vertical corner pillars
                    const vertGeom = new THREE.CylinderGeometry(barRadius, barRadius, h, 8);
                    const vertOffsets = [
                        [-w / 2, -d / 2],
                        [w / 2, -d / 2],
                        [-w / 2, d / 2],
                        [w / 2, d / 2]
                    ];
                    vertOffsets.forEach(([ox, oz]) => {
                        const bar = new THREE.Mesh(vertGeom, steelMat);
                        bar.position.set(ox, 0, oz);
                        cageGroup.add(bar);
                    });

                    // 4 Horizontal bars along X axis
                    const horizXGeom = new THREE.CylinderGeometry(barRadius, barRadius, w, 8);
                    const yOffsets = [-h / 2, h / 2];
                    const zOffsets = [-d / 2, d / 2];
                    yOffsets.forEach(oy => {
                        zOffsets.forEach(oz => {
                            const bar = new THREE.Mesh(horizXGeom, steelMat);
                            bar.rotation.z = Math.PI / 2;
                            bar.position.set(0, oy, oz);
                            cageGroup.add(bar);
                        });
                    });

                    // 4 Horizontal bars along Z axis
                    const horizZGeom = new THREE.CylinderGeometry(barRadius, barRadius, d, 8);
                    const xOffsets = [-w / 2, w / 2];
                    xOffsets.forEach(ox => {
                        yOffsets.forEach(oy => {
                            const bar = new THREE.Mesh(horizZGeom, steelMat);
                            bar.rotation.x = Math.PI / 2;
                            bar.position.set(ox, oy, 0);
                            cageGroup.add(bar);
                        });
                    });

                    mesh.add(cageGroup);
                }

                shipGroup.add(mesh);
                boxMeshes.push(mesh);
            });
        }

        // Raycasting for Hover Tooltip
        const raycaster = new THREE.Raycaster();
        const mouse = new THREE.Vector2();

        window.addEventListener('mousemove', onMouseMove, false);

        function onMouseMove(event) {
            const rect = renderer.domElement.getBoundingClientRect();
            mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
            mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;

            raycaster.setFromCamera(mouse, camera);
            const intersects = raycaster.intersectObjects(boxMeshes);

            const tooltip = document.getElementById('boxTooltip');
            if (intersects.length > 0) {
                const mesh = intersects[0].object;
                
                document.getElementById('tipName').textContent = mesh.userData.nama_barang;
                document.getElementById('tipDims').innerHTML = `Dimensi: <span class="font-mono">${mesh.userData.w}x${mesh.userData.d}x${mesh.userData.h} cm</span>`;
                document.getElementById('tipWeight').innerHTML = `Berat: <span class="font-mono">${mesh.userData.weight} kg</span> ${mesh.userData.fragile ? '<strong class="text-rose-500 font-bold block mt-1">⚠️ FRAGILE</strong>' : ''}`;

                tooltip.style.left = `${event.clientX - rect.left + 20}px`;
                tooltip.style.top = `${event.clientY - rect.top + 20}px`;
                tooltip.classList.remove('hidden');
            } else {
                tooltip.classList.add('hidden');
            }
        }

        function playLoadingAnimation() {
            const targets = boxMeshes.map(mesh => ({
                mesh: mesh,
                targetY: mesh.position.y
            }));

            boxMeshes.forEach(mesh => {
                mesh.position.y += 400;
                mesh.material.opacity = 0.0;
            });

            let currentItemIndex = 0;

            function animateNextItem() {
                if (currentItemIndex >= targets.length) {
                    boxMeshes.forEach(mesh => mesh.material.opacity = 0.95);
                    return;
                }

                const target = targets[currentItemIndex];
                target.mesh.material.opacity = 0.95;

                function slideDown() {
                    if (target.mesh.position.y > target.targetY) {
                        target.mesh.position.y -= 15;
                        if (target.mesh.position.y < target.targetY) target.mesh.position.y = target.targetY;
                        requestAnimationFrame(slideDown);
                    } else {
                        currentItemIndex++;
                        setTimeout(animateNextItem, 150);
                    }
                }
                slideDown();
            }

            animateNextItem();
        }

        function resetCamera() {
            camera.position.set(cW * 1.5, cH * 2, cD * 2);
            controls.target.set(cW / 2, cH / 2, cD / 2);
            controls.update();
        }

        function onWindowResize() {
            const containerDiv = document.getElementById('3d_canvas');
            const width = containerDiv.clientWidth;
            const height = containerDiv.clientHeight;

            camera.aspect = width / height;
            camera.updateProjectionMatrix();

            renderer.setSize(width, height);
        }

        let waveTime = 0;
        function animate() {
            requestAnimationFrame(animate);
            
            // Rocking / Swaying Animation (Ship sways on waves)
            if (waveActive && shipGroup) {
                waveTime += 0.006;
                // Gentle bobbing up and down
                shipGroup.position.y = Math.sin(waveTime * 2) * 5; 
                // Gentle pitch (rocking forward/back)
                shipGroup.rotation.x = Math.sin(waveTime) * 0.012;
                // Gentle roll (rocking side to side)
                shipGroup.rotation.z = Math.cos(waveTime * 1.5) * 0.018;
            }

            controls.update();
            renderer.render(scene, camera);
        }
    </script>
</x-app-layout>
