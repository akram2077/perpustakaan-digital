@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna & Hak Akses')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <form action="{{ route('users.index') }}" method="GET" class="row g-2 flex-grow-1" style="max-width: 780px;">
            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama lengkap atau email..."
                       value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-3">
                <select name="role_id" class="form-select">
                    <option value="">-- Semua Role --</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}" {{ ($roleId ?? '') == $r->id ? 'selected' : '' }}>
                            {{ ucfirst($r->name_role) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">-- Status --</option>
                    <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ ($status ?? '') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="suspended" {{ ($status ?? '') === 'suspended' ? 'selected' : '' }}>Ditangguhkan</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-outline-secondary w-100" type="submit" title="Filter">
                    <i class="bi bi-search"></i>
                </button>
                @if(!empty($search) || !empty($roleId) || !empty($status))
                    <a href="{{ route('users.index') }}" class="btn btn-outline-danger" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i>Tambah Pengguna
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th style="width: 135px;">Role</th>
                        <th style="width: 155px;">No Kartu Anggota</th>
                        <th style="width: 130px;">Status</th>
                        <th class="text-end pe-3" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        @php
                            $roleName = $user->role->name_role ?? '-';
                        @endphp
                        <tr>
                            <td class="ps-3">{{ $users->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-semibold text-dark">
                                    {{ $user->nama_lengkap }}
                                    @if(auth()->id() === $user->id)
                                        <span class="badge bg-info-subtle text-info border border-info-subtle ms-1">Anda</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($roleName === 'admin')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle text-uppercase">Admin</span>
                                @elseif($roleName === 'petugas')
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle text-uppercase">Petugas</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border text-uppercase">Anggota</span>
                                @endif
                            </td>
                            <td>
                                @if($user->member)
                                    <span class="font-monospace small">{{ $user->member->no_kartu_anggota }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @if($user->status === 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @elseif($user->status === 'suspended')
                                    <span class="badge bg-danger">Ditangguhkan</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('users.edit', $user) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit Pengguna">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('users.destroy', $user) }}"
                                              method="POST"
                                              class="form-delete" data-confirm="Yakin ingin menghapus pengguna {{ $user->nama_lengkap }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Pengguna">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Akun sedang aktif">
                                            <i class="bi bi-lock"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Data pengguna tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($users->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection