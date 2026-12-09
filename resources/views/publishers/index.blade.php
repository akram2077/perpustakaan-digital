@extends('layouts.app')

@section('title', 'Manajemen Penerbit')
@section('page-title', 'Manajemen Penerbit Buku')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <form action="{{ route('publishers.index') }}" method="GET" class="d-flex gap-2" style="max-width: 360px; width: 100%;">
            <div class="input-group">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama penerbit..."
                       value="{{ $search ?? '' }}">
                <button class="btn btn-outline-secondary" type="submit" title="Cari">
                    <i class="bi bi-search"></i>
                </button>
                @if(!empty($search))
                    <a href="{{ route('publishers.index') }}" class="btn btn-outline-danger" title="Reset Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <a href="{{ route('publishers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Penerbit
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 70px;">No</th>
                        <th>Nama Penerbit</th>
                        <th style="width: 160px;">Jumlah Buku</th>
                        <th style="width: 180px;">Dibuat Pada</th>
                        <th class="text-end pe-3" style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($publishers as $index => $publisher)
                        <tr>
                            <td class="ps-3">{{ $publishers->firstItem() + $index }}</td>
                            <td class="fw-semibold text-dark">{{ $publisher->nama_penerbit }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-info border border-info-subtle">
                                    {{ $publisher->books_count }} buku
                                </span>
                            </td>
                            <td class="text-muted small">{{ $publisher->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('publishers.edit', $publisher) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit Penerbit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('publishers.destroy', $publisher) }}"
                                          method="POST"
                                          class="form-delete" data-confirm="Yakin ingin menghapus penerbit {{ $publisher->nama_penerbit }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Penerbit">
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
                                    Penerbit dengan kata kunci <strong>"{{ $search }}"</strong> tidak ditemukan.
                                @else
                                    Belum ada data penerbit. Silakan tambahkan penerbit baru.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($publishers->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $publishers->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection