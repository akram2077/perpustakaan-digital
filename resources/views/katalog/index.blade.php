@extends(auth()->user()->isAnggota() ? 'layouts.member' : 'layouts.app')

@section('title', 'Katalog Buku')
@section('page-icon', 'bi-collection')
@section('page-title', 'Katalog Buku')

@push('styles')
<style>
    /* Hero Banner */
    .hero-bookstore {
        background: linear-gradient(120deg, #fff6f6 0%, #fdf2f8 55%, #f5f3ff 100%);
        border-bottom: 1px solid #f1e8e8;
        padding: 3.5rem 0;
    }

    .hero-subtitle {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #9ca3af;
    }

    .hero-title {
        font-size: 2.5rem;
        line-height: 1.2;
        color: #161619;
    }

    .btn-dark-store {
        background-color: #161619;
        color: #ffffff;
        border-radius: 0.25rem;
        padding: 0.7rem 1.85rem;
        font-weight: 500;
        font-size: 0.92rem;
        border: 1px solid #161619;
        transition: all 0.2s;
    }

    .btn-dark-store:hover {
        background-color: #f75454;
        border-color: #f75454;
        color: #ffffff;
    }

    .hero-book-stack {
        display: flex;
        align-items: flex-end;
        justify-content: center;
        gap: 0.75rem;
    }

    .hero-book-item {
        width: 115px;
        height: 170px;
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.18);
        transition: transform 0.3s ease;
        background: #ffffff;
    }

    .hero-book-item.featured-center {
        width: 140px;
        height: 205px;
        transform: translateY(-10px);
        z-index: 2;
    }

    .hero-book-item:hover {
        transform: translateY(-14px);
    }

    /* Kategori Pastel */
    .category-pastel-card {
        border-radius: 0.35rem;
        padding: 1.5rem 1.25rem;
        text-decoration: none;
        display: block;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
    }

    .category-pastel-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.06);
    }

    .pastel-0 { background-color: #faf1ff; color: #7e22ce; }
    .pastel-1 { background-color: #faf4eb; color: #b45309; }
    .pastel-2 { background-color: #f4e6e5; color: #be123c; }
    .pastel-3 { background-color: #e6f2f4; color: #0f766e; }
    .pastel-4 { background-color: #fff6f6; color: #c2410c; }

    /* Kartu Buku (Berlaku untuk Anggota maupun Admin/Petugas) */
    .book-store-card {
        border: 1px solid #e2e8f0;
        border-radius: 0.35rem;
        background: #ffffff;
        transition: all 0.25s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .book-store-card:hover {
        border-color: #161619;
        box-shadow: 0 12px 28px rgba(22, 22, 25, 0.08);
        transform: translateY(-3px);
    }

    .book-cover-wrapper {
        padding: 1.25rem 1.25rem 0.75rem;
        background-color: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 240px;
        position: relative;
        overflow: hidden;
    }

    .book-cover-wrapper img {
        max-height: 205px;
        max-width: 140px;
        width: auto;
        height: auto;
        object-fit: cover;
        border-radius: 2px;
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
</style>
@endpush

@section('content')
@php
    $isAnggota = auth()->user()->isAnggota();
    $filter = $filter ?? request('filter');
    $isFiltering = !empty($search) || !empty($categoryId) || !empty($filter);
    $featuredList = $featuredBooks ?? $books->take(4);
@endphp

@if($isAnggota && !$isFiltering)
    <!-- HERO BANNER (Khusus Anggota pada halaman utama katalog) -->
    <section class="hero-bookstore mb-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="hero-subtitle mb-2">KOLEKSI PILIHAN PERPUSTAKAAN</div>
                    <h1 class="font-serif-title hero-title fw-bold mb-3">
                        Temukan Buku &amp; E-Book Favorit Anda
                    </h1>
                    <p class="text-muted mb-4" style="max-width: 480px;">
                        Akses koleksi buku cetak lengkap dengan informasi lokasi rak maupun baca langsung e-book digital dari perangkat Anda.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#daftar-koleksi" class="btn btn-dark-store">
                            Jelajahi Koleksi
                        </a>
                        <a href="{{ route('katalog.index', ['filter' => 'ebook']) }}" class="btn btn-outline-dark rounded-1 px-4 py-2 d-flex align-items-center">
                            <i class="bi bi-file-earmark-pdf me-2 text-danger"></i>Baca E-Book
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-book-stack">
                        @forelse($featuredList as $idx => $fb)
                            <a href="{{ route('katalog.show', $fb) }}"
                               class="hero-book-item {{ $idx === 1 ? 'featured-center' : '' }} text-decoration-none"
                               title="{{ $fb->title }}">
                                @if($fb->cover_image)
                                    <img src="{{ asset('storage/' . $fb->cover_image) }}"
                                         alt="{{ $fb->title }}"
                                         class="w-100 h-100 object-fit-cover">
                                @else
                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center p-2 text-center bg-dark text-white">
                                        <i class="bi bi-book fs-3 mb-1 text-warning"></i>
                                        <span style="font-size: 0.68rem;" class="fw-semibold">{{ \Illuminate\Support\Str::limit($fb->title, 28) }}</span>
                                    </div>
                                @endif
                            </a>
                        @empty
                            <div class="text-muted small">Belum ada sampul buku unggulan.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED CATEGORIES -->
    @if($categories->isNotEmpty())
        <section class="container mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0 text-dark">Kategori Pilihan</h4>
                <a href="{{ route('katalog.index') }}" class="text-decoration-none text-dark small fw-medium">
                    Semua Kategori <i class="bi bi-chevron-right"></i>
                </a>
            </div>

            <div class="row g-3">
                @php
                    $icons = ['bi-palette', 'bi-cup-hot', 'bi-heart', 'bi-journal-medical', 'bi-person-badge'];
                @endphp
                @foreach($categories->take(5) as $i => $cat)
                    <div class="col-6 col-md-4 col-lg">
                        <a href="{{ route('katalog.index', ['category_id' => $cat->id]) }}"
                           class="category-pastel-card pastel-{{ $i % 5 }}">
                            <i class="bi {{ $icons[$i % 5] }} fs-2 d-block mb-3"></i>
                            <div class="fw-bold text-dark mb-1">{{ $cat->nama_kategori }}</div>
                            <div class="small text-muted">Lihat Koleksi ({{ $cat->books_count }})</div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endif

<!-- BAGIAN DAFTAR KOLEKSI BUKU -->
<div class="{{ $isAnggota ? 'container pb-5' : '' }}" id="daftar-koleksi">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-0">
                @if($filter === 'ebook')
                    Koleksi E-Book Digital
                @elseif($filter === 'tersedia')
                    Koleksi Buku Tersedia
                @elseif(!empty($categoryId))
                    Kategori: {{ $categories->firstWhere('id', $categoryId)?->nama_kategori ?? 'Terpilih' }}
                @else
                    Semua Koleksi Buku
                @endif
            </h4>
            <small class="text-muted">Menampilkan {{ $books->total() }} judul buku terdaftar</small>
        </div>

        <!-- Filter Bar Ringkas -->
        <form action="{{ route('katalog.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <div class="input-group input-group-sm" style="width: 245px;">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari judul / penulis / ISBN..."
                       value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-outline-secondary" title="Cari">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            <select name="category_id" class="form-select form-select-sm" style="width: 175px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ ($categoryId ?? '') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <select name="filter" class="form-select form-select-sm" style="width: 165px;" onchange="this.form.submit()">
                <option value="">Semua Format</option>
                <option value="tersedia" {{ ($filter ?? '') === 'tersedia' ? 'selected' : '' }}>Stok Fisik Tersedia</option>
                <option value="ebook" {{ ($filter ?? '') === 'ebook' ? 'selected' : '' }}>Tersedia E-Book</option>
            </select>

            @if($isFiltering)
                <a href="{{ route('katalog.index') }}" class="btn btn-sm btn-outline-danger" title="Reset Filter">
                    <i class="bi bi-x-lg"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Grid Kartu Buku Bergaya Bookstore -->
    <div class="row g-4">
        @forelse($books as $book)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="book-store-card">
                    <a href="{{ route('katalog.show', $book) }}" class="book-cover-wrapper text-decoration-none">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                        @else
                            <div class="bg-white border rounded d-flex flex-column align-items-center justify-content-center text-muted"
                                 style="width: 135px; height: 195px;">
                                <i class="bi bi-book fs-1 mb-2"></i>
                                <span style="font-size: 0.72rem;">Tanpa Sampul</span>
                            </div>
                        @endif
                    </a>

                    <div class="p-3 pt-2 d-flex flex-column flex-grow-1">
                        <div class="book-format-label mb-1">
                            @if($book->berkas_digital_count > 0 && $book->stok_tersedia > 0)
                                BUKU CETAK &bull; E-BOOK
                            @elseif($book->berkas_digital_count > 0)
                                E-BOOK DIGITAL
                            @else
                                BUKU CETAK
                            @endif
                        </div>

                        <a href="{{ route('katalog.show', $book) }}" class="book-card-title mb-1" title="{{ $book->title }}">
                            {{ $book->title }}
                        </a>

                        <div class="small text-muted mb-2">
                            {{ $book->authors->pluck('nama_penulis')->join(', ') ?: 'Penulis tidak tercantum' }}
                        </div>

                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                            @if($book->stok_tersedia > 0)
                                <span class="small fw-semibold text-success">
                                    <i class="bi bi-check-circle-fill me-1"></i>Tersedia ({{ $book->stok_tersedia }})
                                </span>
                            @else
                                <span class="small text-muted">Stok Kosong</span>
                            @endif

                            <a href="{{ route('katalog.show', $book) }}" class="btn btn-sm btn-outline-dark rounded-1 py-0 px-2">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="border rounded p-5 text-center text-muted bg-light">
                    <i class="bi bi-journal-x display-4 d-block mb-3"></i>
                    <h5>Koleksi buku tidak ditemukan</h5>
                    <p class="mb-0">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                </div>
            </div>
        @endforelse
    </div>

    @if($books->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $books->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection