@extends('layouts.app')

@section('title', 'Manajemen Penulis')
@section('page-title', 'Manajemen Penulis Buku')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <form action="{{ route('authors.index') }}" method="GET" class="d-flex gap-2" style="max-width: 360px; width: 100%;">
            <div class="input-group">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama penulis..."
                       value="{{ $search ?? '' }}">
                <button class="btn btn-outline-secondary" type="submit" title="Cari">
                    <i class="bi bi-search"></i>
                </button>
                @if(!empty($search))
                    <a href="{{ route('authors.index') }}" class="btn btn-outline-danger" title="Reset Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <a href="{{ route('authors.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Penulis
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 70px;">No</th>
                        <th>Nama Penulis</th>
                        <th style="width: 160px;">Jumlah Buku</th>
                        <th style="width: 180px;">Dibuat Pada</th>
                        <th class="text-end pe-3" style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($authors as $index => $author)
                        <tr>
                            <td class="ps-3">{{ $authors->firstItem() + $index }}</td>
                            <td class="fw-semibold text-dark">{{ $author->nama_penulis }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-info border border-info-subtle">
                                    {{ $author->books_count }} buku
                                </span>
                            </td>
                            <td class="text-muted small">{{ $author->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('authors.edit', $author) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit Penulis">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('authors.destroy', $author) }}"
                                          method="POST"
                                          class="form-delete" data-confirm="Yakin ingin menghapus penulis {{ $author->nama_penulis }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Penulis">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                @if(!empty($search))
                                    Penulis dengan kata kunci <strong>"{{ $search }}"</strong> tidak ditemukan.
                                @else
                                    Belum ada data penulis. Silakan tambahkan penulis baru.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($authors->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $authors->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection