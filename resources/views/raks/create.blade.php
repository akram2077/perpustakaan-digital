@extends('layouts.app')

@section('title', 'Tambah Rak Buku')
@section('page-icon', 'bi-bookshelf')
@section('page-title', 'Tambah Rak Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-primary"></i>Form Tambah Rak Buku</h6>
                <a href="{{ route('raks.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('raks.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label for="kode_rak" class="form-label fw-medium">
                                Kode Rak <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="kode_rak"
                                   name="kode_rak"
                                   class="form-control bg-light fw-semibold text-primary"
                                   value="{{ $nextKodeRak ?? \App\Models\RakBook::generateNextCode() }}"
                                   readonly>
                            <div class="form-text">Otomatis &amp; tidak dapat diubah.</div>
                        </div>

                        <div class="col-md-7">
                            <label for="nama_rak" class="form-label fw-medium">
                                Nama Rak <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('nama_rak') is-invalid @enderror"
                                   id="nama_rak"
                                   name="nama_rak"
                                   value="{{ old('nama_rak') }}"
                                   maxlength="100"
                                   placeholder="Contoh: Rak Komputer & Teknologi"
                                   required>
                            @error('nama_rak')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="lokasi" class="form-label fw-medium">Lokasi Fisik</label>
                        <input type="text"
                               class="form-control @error('lokasi') is-invalid @enderror"
                               id="lokasi"
                               name="lokasi"
                               value="{{ old('lokasi') }}"
                               maxlength="100"
                               placeholder="Contoh: Lantai 2 - Ruang Utama">
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="keterangan" class="form-label fw-medium">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                  id="keterangan"
                                  name="keterangan"
                                  rows="3"
                                  placeholder="Catatan tambahan mengenai jenis koleksi pada rak ini (opsional)">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('raks.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan Rak
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection