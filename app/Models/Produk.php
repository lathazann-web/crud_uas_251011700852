<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    public const KATEGORI = ['Biji Kopi', 'Alat Seduh', 'Grinder', 'Cangkir', 'Filter', 'Sirup'];
    protected $primaryKey = 'id_produk';
    protected $fillable = ['gambar', 'nama_produk', 'kategori', 'harga', 'stok'];

    public function getKodeAttribute(): string { return 'PRD-' . str_pad($this->id_produk, 4, '0', STR_PAD_LEFT); }
    public function getRupiahAttribute(): string { return 'Rp ' . number_format($this->harga, 0, ',', '.'); }
    public function getUrlGambarAttribute(): string { return asset('uploads/produk/' . $this->gambar); }
}
