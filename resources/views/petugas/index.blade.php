@extends('layouts.app')

@section('title', 'Kelola Petugas')
@section('page-icon', 'bi-shield-lock')
@section('page-title', 'Kelola Petugas')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-people me-2 text-primary"></i>Daftar Petugas</h6>
        <a href="{{ route('petugas.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Petugas
        </a>
    </div>

    <div class="card-body">
        <form action="{{ route('petugas.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       value="{{ $search }}"
                       placeholder="Cari nama atau email...">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if($search)
                    <a href="{{ route('petugas.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($petugas as $index => $item)
                        <tr>
                            <td>{{ $petugas->firstItem() + $index }}</td>
                            <td class="fw-semibold text-dark">
                                {{ $item->nama_lengkap }}
                            </td>
                            <td>{{ $item->email }}</td>
                            <td>
                                @if($item->status === 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @elseif($item->status === 'suspended')
                                    <span class="badge bg-warning text-dark">Suspended</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('petugas.edit', $item) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit Akun">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if($item->id !== Auth::id())
                                        <form action="{{ route('petugas.destroy', $item) }}"
                                              method="POST"
                                              class="form-delete"
                                              data-confirm="Yakin ingin menghapus akun petugas {{ $item->nama_lengkap }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Akun">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Data akun petugas tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($petugas->hasPages())
            <div class="mt-3">{{ $petugas->links() }}</div>
        @endif
    </div>
</div>
@endsection