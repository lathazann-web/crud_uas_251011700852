@extends('layouts.admin')
@section('judul', 'Data Produk')
@section('isi')
<main class="container-fluid p-4">
  <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h1 class="h4">Data produk</h1>
    <div><a class="btn btn-dark" href="{{ route('produk.pdf') }}">Export PDF</a> <a class="btn btn-utama" href="{{ route('produk.create') }}">Tambah produk</a></div>
  </div>
  @if(session('sukses'))<div class="alert alert-success">{{ session('sukses') }}</div>@endif
  <div class="card"><div class="card-body table-responsive">
    <table id="tabel" class="table table-striped align-middle w-100">
      <thead><tr><th>ID Produk</th><th>Gambar</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
      <tbody>
      @foreach($produks as $p)
        <tr><td>{{ $p->kode }}</td><td><img src="{{ $p->url_gambar }}" width="64" class="rounded foto" alt=""></td>
          <td>{{ $p->nama_produk }}</td><td>{{ $p->kategori }}</td><td data-order="{{ $p->harga }}">{{ $p->rupiah }}</td><td>{{ $p->stok }}</td>
          <td class="text-nowrap">
            <a class="btn btn-sm btn-outline-dark" href="{{ route('produk.show', $p) }}">Detail</a>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('produk.edit', $p) }}">Ubah</a>
            <button class="btn btn-sm btn-danger hapus" data-url="{{ route('produk.destroy', $p) }}" data-nama="{{ $p->nama_produk }}">Hapus</button>
          </td></tr>
      @endforeach
      </tbody>
    </table>
  </div></div>
  <div class="modal fade" id="konfirmasi" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form method="post" class="modal-content">@csrf @method('DELETE')
    <div class="modal-header"><h2 class="modal-title h5">Hapus produk?</h2></div>
    <div class="modal-body"><b id="namaHapus"></b> akan dihapus permanen.</div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-danger">Ya, hapus</button></div>
  </form></div></div>
</main>
@endsection
@push('js')
<script>
$('#tabel').DataTable({order:[[0,'desc']], columnDefs:[{orderable:false,targets:[1,6]}],
  language:{search:'Cari:',lengthMenu:'Tampilkan _MENU_ data',info:'_START_ sampai _END_ dari _TOTAL_ data',infoEmpty:'Belum ada data',emptyTable:'Belum ada produk. Klik Tambah produk.',zeroRecords:'Data tidak ditemukan',infoFiltered:'(dari _MAX_ data)'}});
$(document).on('click','.hapus',function(){$('#konfirmasi form').attr('action',$(this).data('url'));$('#namaHapus').text($(this).data('nama'));bootstrap.Modal.getOrCreateInstance('#konfirmasi').show()});
</script>
@endpush
