@extends('layouts.app')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">← Kembali</a>
    <span class="page-title">Edit Barang</span>
</div>

<div class="card p-4">
    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- FOTO BARANG --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">Foto Barang</label>
            <div class="text-center p-4 rounded"
                 style="border: 2px dashed #f8bbd0; background-color: #fdf6f8; cursor: pointer;"
                 onclick="document.getElementById('imageInput').click()">
                @if($product->image)
                    <img id="imagePreview" src="{{ url('storage/' . $product->image) }}"
                         alt="Preview" class="img-fluid rounded"
                         style="max-height: 200px; object-fit: cover;">
                    <div id="previewContainer" class="d-none">
                @else
                    <img id="imagePreview" src="" alt="Preview"
                         class="img-fluid rounded d-none"
                         style="max-height: 200px; object-fit: cover;">
                    <div id="previewContainer">
                @endif
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"
                             fill="none" viewBox="0 0 24 24" stroke="#f48fb1" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159
                                     5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909
                                     2.909M3.75 21h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0
                                     00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v13.5a1.5 1.5 0
                                     001.5 1.5zm10.5-11.25h.008v.008h-.008V9.75zm.375 0a.375.375
                                     0 11-.75 0 .375.375 0 01.75 0z"/>
                        </svg>
                        <p class="text-muted mt-2 mb-1" style="font-size: 0.85rem;">
                            Klik untuk mengganti foto
                        </p>
                    </div>
            </div>
            <div class="text-center mt-2">
                <button type="button" class="btn btn-sm btn-outline-pink"
                        onclick="document.getElementById('imageInput').click()">
                    Ganti Foto
                </button>
            </div>
            <input type="file" id="imageInput" name="image"
                   accept="image/*" class="d-none"
                   onchange="previewImage(event)">
            @error('image')
                <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
            @enderror
        </div>

        <hr style="border-color: #fce4ec;">

        {{-- NAMA BARANG --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama barang <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $product->name) }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- KATEGORI & SATUAN --}}
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                <input type="text" name="unit" class="form-control @error('unit') is-invalid @enderror"
                       value="{{ old('unit', $product->unit) }}">
                @error('unit')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- JUMLAH STOK & STOK MINIMUM --}}
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Jumlah stok <span class="text-danger">*</span></label>
                <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                       value="{{ old('stock', $product->stock) }}" min="0">
                @error('stock')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Stok minimum</label>
                <input type="number" name="min_stock" class="form-control"
                       value="{{ old('min_stock', $product->min_stock) }}" min="0">
            </div>
        </div>

        {{-- HARGA JUAL & HARGA BELI --}}
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Harga jual (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                       value="{{ old('price', $product->price) }}" min="0">
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Harga beli (Rp)</label>
                <input type="number" name="buy_price" class="form-control"
                       value="{{ old('buy_price', $product->buy_price) }}" min="0">
            </div>
        </div>

        {{-- BERAT & LOKASI SIMPAN --}}
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Berat / ukuran</label>
                <input type="text" name="weight" class="form-control"
                       value="{{ old('weight', $product->weight) }}" placeholder="500 gram">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Lokasi simpan</label>
                <input type="text" name="location" class="form-control"
                       value="{{ old('location', $product->location) }}" placeholder="Rak A-3">
            </div>
        </div>

        {{-- EXPIRED DATE --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Expired date</label>
            <input type="date" name="expired_date" class="form-control"
                   value="{{ old('expired_date', $product->expired_date) }}">
        </div>

        {{-- DESKRIPSI --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- TOMBOL --}}
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4">Batal</a>
            <button type="submit" class="btn btn-pink px-4">Simpan Barang</button>
        </div>

    </form>
</div>

@endsection

@push('scripts')
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewContainer').classList.add('d-none');
                const preview = document.getElementById('imagePreview');
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush