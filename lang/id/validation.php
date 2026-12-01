<?php

// Pesan validasi Bahasa Indonesia (hanya aturan yang dipakai di aplikasi ini).
// Aturan lain otomatis memakai pesan bawaan (Bahasa Inggris).
return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'file' => ':attribute maksimal :max KB.',
    ],
    'unique' => ':attribute sudah dipakai, gunakan yang lain.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berformat: :values.',

    // Nama kolom yang ditampilkan di pesan error
    'attributes' => [
        'name' => 'Nama kategori',
        'description' => 'Deskripsi',
        'title' => 'Judul berita',
        'category_id' => 'Kategori',
        'excerpt' => 'Ringkasan',
        'body' => 'Isi berita',
        'image' => 'Gambar',
    ],
];
