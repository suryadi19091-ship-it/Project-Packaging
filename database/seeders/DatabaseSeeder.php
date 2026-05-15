<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KategoriBarang;
use App\Models\Barang;
use App\Models\Kontainer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Demo User
        User::updateOrCreate(
            ['email' => 'admin@packaging.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Seed Kategori Barang
        $kategoriElectronics = KategoriBarang::create([
            'nama_kategori' => 'Electronics',
            'deskripsi' => 'Barang-barang elektronik, gadget, dan komputer.'
        ]);

        $kategoriFurniture = KategoriBarang::create([
            'nama_kategori' => 'Furniture',
            'deskripsi' => 'Mebel, meja, kursi, lemari, dan perlengkapan rumah tangga.'
        ]);

        $kategoriAutomotive = KategoriBarang::create([
            'nama_kategori' => 'Automotive Parts',
            'deskripsi' => 'Suku cadang kendaraan berat, logam, dan mesin.'
        ]);

        $kategoriFragile = KategoriBarang::create([
            'nama_kategori' => 'Glass & Fragile',
            'deskripsi' => 'Barang pecah belah, kaca, vas, dan keramik.'
        ]);

        $kategoriGeneral = KategoriBarang::create([
            'nama_kategori' => 'General Goods',
            'deskripsi' => 'Barang umum, tekstil, pakaian, dan kardus biasa.'
        ]);

        // 3. Seed Kontainer (Realistic Inner Dimensions in cm and kg Capacity)
        Kontainer::create([
            'nama_kontainer' => 'Container 20ft Standard',
            'panjang' => 590.0,
            'lebar' => 235.0,
            'tinggi' => 239.0,
            'kapasitas_berat' => 21800.0,
            'jenis_kontainer' => '20ft Standard'
        ]);

        Kontainer::create([
            'nama_kontainer' => 'Container 40ft Standard',
            'panjang' => 1203.0,
            'lebar' => 235.0,
            'tinggi' => 239.0,
            'kapasitas_berat' => 26780.0,
            'jenis_kontainer' => '40ft Standard'
        ]);

        Kontainer::create([
            'nama_kontainer' => 'Container 40ft High Cube',
            'panjang' => 1203.0,
            'lebar' => 235.0,
            'tinggi' => 269.0,
            'kapasitas_berat' => 26510.0,
            'jenis_kontainer' => '40ft High Cube'
        ]);

        // 4. Seed Barang (Boxes and packages)
        // Electronics (Fragile / Semi-fragile, medium weight, blue/purple objects)
        Barang::create([
            'nama_barang' => 'TV LED 55 inch Box',
            'panjang' => 140.0,
            'lebar' => 20.0,
            'tinggi' => 85.0,
            'berat' => 18.5,
            'warna' => '#8B5CF6', // Purple
            'jenis_barang' => 'Box',
            'kategori_barang_id' => $kategoriElectronics->id,
            'status_fragile' => true,
            'maksimal_tumpukan' => 3
        ]);

        Barang::create([
            'nama_barang' => 'Kulkas Dua Pintu Box',
            'panjang' => 70.0,
            'lebar' => 70.0,
            'tinggi' => 180.0,
            'berat' => 65.0,
            'warna' => '#3B82F6', // Blue
            'jenis_barang' => 'Box',
            'kategori_barang_id' => $kategoriElectronics->id,
            'status_fragile' => false,
            'maksimal_tumpukan' => 2
        ]);

        // Furniture (Heavy, large boxes, brown/amber objects)
        Barang::create([
            'nama_barang' => 'Meja Makan Kayu Jati',
            'panjang' => 160.0,
            'lebar' => 90.0,
            'tinggi' => 75.0,
            'berat' => 45.0,
            'warna' => '#D97706', // Brown
            'jenis_barang' => 'Pallet',
            'kategori_barang_id' => $kategoriFurniture->id,
            'status_fragile' => false,
            'maksimal_tumpukan' => 2
        ]);

        Barang::create([
            'nama_barang' => 'Kursi Kantor Ergonomis',
            'panjang' => 65.0,
            'lebar' => 65.0,
            'tinggi' => 100.0,
            'berat' => 15.0,
            'warna' => '#B45309', // Dark Brown
            'jenis_barang' => 'Box',
            'kategori_barang_id' => $kategoriFurniture->id,
            'status_fragile' => false,
            'maksimal_tumpukan' => 4
        ]);

        // Automotive (Very heavy, metal boxes, slate/gray objects)
        Barang::create([
            'nama_barang' => 'Blok Mesin Diesel V6',
            'panjang' => 100.0,
            'lebar' => 80.0,
            'tinggi' => 90.0,
            'berat' => 280.0,
            'warna' => '#64748B', // Slate
            'jenis_barang' => 'Pallet',
            'kategori_barang_id' => $kategoriAutomotive->id,
            'status_fragile' => false,
            'maksimal_tumpukan' => 1
        ]);

        // Glass & Fragile (Highly fragile, red/rose objects)
        Barang::create([
            'nama_barang' => 'Vas Keramik Dinasti Ming',
            'panjang' => 40.0,
            'lebar' => 40.0,
            'tinggi' => 60.0,
            'berat' => 8.0,
            'warna' => '#EF4444', // Red
            'jenis_barang' => 'Cylinder',
            'kategori_barang_id' => $kategoriFragile->id,
            'status_fragile' => true,
            'maksimal_tumpukan' => 1
        ]);

        Barang::create([
            'nama_barang' => 'Lampu Hias Gantung Kristal',
            'panjang' => 80.0,
            'lebar' => 80.0,
            'tinggi' => 70.0,
            'berat' => 12.0,
            'warna' => '#F43F5E', // Rose
            'jenis_barang' => 'Box',
            'kategori_barang_id' => $kategoriFragile->id,
            'status_fragile' => true,
            'maksimal_tumpukan' => 2
        ]);

        // General Goods (Light/medium, emerald/green objects)
        Barang::create([
            'nama_barang' => 'Karton Tekstil Pakaian Jadi',
            'panjang' => 60.0,
            'lebar' => 40.0,
            'tinggi' => 40.0,
            'berat' => 12.5,
            'warna' => '#10B981', // Emerald
            'jenis_barang' => 'Box',
            'kategori_barang_id' => $kategoriGeneral->id,
            'status_fragile' => false,
            'maksimal_tumpukan' => 6
        ]);

        Barang::create([
            'nama_barang' => 'Box Sepatu Premium (Bundle 50)',
            'panjang' => 50.0,
            'lebar' => 35.0,
            'tinggi' => 30.0,
            'berat' => 5.0,
            'warna' => '#059669', // Dark Green
            'jenis_barang' => 'Box',
            'kategori_barang_id' => $kategoriGeneral->id,
            'status_fragile' => false,
            'maksimal_tumpukan' => 8
        ]);
    }
}
