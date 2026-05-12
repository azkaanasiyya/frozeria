@extends('layouts.app')

@section('content')

<div class="mb-4">
    <span class="page-title">Panduan Penggunaan Sistem</span>
</div>

{{-- CARA MENAMBAH BARANG BARU --}}
<div class="card mb-3">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3" style="color: var(--pink-soft);">
            Cara menambah barang baru
        </h6>
        <ol class="mb-0" style="font-size: 0.9rem; line-height: 2;">
            <li>Buka halaman <strong>Dashboard</strong>, klik tombol <strong>+ Tambah Barang</strong> di kanan atas.</li>
            <li>Unggah foto barang (opsional), lalu isi formulir: nama, kategori, satuan, jumlah stok, harga, dan lainnya.</li>
            <li>Klik <strong>Simpan Barang</strong>. Barang akan muncul di daftar dashboard.</li>
        </ol>
    </div>
</div>

{{-- CARA UPDATE STOK BARANG --}}
<div class="card mb-3">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3" style="color: var(--pink-soft);">
            Cara update stok barang masuk
        </h6>
        <ol class="mb-0" style="font-size: 0.9rem; line-height: 2;">
            <li>Temukan barang di dashboard menggunakan kolom pencarian atau filter kategori.</li>
            <li>Klik tombol <strong>Edit</strong> pada baris barang tersebut.</li>
            <li>Ubah nilai <strong>Jumlah stok</strong> sesuai kondisi saat ini, lalu klik <strong>Simpan Barang</strong>.</li>
        </ol>
    </div>
</div>

{{-- CARA MENGELOLA KATEGORI --}}
<div class="card mb-3">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3" style="color: var(--pink-soft);">
            Cara mengelola kategori
        </h6>
        <ol class="mb-0" style="font-size: 0.9rem; line-height: 2;">
            <li>Buka halaman <strong>Kategori</strong> dari navigasi atas.</li>
            <li>Tambah, edit, atau hapus kategori sesuai kebutuhan toko.</li>
            <li>Menghapus kategori tidak akan menghapus barang — barang akan menjadi tidak berkategori.</li>
        </ol>
    </div>
</div>

{{-- CATATAN --}}
<div class="card mb-4">
    <div class="card-body p-4">
        <p class="mb-0" style="font-size: 0.9rem;">
            <span class="me-2">ℹ️</span>
            Satuan barang diisi bebas sesuai kebutuhan — misalnya:
            <strong>pcs</strong>, <strong>pack</strong>, <strong>box</strong>,
            <strong>kg</strong>, <strong>liter</strong>, dan lain-lain.
        </p>
    </div>
</div>

{{-- INFO IDENTITAS --}}
<div class="card" style="border-color: var(--pink-border);">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3" style="color: var(--pink-soft);">Informasi Pengembang</h6>
        <table style="font-size: 0.9rem; line-height: 2.2;">
            <tr>
                <td class="text-muted" style="width: 140px;">Nama</td>
                <td class="fw-semibold">: Azka Anasiyya Haris</td>
            </tr>
            <tr>
                <td class="text-muted">NIM</td>
                <td class="fw-semibold">: 2241720157</td>
            </tr>
            <tr>
                <td class="text-muted">Kelas</td>
                <td class="fw-semibold">: TI-4G</td>
            </tr>
            <tr>
                <td class="text-muted">Alamat</td>
                <td class="fw-semibold">: Jl. Masjid Jami Gg.1 Cukir Diwek Jombang</td>
            </tr>
            <tr>
                <td class="text-muted">No. Telepon</td>
                <td class="fw-semibold">: 089688323400</td>
            </tr>
            <tr>
                <td class="text-muted">Email</td>
                <td class="fw-semibold">: azkaanasiyya@gmail.com</td>
            </tr>
        </table>
    </div>
</div>

@endsection