@extends('layouts.app')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">
            ← Kembali
        </a>
        <span class="page-title">Detail Barang</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('products.edit', $product) }}" class="btn btn-pink">Edit Barang</a>
        <button type="button" class="btn btn-danger"
                onclick="confirmDelete('{{ $product->name }}', '{{ route('products.destroy', $product) }}')">
            Hapus
        </button>
    </div>
</div>

<div class="card p-4">
    <div class="row g-4">

        {{-- FOTO BARANG --}}
        <div class="col-md-3 text-center">
            @if($product->image)
                <img src="{{ url('storage/' . $product->image) }}"
                     alt="{{ $product->name }}"
                     class="img-fluid rounded"
                     style="max-height: 250px; object-fit: cover; width: 100%;">
            @else
                <div class="d-flex align-items-center justify-content-center rounded"
                     style="height: 220px; background-color: #fce4ec; border: 2px dashed #f8bbd0;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48"
                         fill="none" viewBox="0 0 24 24" stroke="#f48fb1" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159
                                 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182
                                 0l2.909 2.909M3.75 21h16.5a1.5 1.5 0 001.5-1.5V6a1.5
                                 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v13.5a1.5
                                 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V9.75zm.375
                                 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                    </svg>
                </div>
            @endif

            {{-- NAMA & KATEGORI --}}
            <div class="mt-3 text-start">
                <h5 class="fw-bold mb-1">{{ $product->name }}</h5>
                <span class="badge-kategori">{{ $product->category->name ?? '-' }}</span>
            </div>
        </div>

        {{-- INFO BARANG --}}
        <div class="col-md-9">
            <div class="row g-3">

                <div class="col-md-6">
                    <div class="p-3 rounded" style="background-color: #fdf6f8; border: 1px solid #fce4ec;">
                        <div class="text-muted" style="font-size: 0.78rem;">Jumlah stok</div>
                        <div class="fw-semibold mt-1">
                            {{ $product->stock }} {{ $product->unit }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 rounded" style="background-color: #fdf6f8; border: 1px solid #fce4ec;">
                        <div class="text-muted" style="font-size: 0.78rem;">Stok minimum</div>
                        <div class="fw-semibold mt-1">
                            {{ $product->min_stock }} {{ $product->unit }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 rounded" style="background-color: #fdf6f8; border: 1px solid #fce4ec;">
                        <div class="text-muted" style="font-size: 0.78rem;">Harga jual</div>
                        <div class="fw-semibold mt-1">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 rounded" style="background-color: #fdf6f8; border: 1px solid #fce4ec;">
                        <div class="text-muted" style="font-size: 0.78rem;">Harga beli</div>
                        <div class="fw-semibold mt-1">
                            Rp {{ number_format($product->buy_price, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 rounded" style="background-color: #fdf6f8; border: 1px solid #fce4ec;">
                        <div class="text-muted" style="font-size: 0.78rem;">Berat / ukuran</div>
                        <div class="fw-semibold mt-1">
                            {{ $product->weight ?? '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 rounded" style="background-color: #fdf6f8; border: 1px solid #fce4ec;">
                        <div class="text-muted" style="font-size: 0.78rem;">Lokasi simpan</div>
                        <div class="fw-semibold mt-1">
                            {{ $product->location ?? '-' }}
                        </div>
                    </div>
                </div>

                @if($product->expired_date)
                <div class="col-md-6">
                    <div class="p-3 rounded" style="background-color: #fdf6f8; border: 1px solid #fce4ec;">
                        <div class="text-muted" style="font-size: 0.78rem;">Expired date</div>
                        <div class="fw-semibold mt-1">
                            {{ \Carbon\Carbon::parse($product->expired_date)->format('d M Y') }}
                        </div>
                    </div>
                </div>
                @endif

                @if($product->description)
                <div class="col-12">
                    <div class="p-3 rounded" style="background-color: #fdf6f8; border: 1px solid #fce4ec;">
                        <div class="text-muted mb-1" style="font-size: 0.78rem;">Deskripsi</div>
                        <div style="font-size: 0.9rem;">{{ $product->description }}</div>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>

{{-- MODAL HAPUS --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48"
                         fill="none" viewBox="0 0 24 24" stroke="#f44336" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948
                                 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949
                                 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12
                                 15.75h.007v.008H12v-.008z"/>
                    </svg>
                </div>
                <h5 class="fw-bold mb-2">Hapus barang?</h5>
                <p class="text-muted mb-0">
                    Data <strong id="deleteProductName"></strong> akan dihapus secara
                    permanen dari sistem. Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4 gap-2">
                <button type="button" class="btn btn-outline-secondary px-4"
                        data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function confirmDelete(name, url) {
        document.getElementById('deleteProductName').textContent = name;
        document.getElementById('deleteForm').action = url;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endpush