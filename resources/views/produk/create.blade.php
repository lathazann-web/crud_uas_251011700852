@extends('layouts.admin')
@section('judul', 'Tambah produk')
@section('isi')
<main class="container-fluid p-4" style="max-width:640px"><div class="card"><div class="card-body">
  <h1 class="h4 mb-3">Tambah produk</h1>
  @include('produk._form')
</div></div></main>
@endsection
