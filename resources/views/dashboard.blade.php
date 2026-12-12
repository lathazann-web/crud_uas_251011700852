@extends('layouts.admin')
@section('judul', 'Dashboard')
@section('isi')
<main class="container-fluid p-4">
  <h1 class="h4 mb-3">Dashboard</h1>
  <div class="row g-3 mb-4">
    @foreach($ringkasan as $label => $nilai)
      <div class="col-md-4"><div class="card angka shadow-sm"><div class="card-body"><div class="text-secondary">{{ $label }}</div><div class="fs-3 fw-bold">{{ $nilai }}</div></div></div></div>
    @endforeach
  </div>
  <div class="card"><div class="card-body table-responsive">
    <h2 class="h6">Stok menipis (5 atau kurang)</h2>
    <table class="table mb-0"><thead><tr><th>Produk</th><th>Kategori</th><th>Stok</th><th></th></tr></thead><tbody>
    @forelse($menipis as $p)
      <tr><td>{{ $p->nama_produk }}</td><td>{{ $p->kategori }}</td><td class="text-danger fw-bold">{{ $p->stok }}</td><td><a href="{{ route('produk.edit', $p) }}">Ubah stok</a></td></tr>
    @empty
      <tr><td colspan="4">Semua stok aman.</td></tr>
    @endforelse
    </tbody></table>
  </div></div>
</main>
@endsection
