@extends('layouts.app')
@section('judul', 'Katalog Seduh Rasa')
@section('isi')
<header class="bg-hijau py-5"><div class="container">
  <h1 class="display-6 fw-bold">Perlengkapan seduh kopi di rumah</h1>
  <form class="input-group" style="max-width:520px">
    <input class="form-control" name="cari" value="{{ $cari }}" placeholder="Cari nama produk">
    @if($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
    <button class="btn btn-utama">Cari</button>
  </form>
</div></header>
<main class="container py-4">
  <div class="d-flex flex-wrap gap-2 mb-4">
    <a class="btn btn-sm rounded-pill {{ $kategori ? 'btn-outline-dark' : 'btn-dark' }}" href="{{ route('home') }}">Semua</a>
    @foreach(\App\Models\Produk::KATEGORI as $k)
      <a class="btn btn-sm rounded-pill {{ $kategori === $k ? 'btn-dark' : 'btn-outline-dark' }}" href="{{ route('home', ['kategori' => $k]) }}">{{ $k }}</a>
    @endforeach
  </div>
  <div class="row g-3">
  @forelse($produks as $p)
    <div class="col-sm-6 col-lg-3"><div class="card h-100 border-0 shadow-sm">
      <img src="{{ $p->url_gambar }}" class="card-img-top foto" alt="{{ $p->nama_produk }}">
      <div class="card-body">
        <div class="small text-secondary">{{ $p->kategori }}</div>
        <h2 class="h6">{{ $p->nama_produk }}</h2>
        <div class="d-flex justify-content-between"><b>{{ $p->rupiah }}</b><span class="small {{ $p->stok > 5 ? 'text-secondary' : 'text-danger' }}">{{ $p->stok ? 'Stok '.$p->stok : 'Habis' }}</span></div>
      </div>
    </div></div>
  @empty
    <p>Produk tidak ditemukan. Coba kata kunci atau kategori lain.</p>
  @endforelse
  </div>
  <div class="mt-4">{{ $produks->links('pagination::bootstrap-5') }}</div>
</main>
@endsection
