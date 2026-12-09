@extends('layouts.app')

@section('title', 'Manajemen Eksemplar Buku')
@section('page-title', 'Manajemen Eksemplar Buku')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <form action="{{ route('exemplars.index') }}" method="GET" class="row g-2 flex-grow-1" style="max-width: 820px;">
            <div class="col-md-4">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari kode eksemplar, judul, kondisi..."
                       value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-4">
                <select name="book_id" class="form-select">
                    <option value="">-- Semua Judul Buku --</option>
                    @foreach($books as $b)
                        <option value="{{ $b->id }}" {{ ($bookId ?? '') == $b->id ? 'selected' : '' }}>
                            {{ \Illuminate\Support\Str::limit($b->title, 45) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="available" {{ ($status ?? '') === 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="borrowed" {{ ($status ?? '') === 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="maintenance" {{ ($status ?? '') === 'maintenance' ? 'selected' : '' }}>Perawatan</option>
                    <option value="lost" {{ ($status ?? '') === 'lost' ? 'selected' : '' }}>Hilang</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-outline-secondary w-100" type="submit" title="Filter">
                    <i class="bi bi-search"></i>
                </button>
                @if(!empty($search) || !empty($status) || !empty($bookId))
                    <a href="{{ route('exemplars.index') }}" class="btn btn-outline-danger" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <a href="{{ route('exemplars.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Eksemplar
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th style="width: 165px;">Kode Eksemplar</th>
                        <th>Judul Buku</th>
                        <th>Lokasi Rak</th>
                        <th style="width: 140px;">Kondisi</th>
                        <th style="width: 130px;">Status</th>
                        <th class="text-end pe-3" style="width: 135px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exemplars as $index => $exemplar)
                        <tr>
                            <td class="ps-3">{{ $exemplars->firstItem() + $index }}</td>
                            <td>
                                <span class="badge bg-dark-subtle text-dark border font-monospace fs-6">
                                    {{ $exemplar->copy_code }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $exemplar->book->title ?? '-' }}</div>
                                <small class="text-muted">ISBN: {{ $exemplar->book->isbn ?: '-' }}</small>
                            </td>
                            <td>
                                @if($exemplar->rak)
                                    <span class="fw-medium">{{ $exemplar->rak->kode_rak }}</span>
                                    <small class="text-muted d-block">{{ $exemplar->rak->nama_rak }}</small>
                                @else
                                    <span class="text-muted small fst-italic">Belum ditempatkan</span>
                                @endif
                            </td>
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
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('exemplars.edit', $exemplar) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit Eksemplar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if($exemplar->status !== 'borrowed')
                                        <form action="{{ route('exemplars.destroy', $exemplar) }}"
                                              method="POST"
                                              class="form-delete" data-confirm="Yakin ingin menghapus eksemplar {{ $exemplar->copy_code }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Eksemplar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Sedang dipinjam">
                                            <i class="bi bi-lock"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Data eksemplar buku tidak ditemukan. Silakan tambahkan eksemplar baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($exemplars->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $exemplars->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection