<?php
namespace App\Http\Controllers;
use App\Models\Produk;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->string('cari')->trim()->value();
        $kategori = $request->string('kategori')->value();
        $produks = Produk::when($cari, fn ($q) => $q->where('nama_produk', 'like', "%{$cari}%"))
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori))
            ->latest('id_produk')->paginate(8)->withQueryString();

        return view('publik.index', compact('produks', 'cari', 'kategori'));
    }
}
