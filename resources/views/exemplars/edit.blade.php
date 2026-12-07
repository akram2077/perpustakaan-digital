@extends('layouts.app')

@section('title', 'Edit Eksemplar Buku')
@section('page-title', 'Edit Eksemplar Fisik Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-warning"></i>Form Edit Eksemplar Buku</h6>
                <a href="{{ route('exemplars.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('exemplars.update', $exemplar) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="book_id" class="form-label fw-medium">Judul Buku <span class="text-danger">*</span></label>
                        <select class="form-select @error('book_id') is-invalid @enderror" id="book_id" name="book_id" required>
                            <option value="">-- Pilih Judul Buku --</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}"
                                    {{ old('book_id', $exemplar->book_id) == $book->id ? 'selected' : '' }}>
                                    {{ $book->title }} {{ $book->isbn ? '(ISBN: ' . $book->isbn . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="copy_code" class="form-label fw-medium">
                                Kode Eksemplar / Barcode <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control font-monospace @error('copy_code') is-invalid @enderror"
                                   id="copy_code"
                                   name="copy_code"
                                   value="{{ old('copy_code', $exemplar->copy_code) }}"
                                   maxlength="50"
                                   required>
                            @error('copy_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="rak_id" class="form-label fw-medium">Penempatan Rak Buku</label>
                            <select class="form-select @error('rak_id') is-invalid @enderror" id="rak_id" name="rak_id">
                                <option value="">-- Belum Ditempatkan --</option>
                                @foreach($raks as $rak)
                                    <option value="{{ $rak->id }}"
                                        {{ old('rak_id', $exemplar->rak_id) == $rak->id ? 'selected' : '' }}>
                                        {{ $rak->kode_rak }} - {{ $rak->nama_rak }}
                                    </option>
                                @endforeach
                            </select>
                            @error('rak_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-medium">Status Eksemplar <span class="text-danger">*</span></label>
                            @if($exemplar->status === 'borrowed')
                                <input type="hidden" name="status" value="borrowed">
                                <input type="text" class="form-control bg-light" value="Dipinjam (Terkunci oleh Transaksi)" disabled>
                                <div class="form-text text-warning">Status hanya berubah melalui proses pengembalian.</div>
                            @else
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="available" {{ old('status', $exemplar->status) === 'available' ? 'selected' : '' }}>Tersedia (Available)</option>
                                    <option value="maintenance" {{ old('status', $exemplar->status) === 'maintenance' ? 'selected' : '' }}>Perawatan (Maintenance)</option>
                                    <option value="lost" {{ old('status', $exemplar->status) === 'lost' ? 'selected' : '' }}>Hilang (Lost)</option>
                                </select>
                            @endif
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="book_condition" class="form-label fw-medium">Kondisi Fisik Buku</label>
                            <input type="text"
                                   class="form-control @error('book_condition') is-invalid @enderror"
                                   id="book_condition"
                                   name="book_condition"
                                   value="{{ old('book_condition', $exemplar->book_condition) }}"
                                   maxlength="50">
                            @error('book_condition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('exemplars.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Perbarui Eksemplar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection