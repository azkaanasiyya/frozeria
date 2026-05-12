<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frozeria Stok</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        :root {
            --pink-primary: #e91e8c;
            --pink-soft:    #ec407a;
            --pink-light:   #fce4ec;
            --pink-subtle:  #fdf6f8;
            --pink-border:  #f8bbd0;
        }

        body {
            background-color: var(--pink-subtle);
            font-family: 'Segoe UI', sans-serif;
        }

        /* NAVBAR */
        .navbar-frozeria {
            background-color: #2d2d2d;
            padding: 0 1.5rem;
        }
        .navbar-frozeria .navbar-brand {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }
        .navbar-frozeria .navbar-brand span {
            color: #f48fb1;
        }
        .navbar-frozeria .nav-link {
            color: #cccccc !important;
            font-size: 0.9rem;
            padding: 1rem 1rem !important;
        }
        .navbar-frozeria .nav-link:hover,
        .navbar-frozeria .nav-link.active {
            color: #ffffff !important;
            background-color: #3d3d3d;
        }
        .navbar-frozeria .nav-link.active {
            background-color: #444444;
        }

        /* CARDS */
        .card {
            border: 1px solid var(--pink-border);
            border-radius: 10px;
            background-color: #ffffff;
        }
        .card-stat {
            border-left: 4px solid var(--pink-soft);
        }
        .card-stat .stat-label {
            font-size: 0.78rem;
            color: #9e9e9e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .card-stat .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2d2d2d;
        }

        /* BUTTONS */
        .btn-pink {
            background-color: var(--pink-soft);
            border-color: var(--pink-soft);
            color: #ffffff;
        }
        .btn-pink:hover {
            background-color: var(--pink-primary);
            border-color: var(--pink-primary);
            color: #ffffff;
        }
        .btn-outline-pink {
            border-color: var(--pink-soft);
            color: var(--pink-soft);
        }
        .btn-outline-pink:hover {
            background-color: var(--pink-soft);
            color: #ffffff;
        }

        /* TABLE */
        .table thead th {
            background-color: var(--pink-light);
            color: #2d2d2d;
            font-weight: 600;
            font-size: 0.85rem;
            border-bottom: 2px solid var(--pink-border);
        }
        .table tbody tr:hover {
            background-color: #fff5f8;
        }
        .table td {
            vertical-align: middle;
            font-size: 0.9rem;
        }

        /* BADGE KATEGORI */
        .badge-kategori {
            background-color: var(--pink-light);
            color: var(--pink-soft);
            border: 1px solid var(--pink-border);
            font-weight: 500;
            font-size: 0.78rem;
            padding: 4px 10px;
            border-radius: 20px;
        }

        /* SEARCH & FILTER */
        .form-control:focus,
        .form-select:focus {
            border-color: var(--pink-soft);
            box-shadow: 0 0 0 0.2rem rgba(236, 64, 122, 0.15);
        }

        /* ALERT */
        .alert-success {
            background-color: #f8fff9;
            border-color: #a5d6a7;
            color: #2e7d32;
        }

        /* PAGE TITLE */
        .page-title {
            font-size: 1.2rem;
            font-weight: 700;  
            color: #2d2d2d;
        }

        /* MODAL */
        .modal-header-danger {
            border-bottom: none;
        }
        .modal-footer-danger {
            border-top: none;
        }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-frozeria">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <span>Frozeria</span> Stok
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                           href="{{ route('categories.index') }}">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('bantuan') ? 'active' : '' }}"
                           href="{{ route('bantuan') }}">Bantuan</a>
                    </li>
                </ul>
                <a href="{{ route('products.create') }}" class="btn btn-pink btn-sm">
                    + Tambah Barang
                </a>
            </div>
        </div>
    </nav>

    {{-- CONTENT --}}
    <div class="container-fluid px-4 py-4">

        {{-- ALERT --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>