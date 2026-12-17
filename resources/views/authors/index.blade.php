@extends('layouts.app')

@section('title', 'Data Penulis')
@section('page-icon', 'bi-pen')
@section('page-title', 'Data Penulis Buku')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-pen me-2 text-primary"></i>Daftar Penulis</h6>
        <a href="{{ route('authors.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Penulis
        </a>
    </div>

    <div class="card-body">
        <form action="{{ route('authors.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <div class="input-group">
                    <input type="text"
                           name="search"
                           class="form-control"
                           value="{{ $search }}"
                           placeholder="Cari nama penulis, email, atau no telepon...">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-search"></i>
                    </button>
                    @if($search)
                        <a href="{{ route('authors.index') }}" class="btn btn-outline-secondary" title="Reset">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Penulis</th>
                        <th>Email</th>
                        <th>No Telepon</th>
                        <th>Jumlah Buku</th>
                        <th class="text-end" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($authors as $index => $author)
                        <tr>
                            <td>{{ $authors->firstItem() + $index }}</td>
                            <td class="fw-semibold text-dark">{{ $author->nama_penulis }}</td>
                            <td>
                                @if($author->email)
                                    <a href="mailto:{{ $author->email }}" class="text-decoration-none">
                                        {{ $author->email }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $author->no_telepon ?: '-' }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-info border border-info-subtle">
                                    {{ $author->books_count }} buku
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('authors.edit', $author) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('authors.destroy', $author) }}"
                                          method="POST"
                                          class="form-delete"
                                          data-confirm="Yakin ingin menghapus penulis {{ $author->nama_penulis }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Data penulis tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($authors->hasPages())
            <div class="mt-3">
                {{ $authors->links() }}
            </div>
        @endif
    </div>
</div>
@endsection