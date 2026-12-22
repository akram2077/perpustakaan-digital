@extends('layouts.app')

@section('title', 'Tambah Anggota')
@section('page-title', 'Pendaftaran Anggota Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-person-plus me-2 text-primary"></i>Form Tambah Anggota</h6>
                <a href="{{ route('members.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('members.store') }}" method="POST">
                    @csrf

                    <h6 class="fw-bold text-primary text-uppercase small mb-3">1. Informasi Akun Login</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="nama_lengkap" class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('nama_lengkap') is-invalid @enderror"
                                   id="nama_lengkap"
                                   name="nama_lengkap"
                                   value="{{ old('nama_lengkap') }}"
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
                                   value="{{ old('email') }}"
                                   maxlength="100"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="password" class="form-label fw-medium">Kata Sandi <span class="text-danger">*</span></label>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   minlength="6"
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="password_confirmation" class="form-label fw-medium">Konfirmasi Sandi <span class="text-danger">*</span></label>
                            <input type="password"
                                   class="form-control"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   minlength="6"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label fw-medium">Status Akun <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif (Active)</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif (Inactive)</option>
                                <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Ditangguhkan (Suspended)</option>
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
                            <label for="nomor_kartu" class="form-label fw-medium">
                                No Kartu Anggota <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="nomor_kartu"
                                   name="nomor_kartu"
                                   class="form-control bg-light font-monospace fw-semibold text-primary @error('nomor_kartu') is-invalid @enderror"
                                   value="{{ old('nomor_kartu', $noKartuOtomatis ?? $nomorKartu ?? $noKartu ?? '') }}"
                                   readonly
                                   tabindex="-1">
                            <div class="form-text">Dibuat otomatis oleh sistem dan tidak dapat diubah.</div>
                            @error('nomor_kartu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="no_telepon" class="form-label fw-medium">No Telepon / WA</label>
                            <input type="text"
                                   class="form-control @error('no_telepon') is-invalid @enderror"
                                   id="no_telepon"
                                   name="no_telepon"
                                   value="{{ old('no_telepon') }}"
                                   maxlength="20"
                                   placeholder="0812xxxxxxxx">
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
                                   value="{{ old('maksimal_peminjaman', 3) }}"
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
                                      rows="3"
                                      placeholder="Alamat domisili anggota...">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('members.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan Anggota
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection