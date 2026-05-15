# Aplikasi Simulasi Packaging & Penyusunan Kontainer 3D (Laravel 13 & Three.js)

Aplikasi berbasis **Laravel 13** dan **Three.js** untuk melakukan simulasi packaging, penempatan, dan penyusunan barang cargo di dalam kontainer kapal laut secara presisi dengan visualisasi 3D interaktif. Aplikasi ini dirancang untuk memaksimalkan efisiensi pemanfaatan ruang (volume) kontainer, meminimalkan biaya pengiriman, menjaga keamanan barang (terutama kategori *fragile*), serta mencegah kelebihan kapasitas berat (*overload*).

---

## 🌟 Fitur Utama

### 1. 📦 Kelola Data Master (CRUD)
*   **Master Barang:** Mengelola daftar barang yang akan dikirim (Nama, Panjang, Lebar, Tinggi, Berat, Warna representasi 3D, Jenis Object seperti Box/Cylinder/Pallet, Kategori Barang, Status Fragile, dan Batas Maksimal Tumpukan).
*   **Master Kontainer:** Mengelola spesifikasi kontainer (Nama, Panjang, Lebar, Tinggi, Batas Maksimal Berat, dan Jenis Kontainer seperti 20ft Standard, 40ft Standard, 40ft High Cube).

### 2. 🤖 Algoritma First Fit Decreasing (FFD) 3D Bin Packing
*   **Optimalisasi Ruang Kosong:** Mengurutkan barang berdasarkan volume terbesar (FFD) untuk menghemat ruang kontainer.
*   **Prioritas Fragile:** Memastikan barang *fragile* (mudah pecah) tidak ditumpuk oleh barang berat lainnya dan ditempatkan di lapisan teratas.
*   **Deteksi Batas Tumpukan:** Menghitung jumlah tumpukan maksimum agar tidak merusak barang di bawahnya.
*   **Orientasi Otomatis (Rotasi):** Memilih orientasi dimensi terbaik (3D Rotation) agar barang muat secara optimal.

### 3. 🌐 Visualisasi Kontainer & Barang 3D Interaktif (Three.js)
*   **Orbit Controls:** Kamera dapat di-*zoom*, di-*rotate*, dan di-*pan* secara bebas menggunakan mouse.
*   **Drag & Drop 3D:** Pengguna dapat menggeser posisi barang secara langsung di dalam kontainer dalam lingkungan 3D.
*   **Real-time Collision Detection:** Sistem mendeteksi benturan (*overlap*) antar barang atau penempatan di luar batas kontainer, dengan indikator warna **MERAH** menyala dan alarm peringatan.
*   **Rotasi Objek Terpilih:** Menekan tombol **'R'** di keyboard akan memutar barang 90 derajat searah jarum jam secara dinamis.
*   **Animasi Loading Sekuensial:** Tombol putar animasi untuk melihat proses pemuatan barang ke kontainer satu per satu sesuai dengan urutan loading logistik.

