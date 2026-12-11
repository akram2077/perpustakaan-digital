@extends('layouts.app')

@section('title', 'Manajemen Buku')
@section('page-icon', 'bi-book')
@section('page-title', 'Manajemen Data Buku')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <form action="{{ route('books.index') }}" method="GET" class="row g-2 flex-grow-1" style="max-width: 680px;">
            <div class="col-md-6">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari judul, ISBN, penulis, penerbit..."
                       value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-4">
                <select name="category_id" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ ($categoryId ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-outline-secondary w-100" type="submit" title="Filter">
                    <i class="bi bi-search"></i>
                </button>
                @if(!empty($search) || !empty($categoryId))
                    <a href="{{ route('books.index') }}" class="btn btn-outline-danger" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <a href="{{ route('books.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Buku
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th style="width: 75px;">Sampul</th>
                        <th>Informasi Buku</th>
                        <th>Kategori</th>
                        <th>Penerbit &amp; Tahun</th>
                        <th class="text-center" style="width: 130px;">Stok Fisik</th>
                        <th class="text-center" style="width: 110px;">Digital</th>
                        <th class="text-end pe-3" style="width: 230px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $index => $book)
                        <tr>
                            <td class="ps-3">{{ $books->firstItem() + $index }}</td>
                            <td>
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}"
                                         alt="Cover"
                                         class="rounded border object-fit-cover"
                                         style="width: 48px; height: 64px;">
                                @else
                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted"
                                         style="width: 48px; height: 64px;">
                                        <i class="bi bi-book fs-5"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $book->title }}</div>
                                <div class="small text-muted">
                                    Penulis: {{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}
                                </div>
                                <div class="small text-muted">
                                    ISBN: {{ $book->isbn ?: '-' }} | {{ $book->bahasa }} | {{ $book->jumlah_halaman }} hlm
                                </div>
                            </td>
                            <td>
                                @forelse($book->categories as $cat)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-1">
                                        {{ $cat->nama_kategori }}
                                    </span>
                                @empty
                                    <span class="text-muted small">-</span>
                                @endforelse
                            </td>
                            <td>
                                <div class="fw-medium">{{ $book->publisher->nama_penerbit ?? '-' }}</div>
                                <small class="text-muted">Tahun: {{ $book->publication_year ?: '-' }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $book->available_exemplars_count > 0 ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $book->available_exemplars_count }} / {{ $book->exemplars_count }}
                                </span>
                                <div class="small text-muted mt-1">Tersedia</div>
                            </td>
                            <td class="text-center">
                                @if($book->berkas_digital_count > 0)
                                    <span class="badge bg-info-subtle text-info border border-info-subtle">
                                        {{ $book->berkas_digital_count }} file
                                    </span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('books.show', [$book, 'add_exemplar' => 1]) }}"
                                       class="btn btn-sm btn-outline-success"
                                       title="Tambah Eksemplar">
                                        <i class="bi bi-plus-square"></i>
                                    </a>
                                    <a href="{{ route('books.show', [$book, 'add_digital' => 1]) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Unggah Berkas Digital">
                                        <i class="bi bi-cloud-upload"></i>
                                    </a>
                                    <a href="{{ route('books.show', $book) }}"
                                       class="btn btn-sm btn-outline-info"
                                       title="Detail Buku">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('books.edit', $book) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit Buku">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('books.destroy', $book) }}"
                                          method="POST"
                                          class="form-delete"
                                          data-confirm="Yakin ingin menghapus buku {{ $book->title }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Buku">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Data buku tidak ditemukan. Silakan tambahkan data buku baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($books->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $books->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection