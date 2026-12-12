<?php
namespace App\Http\Controllers;
use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    public function index()
    {
        return view('produk.index', ['produks' => Produk::latest('id_produk')->get()]);
    }

    public function create() { return view('produk.create', ['produk' => new Produk]); }

    public function store(Request $request)
    {
        $data = $this->validasi($request, true);
        $data['gambar'] = $this->upload($request);
        Produk::create($data);
        return redirect()->route('produk.index')->with('sukses', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk) { return view('produk.show', compact('produk')); }

    public function edit(Produk $produk) { return view('produk.edit', compact('produk')); }

    public function update(Request $request, Produk $produk)
    {
        $data = $this->validasi($request, false);
        if ($request->hasFile('gambar')) {
            $lama = $produk->gambar;
            $data['gambar'] = $this->upload($request);
            File::delete(public_path('uploads/produk/' . $lama));
        }
        $produk->update($data);
        return redirect()->route('produk.index')->with('sukses', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        File::delete(public_path('uploads/produk/' . $produk->gambar));
        $produk->delete();
        return redirect()->route('produk.index')->with('sukses', 'Produk berhasil dihapus.');
    }

    public function pdf()
    {
        $produks = Produk::orderBy('id_produk')->get();
        return Pdf::loadView('produk.pdf', compact('produks'))->setPaper('a4')->download('laporan-produk.pdf');
    }

    private function validasi(Request $request, bool $baru): array
    {
        return $request->validate([
            'gambar' => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nama_produk' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(Produk::KATEGORI)],
            'harga' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'stok' => ['required', 'integer', 'min:0', 'max:1000000'],
        ]);
    }

    private function upload(Request $request): string
    {
        $file = $request->file('gambar');
        $nama = Str::uuid() . '.' . $file->extension();
        $file->move(public_path('uploads/produk'), $nama);
        return $nama;
    }
}
