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
<nav class="navbar navbar-dark bg-hijau">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('home') }}">Seduh Rasa</a>
    <div class="d-flex gap-2">
    @auth
      <a class="btn btn-sm btn-outline-light" href="{{ route('dashboard') }}">Dashboard</a>
      <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-utama">Keluar</button></form>@else
  <a class="btn btn-sm btn-utama" href="{{ route('login') }}">Masuk</a>
    @endauth
    </div>
  </div>
</nav>
@yield('isi')
<footer class="text-center text-secondary small py-4">Seduh Rasa. Ulangan Akhir Semester</footer>
<script src="{{ asset('assets/jquery.min.js') }}"></script>
<script src="{{ asset('assets/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/dataTables.min.js') }}"></script>
<script src="{{ asset('assets/dataTables.bootstrap5.min.js') }}"></script>
@stack('js')
</body>
</html>
