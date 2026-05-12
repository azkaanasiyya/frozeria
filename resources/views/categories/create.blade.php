@extends('layouts.app')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-secondary">← Kembali</a>
    <span class="page-title">Tambah Kategori</span>
</div>

<div class="card p-4" style="max-width: 600px;">
    <form method="POST" action="{{ route('categories.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Nama kategori <span class="text-danger">*</span>
            </label>
            <input type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}"
                   placeholder="Ayam">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi (opsional)</label>
            <textarea name="description" class="form-control" rows="3"
                      placeholder="Produk berbahan dasar ayam beku...">{{ old('description') }}</textarea>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
            <button type="submit" class="btn btn-pink px-4">Simpan Kategori</button>
        </div>

    </form>
</div>

@endsection