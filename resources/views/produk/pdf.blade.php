<!doctype html><html><head><meta charset="utf-8">
<style>body{font:12px DejaVu Sans,sans-serif}h2{text-align:center;margin:0}p{text-align:center}table{width:100%;border-collapse:collapse}th,td{border:1px solid #000;padding:5px}th{background:#14463a;color:#fff}</style></head><body>
<h2>Laporan Data Produk Seduh Rasa</h2><p>NIM 251011700852. Dicetak {{ now()->format('d-m-Y H:i') }}</p>
<table><tr><th>ID Produk</th><th>Gambar</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th></tr>
@foreach($produks as $p)
@php($path = public_path('uploads/produk/'.$p->gambar))
<tr><td>{{ $p->kode }}</td>
<td>@if(is_file($path) && (extension_loaded('gd') || str_ends_with($path, '.jpg')))<img width="60" src="data:{{ mime_content_type($path) }};base64,{{ base64_encode(file_get_contents($path)) }}">@endif</td>
<td>{{ $p->nama_produk }}</td><td>{{ $p->kategori }}</td><td>{{ $p->rupiah }}</td><td>{{ $p->stok }}</td></tr>
@endforeach
</table><p>Total produk: {{ $produks->count() }}</p></body></html>
