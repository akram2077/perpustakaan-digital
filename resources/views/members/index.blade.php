@extends('layouts.app')

@section('title', 'Manajemen Anggota')
@section('page-title', 'Manajemen Data Anggota')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <form action="{{ route('members.index') }}" method="GET" class="row g-2 flex-grow-1" style="max-width: 680px;">
            <div class="col-md-6">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari no kartu, nama, email, telepon..."
                       value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status Akun --</option>
                    <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ ($status ?? '') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="suspended" {{ ($status ?? '') === 'suspended' ? 'selected' : '' }}>Ditangguhkan</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-outline-secondary w-100" type="submit" title="Filter">
                    <i class="bi bi-search"></i>
                </button>
                @if(!empty($search) || !empty($status))
                    <a href="{{ route('members.index') }}" class="btn btn-outline-danger" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <a href="{{ route('members.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i>Tambah Anggota
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th style="width: 165px;">No Kartu Anggota</th>
                        <th>Nama &amp; Email</th>
                        <th>No Telepon</th>
                        <th class="text-center" style="width: 135px;">Pinjaman Aktif</th>
                        <th style="width: 125px;">Status Akun</th>
                        <th class="text-end pe-3" style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $index => $member)
                        @php
                            $akunStatus = $member->user->status ?? 'inactive';
                        @endphp
                        <tr>
                            <td class="ps-3">{{ $members->firstItem() + $index }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace">
                                    {{ $member->no_kartu_anggota }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $member->user->nama_lengkap ?? '-' }}</div>
                                <small class="text-muted">{{ $member->user->email ?? '-' }}</small>
                            </td>
                            <td>{{ $member->no_telepon ?: '-' }}</td>
                            <td class="text-center">
                                <span class="badge {{ $member->peminjaman_aktif_count > 0 ? 'bg-warning text-dark' : 'bg-light text-dark border' }}">
                                    {{ $member->peminjaman_aktif_count }} / {{ $member->maksimal_peminjaman }}
                                </span>
                            </td>
                            <td>
                                @if($akunStatus === 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @elseif($akunStatus === 'suspended')
                                    <span class="badge bg-danger">Ditangguhkan</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('members.show', $member) }}"
                                       class="btn btn-sm btn-outline-info"
                                       title="Detail Anggota">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('members.edit', $member) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit Anggota">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('members.destroy', $member) }}"
                                          method="POST"
                                          class="form-delete" data-confirm="Yakin ingin menghapus anggota {{ $member->user->nama_lengkap ?? $member->no_kartu_anggota }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Anggota">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Data anggota tidak ditemukan. Silakan daftarkan anggota baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($members->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $members->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection