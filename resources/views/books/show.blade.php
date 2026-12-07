@extends('layouts.app')

@section('title', 'Detail Buku')
@section('page-title', 'Detail Informasi Buku')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-book me-2 text-primary"></i>Informasi Bibliografi</h6>
        <div class="d-flex gap-2">
            <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil-square me-1"></i>Edit Buku
            </a>
            <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-3 text-center">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}"
                         alt="{{ $book->title }}"
                         class="img-fluid rounded shadow-sm border"
                         style="max-height: 290px;">
                @else
                    <div class="bg-light border rounded d-flex flex-column align-items-center justify-content-center text-muted mx-auto"
                         style="height: 260px; max-width: 190px;">
                        <i class="bi bi-book fs-1 mb-2"></i>
                        <span class="small">Tidak ada sampul</span>
                    </div>
                @endif
            </div>

            <div class="col-md-9">
                <h4 class="fw-bold text-dark mb-2">{{ $book->title }}</h4>
                <div class="mb-3">
                    @foreach($book->categories as $category)
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle me-1">
                            {{ $category->nama_kategori }}
                        </span>
                    @endforeach
                </div>

                <table class="table table-sm table-borderless mb-3">
                    <tr>
                        <th style="width: 170px;" class="text-muted">Penulis</th>
                        <td>: {{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Penerbit</th>
                        <td>: {{ $book->publisher->nama_penerbit ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">ISBN</th>
                        <td>: {{ $book->isbn ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tahun Terbit / Edisi</th>
                        <td>: {{ $book->publication_year ?: '-' }} / {{ $book->edisi ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Bahasa / Halaman</th>
                        <td>: {{ $book->bahasa }} / {{ $book->jumlah_halaman }} halaman</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Stok Fisik</th>
                        <td>: <strong>{{ $book->stok_tersedia }}</strong> tersedia dari total <strong>{{ $book->total_stok }}</strong> eksemplar</td>
                    </tr>
                </table>

                <div>
                    <h6 class="fw-semibold text-muted small text-uppercase">Sinopsis / Deskripsi</h6>
                    <p class="text-dark mb-0">{{ $book->description ?: 'Belum ada deskripsi untuk buku ini.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Eksemplar Fisik -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-upc-scan me-2 text-primary"></i>Daftar Eksemplar Fisik ({{ $book->exemplars->count() }})</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kode Eksemplar</th>
                        <th>Lokasi Rak</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($book->exemplars as $exemplar)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $exemplar->copy_code }}</td>
                            <td>{{ $exemplar->rak ? $exemplar->rak->kode_rak . ' - ' . $exemplar->rak->nama_rak : 'Belum ditempatkan' }}</td>
                            <td>{{ $exemplar->book_condition ?: '-' }}</td>
                            <td>
                                @if($exemplar->status === 'available')
                                    <span class="badge bg-success">Tersedia</span>
                                @elseif($exemplar->status === 'borrowed')
                                    <span class="badge bg-warning text-dark">Dipinjam</span>
                                @elseif($exemplar->status === 'maintenance')
                                    <span class="badge bg-secondary">Perawatan</span>
                                @else
                                    <span class="badge bg-danger">Hilang</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-3 text-muted">
                                Belum ada eksemplar fisik yang terdaftar untuk buku ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection