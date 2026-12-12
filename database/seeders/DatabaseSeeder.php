<?php
namespace Database\Seeders;
use App\Models\{Produk, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['username' => 'admin'], ['password' => 'admin123']);

        $data = [
            ['Arabika Gayo 250 gr', 'Biji Kopi', 85000, 40], ['Dripper V60 Keramik', 'Alat Seduh', 120000, 18],
            ['Grinder Manual Baja', 'Grinder', 325000, 4], ['Cangkir Latte 300 ml', 'Cangkir', 45000, 52],
            ['Ketel Leher Angsa 1 L', 'Alat Seduh', 210000, 9], ['Kertas Filter V60 isi 100', 'Filter', 38000, 120],
            ['Sirup Gula Aren 500 ml', 'Sirup', 42000, 33], ['French Press 600 ml', 'Alat Seduh', 155000, 3],
        ];
        foreach ($data as $i => [$nama, $kategori, $harga, $stok]) {
            Produk::updateOrCreate(['nama_produk' => $nama], compact('kategori', 'harga', 'stok') + ['gambar' => 'contoh' . ($i + 1) . '.jpg']);
        }
    }
}
