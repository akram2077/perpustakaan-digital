@extends('layouts.app')

@section('title', 'Manajemen Rak Buku')
@section('page-title', 'Manajemen Rak Buku')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <form action="{{ route('raks.index') }}" method="GET" class="d-flex gap-2" style="max-width: 380px; width: 100%;">
            <div class="input-group">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari kode, nama rak, atau lokasi..."
                       value="{{ $search ?? '' }}">
                <button class="btn btn-outline-secondary" type="submit" title="Cari">
                    <i class="bi bi-search"></i>
                </button>
                @if(!empty($search))
                    <a href="{{ route('raks.index') }}" class="btn btn-outline-danger" title="Reset Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <a href="{{ route('raks.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Rak Buku
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 65px;">No</th>
                        <th style="width: 140px;">Kode Rak</th>
                        <th>Nama Rak</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th style="width: 145px;">Jumlah Eksemplar</th>
                        <th class="text-end pe-3" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($raks as $index => $rak)
                        <tr>
                            <td class="ps-3">{{ $raks->firstItem() + $index }}</td>
                            <td>
                                <span class="badge bg-secondary-subtle text-dark border fw-semibold">
                                    {{ $rak->kode_rak }}
                                </span>
                            </td>
                            <td class="fw-semibold text-dark">{{ $rak->nama_rak }}</td>
                            <td>{{ $rak->lokasi ?: '-' }}</td>
                            <td class="text-muted small">{{ \Illuminate\Support\Str::limit($rak->keterangan, 50) ?: '-' }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-info border border-info-subtle">
                                    {{ $rak->exemplars_count }} eksemplar
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('raks.edit', $rak) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit Rak">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('raks.destroy', $rak) }}"
                                          method="POST"
                                          class="form-delete" data-confirm="Yakin ingin menghapus rak {{ $rak->kode_rak }} - {{ $rak->nama_rak }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Rak">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                @if(!empty($search))
                                    Rak buku dengan kata kunci <strong>"{{ $search }}"</strong> tidak ditemukan.
                                @else
                                    Belum ada data rak buku. Silakan tambahkan rak baru.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($raks->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $raks->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection