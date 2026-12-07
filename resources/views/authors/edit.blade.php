@extends('layouts.app')

@section('title', 'Edit Penulis')
@section('page-title', 'Edit Penulis Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-warning"></i>Form Edit Penulis</h6>
                <a href="{{ route('authors.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('authors.update', $author) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="nama_penulis" class="form-label fw-medium">
                            Nama Penulis <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control @error('nama_penulis') is-invalid @enderror"
                               id="nama_penulis"
                               name="nama_penulis"
                               value="{{ old('nama_penulis', $author->nama_penulis) }}"
                               maxlength="100"
                               required
                               autofocus>
                        <div class="form-text">Maksimal 100 karakter.</div>
                        @error('nama_penulis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('authors.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Perbarui Penulis
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection