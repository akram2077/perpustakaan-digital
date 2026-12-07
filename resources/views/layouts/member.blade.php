<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Perpustakaan Digital') - Portal Anggota</title>

    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts: Inter & Playfair Display -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #ffffff;
            color: #161619;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .font-serif-title {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Top Utility Bar */
        .top-utility-bar {
            background-color: #ffffff;
            border-bottom: 1px solid #eae8e4;
            font-size: 0.82rem;
            color: #7c6e65;
            padding: 0.5rem 0;
        }

        /* Main Bookstore Navbar */
        .member-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #eae8e4;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .brand-logo {
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: 0.04em;
            color: #161619;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .member-nav-link {
            color: #161619;
            font-weight: 500;
            font-size: 0.94rem;
            padding: 0.5rem 0.9rem !important;
            transition: color 0.2s;
        }

        .member-nav-link:hover,
        .member-nav-link.active {
            color: #f75454 !important;
        }

        .navbar-search-box {
            background-color: #f6f5f3;
            border: 1px solid transparent;
            border-radius: 0.25rem;
            padding: 0.35rem 0.75rem;
            min-width: 260px;
        }

        .navbar-search-box:focus-within {
            background-color: #ffffff;
            border-color: #161619;
        }

        .navbar-search-box input {
            background: transparent;
            border: none;
            box-shadow: none !important;
            font-size: 0.88rem;
        }

        /* Bookstore Book Card */
        .book-store-card {
            border: 1px solid #eae8e4;
            background: #ffffff;
            transition: all 0.25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .book-store-card:hover {
            border-color: #161619;
            box-shadow: 0 12px 28px rgba(22, 22, 25, 0.08);
            transform: translateY(-3px);
        }

        .book-cover-wrapper {
            padding: 1.5rem 1.5rem 0.75rem;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 250px;
            position: relative;
        }

        .book-cover-wrapper img {
            max-height: 210px;
            max-width: 145px;
            object-fit: cover;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.16);
        }

        .book-format-label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #f75454;
        }

        .book-card-title {
            font-size: 0.96rem;
            font-weight: 600;
            color: #161619;
            text-decoration: none;
           display: -webkit-box;
-webkit-line-clamp: 2;
line-clamp: 2;
-webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.4;
        }

        .book-card-title:hover {
            color: #f75454;
        }

        /* Footer */
        .member-footer {
            background-color: #fff6f6;
            border-top: 1px solid #eae8e4;
            margin-top: auto;
            padding: 2.5rem 0 1.5rem;
            color: #4b5563;
            font-size: 0.88rem;
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Top Utility Bar -->
    <div class="top-utility-bar d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-4">
                <span><i class="bi bi-question-circle me-1"></i> Butuh bantuan pustakawan?</span>
                <span><i class="bi bi-clock me-1"></i> Senin – Sabtu: 08.00 – 16.00 WIB</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('katalog.index') }}" class="text-decoration-none text-reset">
                    <i class="bi bi-geo-alt me-1"></i> Lokasi Rak Koleksi
                </a>
                <span>&bull;</span>
                <a href="{{ route('anggota.riwayat') }}" class="text-decoration-none text-reset">
                    <i class="bi bi-journal-check me-1"></i> Pinjaman Saya
                </a>
            </div>
        </div>
    </div>

    <!-- Main Top Navigation Bar (Tanpa Sidebar) -->
    <nav class="navbar navbar-expand-lg member-navbar">
        <div class="container">
            <a class="brand-logo me-4" href="{{ route('katalog.index') }}">
                <i class="bi bi-book-half text-danger"></i>
                <span>PERPUS<span class="fw-normal">DIGITAL</span></span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#memberNavbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="memberNavbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link member-nav-link {{ request()->routeIs('katalog.index') && !request()->filled('filter') ? 'active' : '' }}"
                           href="{{ route('katalog.index') }}">
                            Beranda &amp; Katalog
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link member-nav-link {{ request('filter') === 'ebook' ? 'active' : '' }}"
                           href="{{ route('katalog.index', ['filter' => 'ebook']) }}">
                            E-Book Digital
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link member-nav-link {{ request('filter') === 'tersedia' ? 'active' : '' }}"
                           href="{{ route('katalog.index', ['filter' => 'tersedia']) }}">
                            Stok Tersedia
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link member-nav-link {{ request()->routeIs('anggota.riwayat') ? 'active' : '' }}"
                           href="{{ route('anggota.riwayat') }}">
                            Riwayat Peminjaman
                        </a>
                    </li>
                </ul>

                <!-- Search Bar di Navbar -->
                <form action="{{ route('katalog.index') }}" method="GET" class="d-flex align-items-center me-lg-3 my-2 my-lg-0">
                    <div class="navbar-search-box d-flex align-items-center w-100">
                        <i class="bi bi-search text-muted me-2"></i>
                        <input type="text"
                               name="search"
                               class="form-control form-control-sm p-0"
                               placeholder="Cari judul buku, penulis, ISBN..."
                               value="{{ request('search') }}">
                    </div>
                </form>

                <!-- Profil & Logout Anggota -->
                <div class="dropdown">
                    <button class="btn btn-light border-0 d-flex align-items-center gap-2 py-1 px-2"
                            type="button"
                            data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5 text-dark"></i>
                        <span class="small fw-semibold text-dark d-none d-xl-inline">
                            {{ Auth::user()->nama_lengkap ?? 'Anggota' }}
                        </span>
                        <i class="bi bi-chevron-down small text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-semibold small text-dark">{{ Auth::user()->nama_lengkap }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ Auth::user()->email }}</div>
                        </li>
                        <li>
                            <a class="dropdown-item small py-2" href="{{ route('anggota.riwayat') }}">
                                <i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Peminjaman &amp; Denda
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item small py-2 text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1">
        @if(session('success') || session('error') || $errors->any())
            <div class="container pt-3">
                @include('layouts.alerts')
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer Bookstore Style -->
    <footer class="member-footer">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom">
                <div class="col-lg-5">
                    <a class="brand-logo mb-2" href="{{ route('katalog.index') }}">
                        <i class="bi bi-book-half text-danger"></i>
                        <span>PERPUS<span class="fw-normal">DIGITAL</span></span>
                    </a>
                    <p class="text-muted small mb-0 mt-2" style="max-width: 380px;">
                        Jelajahi ribuan koleksi buku cetak dan e-book digital secara mudah, cepat, dan terintegrasi untuk seluruh anggota perpustakaan.
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="fw-bold text-dark mb-3">Navigasi Cepat</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><a href="{{ route('katalog.index') }}" class="text-decoration-none text-muted">Katalog Semua Buku</a></li>
                        <li><a href="{{ route('katalog.index', ['filter' => 'ebook']) }}" class="text-decoration-none text-muted">Koleksi E-Book</a></li>
                        <li><a href="{{ route('anggota.riwayat') }}" class="text-decoration-none text-muted">Riwayat Peminjaman</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <h6 class="fw-bold text-dark mb-3">Ketentuan Peminjaman</h6>
                    <p class="small text-muted mb-1">&bull; Tunjukkan kartu anggota saat meminjam buku fisik di meja sirkulasi.</p>
                    <p class="small text-muted mb-0">&bull; E-Book berformat PDF dapat dibaca langsung secara daring kapan saja.</p>
                </div>
            </div>
            <div class="pt-3 d-flex flex-column flex-sm-row justify-content-between align-items-center small text-muted">
                <span>&copy; {{ date('Y') }} PerpusDigital. Hak Cipta Dilindungi.</span>
                <span>Portal Anggota Perpustakaan</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>