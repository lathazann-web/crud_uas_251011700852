<?php
return [
    'required' => ':attribute wajib diisi.',
    'integer' => ':attribute harus berupa angka bulat.',
    'image' => ':attribute harus berupa gambar.',
    'uploaded' => ':attribute gagal diunggah (cek ukuran file).',
    'mimes' => ':attribute harus berformat: :values.',
    'in' => ':attribute tidak valid.',
    'min' => ['numeric' => ':attribute minimal :min.'],
    'max' => ['numeric' => ':attribute maksimal :max.', 'string' => ':attribute maksimal :max karakter.', 'file' => ':attribute maksimal :max KB.'],
    'attributes' => ['nama_produk' => 'Nama produk', 'kategori' => 'Kategori', 'harga' => 'Harga', 'stok' => 'Stok', 'gambar' => 'Gambar', 'username' => 'Username', 'password' => 'Password'],
];
