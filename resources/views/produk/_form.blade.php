@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form method="post" enctype="multipart/form-data" action="{{ $produk->exists ? route('produk.update', $produk) : route('produk.store') }}">
  @csrf
  @if($produk->exists) @method('PUT') @endif
  <label class="form-label">Nama produk</label>
  <input name="nama_produk" class="form-control mb-3" value="{{ old('nama_produk', $produk->nama_produk) }}">
  <label class="form-label">Kategori</label>
  <select name="kategori" class="form-select mb-3"><option value="">Pilih kategori</option>
    @foreach(\App\Models\Produk::KATEGORI as $k)<option @selected(old('kategori', $produk->kategori) === $k)>{{ $k }}</option>@endforeach
  </select>
  <div class="row">
    <div class="col mb-3"><label class="form-label">Harga (Rp)</label><input type="number" min="0" name="harga" class="form-control" value="{{ old('harga', $produk->harga) }}"></div>
    <div class="col mb-3"><label class="form-label">Stok</label><input type="number" min="0" name="stok" class="form-control" value="{{ old('stok', $produk->stok) }}"></div>
  </div>
  <label class="form-label">Gambar (JPG/PNG, maks. 2 MB)</label>
  <input type="file" name="gambar" accept="image/jpeg,image/png" class="form-control mb-2">
  @if($produk->exists)<img src="{{ $produk->url_gambar }}" width="140" class="rounded mb-2" alt=""><div class="form-text mb-2">Kosongkan jika gambar tidak diganti.</div>@endif
  <button class="btn btn-utama">Simpan</button> <a class="btn btn-link" href="{{ route('produk.index') }}">Batal</a>
</form>
