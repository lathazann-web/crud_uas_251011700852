@extends('layouts.admin')
@section('judul', $produk->nama_produk)
@section('isi')
<main class="container-fluid p-4" style="max-width:640px"><div class="card">
  <img src="{{ $produk->url_gambar }}" class="card-img-top foto" alt="{{ $produk->nama_produk }}">
  <div class="card-body"><h1 class="h4">{{ $produk->nama_produk }}</h1>
    <dl class="row"><dt class="col-4">ID Produk</dt><dd class="col-8">{{ $produk->kode }}</dd>
      <dt class="col-4">Kategori</dt><dd class="col-8">{{ $produk->kategori }}</dd>
      <dt class="col-4">Harga</dt><dd class="col-8">{{ $produk->rupiah }}</dd>
      <dt class="col-4">Stok</dt><dd class="col-8">{{ $produk->stok }}</dd></dl>
    <a class="btn btn-dark" href="{{ route('produk.index') }}">Kembali</a></div>
</div></main>
@endsection