### 4. 📊 Dashboard Analitik & Riwayat
*   **Statistik Penggunaan:** Total barang di database, jenis kontainer, jumlah simulasi tersimpan, dan total berat cargo yang telah disimulasikan.
*   **Tren Grafik Kapasitas:** Grafik interaktif pemanfaatan kapasitas muat (berat dan volume) menggunakan Chart.js.
*   **Simulasi Multi-Kontainer:** Jika barang melebihi kapasitas 1 kontainer, sistem secara otomatis membuka kontainer tambahan (Kontainer #2, #3, dst.) untuk memuat sisa barang.

### 5. 📑 Export PDF & Simpan Layout
*   Menyimpan konfigurasi tata letak simulasi koordinat `(x, y, z)` ke database.
*   Mengekspor laporan simulasi logistik lengkap dengan daftar barang, koordinat posisi, urutan loading, dan grafik utilitas ruang ke file PDF yang rapi dan siap cetak.

### 6. 📥 Import Barang via CSV
*   Memasukkan data barang dalam jumlah besar secara instan menggunakan import CSV terstandarisasi.

---

## 📂 Struktur Folder Project Utama

```bash
Project-Packaging/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── DashboardController.php      # Mengelola analitik dashboard utama
│   │       ├── BarangController.php         # CRUD barang & Import CSV
│   │       ├── KontainerController.php      # CRUD kontainer spesifikasi
│   │       └── SimulasiController.php       # Proses simulasi 3D, simpan layout, export PDF
│   ├── Models/
│   │   ├── KategoriBarang.php           # Model Kategori Barang (HasMany)
│   │   ├── Barang.php                   # Model Barang dengan kalkulasi volume
│   │   ├── Kontainer.php                # Model spesifikasi Kontainer kapal laut
│   │   ├── Simulasi.php                 # Model master log simulasi
│   │   └── DetailSimulasi.php           # Model koordinat 3D penempatan barang
│   ├── Repositories/
│   │   ├── BarangRepository.php         # Pola repositori data barang
│   │   ├── KontainerRepository.php      # Pola repositori data kontainer
│   │   └── SimulasiRepository.php       # Pola repositori master & detail simulasi
│   └── Services/
│       └── PackingService.php           # IMPLEMENTASI ALGORITMA 3D BIN PACKING FFD
├── database/
│   ├── migrations/                      # Skema migrasi database lengkap
│   └── seeders/
│       └── DatabaseSeeder.php           # Seeder data kontainer, kategori, barang, & admin
├── resources/
│   └── views/
│       ├── barang/
│       │   └── index.blade.php          # CRUD barang & Modal Import CSV
│       ├── kontainer/
│       │   └── index.blade.php          # CRUD kontainer & spesifikasi
│       ├── simulasi/
│       │   ├── index.blade.php          # Daftar riwayat simulasi
│       │   ├── create.blade.php         # Form input jumlah barang simulasi
│       │   ├── run.blade.php            # Visualisasi 3D simulasi interaktif (Three.js)
│       │   ├── show.blade.php           # Detail riwayat visualisasi 3D
│       │   └── pdf.blade.php            # Layout cetak laporan PDF ramah printer
│       ├── dashboard.blade.php          # Tampilan analitik & grafik Chart.js
│       └── layouts/
│           └── navigation.blade.php     # Link navigasi aplikasi lengkap
└── routes/
    └── web.php                          # Rute terproteksi auth untuk modul
```

---

## 💻 Langkah Instalasi Lengkap

Ikuti langkah berikut untuk memasang aplikasi di lingkungan lokal Anda (menggunakan Laragon/XAMPP):

### Langkah 1: Clone & Siapkan Workspace
Pastikan Anda berada di direktori project `C:\laragon\www\Project-Packaging`.

### Langkah 2: Konfigurasi Environment (`.env`)
Database MySQL telah dikonfigurasi secara otomatis pada file `.env` sebagai berikut:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_packaging
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 3: Jalankan Migrasi & Seeder Database
Jalankan perintah berikut untuk membuat seluruh tabel dan mengisi data seeder realistis (Kontainer 20ft/40ft, barang elektronik, mebel, mesin otomotif, kaca fragile, dan akun administrator):
```bash
php artisan migrate:fresh --seed
```

### Langkah 4: Jalankan Development Server
1. Jalankan server Laravel:
   ```bash
   php artisan serve
   ```
2. Jalankan aset kompilasi CSS & JS (Vite):
   ```bash
   npm run dev
   ```

### Langkah 5: Login ke Aplikasi
Gunakan kredensial administrator default berikut untuk masuk ke dashboard:
*   **URL:** `http://127.0.0.1:8000/login` (atau port sesuai artisan serve Anda)
*   **Email:** `admin@packaging.com`
*   **Password:** `password`

---

## 📥 Contoh Format CSV untuk Import Barang

Gunakan teks berikut, simpan sebagai file `.csv` (misal: `template_barang.csv`), lalu upload pada menu **Master Barang > Import CSV**:

```csv
nama_barang,panjang,lebar,tinggi,berat,warna,jenis_barang,kategori_id,fragile,max_stack
TV LED 55,140,20,85,18.5,#8B5CF6,Box,1,true,3
Kulkas Dua Pintu,70,70,180,65.0,#3B82F6,Box,1,false,2
Meja Kayu Jati,160,90,75,45.0,#D97706,Pallet,2,false,2
Vas Keramik,40,40,60,8.0,#EF4444,Cylinder,4,true,1
Karton Pakaian Jadi,60,40,40,12.5,#10B981,Box,5,false,6
```

---

## 🏛️ Penjelasan Singkat Algoritma Packing 3D FFD

1.  **Pengelompokan & Pengurutan (First Fit Decreasing):**
    *   Barang dipisahkan menjadi dua kelompok: **Non-Fragile** (kokoh) dan **Fragile** (rentan pecah).
    *   Masing-masing kelompok diurutkan berdasarkan **Volume** (Panjang × Lebar × Tinggi) secara **menurun** (descending). Barang besar diletakkan terlebih dahulu sebagai fondasi.
2.  **Pencarian Koordinat Penempatan (Bottom-Left-Fill):**
    *   Sistem mencari koordinat `(x, y, z)` paling bawah (*low Y*), paling belakang (*low Z*), dan paling kiri (*low X*).
    *   Sistem mencoba berbagai orientasi rotasi (misal: memutar lebar menjadi panjang) untuk mencari kecocokan terbaik tanpa keluar dari dimensi batas kontainer.
3.  **Validasi Overlap & Stabilitas:**
    *   **Anti-Overlap:** Memastikan volume koordinat barang baru tidak memotong/menabrak barang yang sudah ada.
    *   **Stabilitas Penyangga:** Barang di atas lantai (`y > 0`) wajib disangga oleh barang di bawahnya (minimal 50% luas tapak).
    *   **Anti-Stack pada Fragile:** Sistem melarang barang diletakkan di atas barang yang bertanda *Fragile*.
    *   **Batas Tumpukan:** Memastikan jumlah lapisan tumpukan di bawah barang tidak melebihi `maksimal_tumpukan` yang ditentukan.
4.  **Multi-Kontainer Otomatis:**
    *   Jika sisa barang tidak muat akibat volume penuh atau berat melebihi batas, sistem secara otomatis melanjutkannya ke kontainer baru (`Container #2`, dst.).

---

**Sistem Visualisasi Packaging 3D Cargo** dirancang dengan penuh dedikasi untuk mendukung kelancaran operasional rantai pasok pengiriman laut Anda! 🚢📦✨
