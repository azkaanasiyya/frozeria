@extends('layouts.app')

@section('content')

{{-- CARD STATISTIK --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card card-stat p-3">
            <div class="stat-label">Total Barang</div>
            <div class="stat-value">{{ $totalProducts }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat p-3">
            <div class="stat-label">Total Kategori</div>
            <div class="stat-value">{{ $totalCategories }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat p-3" style="border-left-color: #ff9800;">
            <div class="stat-label">Stok Menipis</div>
            <div class="stat-value" style="color: #ff9800;">{{ $lowStock }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat p-3" style="border-left-color: #f44336;">
            <div class="stat-label">Stok Habis</div>
            <div class="stat-value" style="color: #f44336;">{{ $outOfStock }}</div>
        </div>
    </div>
</div>

{{-- SEARCH & FILTER --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('dashboard') }}" class="row g-2 align-items-center">
            <div class="col">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama barang..."
                    value="{{ request('search') }}"
                >
            </div>
            <div class="col-auto">
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-pink">Cari</button>
                @if(request('search') || request('category'))
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary ms-1">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- TABEL BARANG --}}
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Harga Jual</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="ps-4 fw-500">{{ $product->name }}</td>
                        <td>
                            <span class="badge-kategori">
                                {{ $product->category->name ?? '-' }}
                            </span>
                        </td>
                        <td>
                            @if($product->stock == 0)
                                <span class="text-danger fw-semibold">{{ $product->stock }}</span>
                            @elseif($product->stock < 20)
                                <span class="text-warning fw-semibold">{{ $product->stock }}</span>
                            @else
                                {{ $product->stock }}
                            @endif
                        </td>
                        <td>{{ $product->unit }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <a href="{{ route('products.show', $product) }}"
                               class="btn btn-sm btn-outline-secondary">Detail</a>
                            <a href="{{ route('products.edit', $product) }}"
                               class="btn btn-sm btn-outline-pink">Edit</a>
                            <button type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="confirmDelete('{{ $product->name }}', '{{ route('products.destroy', $product) }}')">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            Tidak ada barang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($products->total() > 0)
        <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
            <small class="text-muted">
                Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }}
                dari {{ $products->total() }} barang
            </small>
            {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    @endif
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
                              d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71
                                 c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898
                                 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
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