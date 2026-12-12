<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul', 'Seduh Rasa')</title>
<link href="{{ asset('assets/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/app.css') }}" rel="stylesheet">
</head>
<body >
<div class="d-md-flex">
  <aside class="sisi bg-hijau p-3 flex-shrink-0">
    <div class="fs-4 fw-bold mb-4">Seduh Rasa</div>
    <a href="{{ route('dashboard') }}" @class(['aktif' => request()->routeIs('dashboard')])>Dashboard</a>
    <a href="{{ route('produk.index') }}" @class(['aktif' => request()->routeIs('produk.index','produk.show','produk.edit')])>Data produk</a>
    <a href="{{ route('produk.create') }}" @class(['aktif' => request()->routeIs('produk.create')])>Tambah produk</a>
    <a href="{{ route('home') }}">Lihat katalog</a>
    <form method="post" action="{{ route('logout') }}" class="mt-4">@csrf<button class="btn btn-utama w-100">Keluar</button></form>
  </aside>
  <div class="flex-grow-1" style="min-width:0">
    <div class="bg-white border-bottom px-4 py-2 text-end">Halo, <b>{{ auth()->user()->username }}</b></div>
    @yield('isi')
    <footer class="text-secondary small px-4 py-3">Ulangan Akhir Semester</footer>
  </div>
</div>
<script src="{{ asset('assets/jquery.min.js') }}"></script>
<script src="{{ asset('assets/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/dataTables.min.js') }}"></script>
<script src="{{ asset('assets/dataTables.bootstrap5.min.js') }}"></script>
@stack('js')
</body>
</html>
