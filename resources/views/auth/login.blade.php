@extends('layouts.app')
@section('judul', 'Masuk')
@section('isi')
<main class="container py-5" style="max-width:420px">
  <div class="card shadow-sm"><div class="card-body p-4">
    <h1 class="h4 mb-3">Masuk ke Seduh Rasa</h1>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('login') }}">@csrf
      <label class="form-label" for="u">Username</label>
      <input id="u" name="username" class="form-control mb-3" value="{{ old('username') }}" autofocus>
      <label class="form-label" for="p">Password</label>
      <input id="p" type="password" name="password" class="form-control mb-3">
      <button class="btn btn-utama w-100">Masuk</button>
    </form>
  </div></div>
</main>
@endsection
