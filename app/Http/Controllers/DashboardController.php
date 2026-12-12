<?php
namespace App\Http\Controllers;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'ringkasan' => [
                'Jumlah produk' => Produk::count(),
                'Total stok' => number_format((int) Produk::sum('stok'), 0, ',', '.'),
                'Nilai persediaan' => 'Rp ' . number_format((int) Produk::sum(DB::raw('harga * stok')), 0, ',', '.'),
            ],
            'menipis' => Produk::where('stok', '<=', 5)->orderBy('stok')->get(),
        ]);
    }
}
