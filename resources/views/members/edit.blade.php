@extends('layouts.app')

@section('title', 'Edit Anggota')
@section('page-title', 'Edit Data Anggota')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-warning"></i>Form Edit Anggota</h6>
                <a href="{{ route('members.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('members.update', $member) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h6 class="fw-bold text-primary text-uppercase small mb-3">1. Informasi Akun Login</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="nama_lengkap" class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('nama_lengkap') is-invalid @enderror"
                                   id="nama_lengkap"
                                   name="nama_lengkap"
                                   value="{{ old('nama_lengkap', $member->user->nama_lengkap ?? '') }}"
                                   maxlength="100"
                                   required>
                            @error('nama_lengkap')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-medium">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $member->user->email ?? '') }}"
                                   maxlength="100"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="password" class="form-label fw-medium">Kata Sandi Baru</label>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   minlength="6"
                                   placeholder="Kosongkan jika tetap">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="password_confirmation" class="form-label fw-medium">Konfirmasi Sandi Baru</label>
                            <input type="password"
                                   class="form-control"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   minlength="6"
                                   placeholder="Ulangi sandi baru">
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label fw-medium">Status Akun <span class="text-danger">*</span></label>
                            @php $currentStatus = old('status', $member->user->status ?? 'active'); @endphp
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" {{ $currentStatus === 'active' ? 'selected' : '' }}>Aktif (Active)</option>
                                <option value="inactive" {{ $currentStatus === 'inactive' ? 'selected' : '' }}>Tidak Aktif (Inactive)</option>
                                <option value="suspended" {{ $currentStatus === 'suspended' ? 'selected' : '' }}>Ditangguhkan (Suspended)</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold text-primary text-uppercase small mb-3">2. Profil Keanggotaan Perpustakaan</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="no_kartu_anggota" class="form-label fw-medium">No Kartu Anggota <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control font-monospace @error('no_kartu_anggota') is-invalid @enderror"
                                   id="no_kartu_anggota"
                                   name="no_kartu_anggota"
                                   value="{{ old('no_kartu_anggota', $member->no_kartu_anggota) }}"
                                   maxlength="30"
                                   required>
                            @error('no_kartu_anggota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="no_telepon" class="form-label fw-medium">No Telepon / WA</label>
                            <input type="text"
                                   class="form-control @error('no_telepon') is-invalid @enderror"
                                   id="no_telepon"
                                   name="no_telepon"
                                   value="{{ old('no_telepon', $member->no_telepon) }}"
                                   maxlength="20">
                            @error('no_telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="maksimal_peminjaman" class="form-label fw-medium">Maksimal Pinjam <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control @error('maksimal_peminjaman') is-invalid @enderror"
                                   id="maksimal_peminjaman"
                                   name="maksimal_peminjaman"
                                   value="{{ old('maksimal_peminjaman', $member->maksimal_peminjaman) }}"
                                   min="1"
                                   max="20"
                                   required>
                            @error('maksimal_peminjaman')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="alamat" class="form-label fw-medium">Alamat Lengkap</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror"
                                      id="alamat"
                                      name="alamat"
                                      rows="3">{{ old('alamat', $member->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('members.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Perbarui Anggota
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection