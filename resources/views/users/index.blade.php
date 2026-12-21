@extends('layouts.app')

@section('title', 'Kelola Akun Admin & Petugas')
@section('page-icon', 'bi-shield-lock')
@section('page-title', 'Kelola Akun Admin & Petugas')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-shield-lock me-2 text-primary"></i>Daftar Akun Pengelola</h6>
        <a href="{{ route('users.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Petugas
        </a>
    </div>

    <div class="card-body">
        <form action="{{ route('users.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       value="{{ $search }}"
                       placeholder="Cari nama atau email...">
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">-- Semua Peran --</option>
                    <option value="admin" {{ $roleFilter === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="petugas" {{ $roleFilter === 'petugas' ? 'selected' : '' }}>Petugas</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if($search || $roleFilter)
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                        <th>Peran</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $item)
                        @php
                            $isAdminRow = ($item->role->name_role ?? '') === 'admin';
                        @endphp
                        <tr>
                            <td>{{ $users->firstItem() + $index }}</td>
                            <td class="fw-semibold text-dark">
                                {{ $item->nama_lengkap }}
                                @if($item->id === Auth::id())
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1">Akun Anda</span>
                                @endif
                            </td>
                            <td>{{ $item->email }}</td>
                            <td>
                                @if($isAdminRow)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle text-uppercase">Admin</span>
                                @else
                                    <span class="badge bg-info-subtle text-info border border-info-subtle text-uppercase">Petugas</span>
                                @endif
                            </td>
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
                                    <a href="{{ route('users.edit', $item) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit Akun">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if(!$isAdminRow && $item->id !== Auth::id())
                                        <form action="{{ route('users.destroy', $item) }}"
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
                            <td colspan="6" class="text-center py-4 text-muted">Data akun tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="mt-3">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection 