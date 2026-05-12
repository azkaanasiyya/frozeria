@extends('layouts.app')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <span class="page-title">Daftar Kategori</span>
    <a href="{{ route('categories.create') }}" class="btn btn-pink">+ Tambah Kategori</a>
</div>

{{-- SEARCH --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('categories.index') }}" class="row g-2 align-items-center">
            <div class="col">
                <input type="text" name="search" class="form-control"
                       placeholder="Cari kategori..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-pink">Cari</button>
                @if(request('search'))
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary ms-1">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- TABEL --}}
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nama Kategori</th>
                    <th>Jumlah Barang</th>
                    <th>Dibuat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $category->name }}</td>
                        <td>{{ $category->products_count }} barang</td>
                        <td>{{ $category->created_at->format('d M Y') }}</td>
                        <td class="text-center">
                            <a href="{{ route('categories.edit', $category) }}"
                               class="btn btn-sm btn-outline-pink">Edit</a>
                            <button type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="confirmDelete('{{ $category->name }}', '{{ route('categories.destroy', $category) }}')">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            Tidak ada kategori ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white py-3">
        <small class="text-muted">{{ $categories->total() }} kategori terdaftar</small>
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
                <h5 class="fw-bold mb-2">Hapus kategori?</h5>
                <p class="text-muted mb-0">
                    Kategori <strong id="deleteCategoryName"></strong> akan dihapus secara
                    permanen. Barang yang terkait tidak akan ikut terhapus.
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
        document.getElementById('deleteCategoryName').textContent = name;
        document.getElementById('deleteForm').action = url;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endpush