@extends('layouts.app')

@section('title', 'Edit Berkas Digital')
@section('page-title', 'Edit Berkas Digital')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-warning"></i>Form Edit Berkas Digital</h6>
                <a href="{{ route('berkas-digital.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('berkas-digital.update', $berkasDigital) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="book_id" class="form-label fw-medium">Judul Buku Terkait <span class="text-danger">*</span></label>
                        <select class="form-select @error('book_id') is-invalid @enderror" id="book_id" name="book_id" required>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}"
                                    {{ old('book_id', $berkasDigital->book_id) == $book->id ? 'selected' : '' }}>
                                    {{ $book->title }} {{ $book->isbn ? '(ISBN: ' . $book->isbn . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="file" class="form-label fw-medium">Unggah File Baru</label>
                        <input type="file"
                               class="form-control @error('file') is-invalid @enderror"
                               id="file"
                               name="file"
                               accept=".pdf,.epub,.doc,.docx">
                        <div class="form-text">
                            Format saat ini: <strong class="text-uppercase">{{ $berkasDigital->file_format }}</strong>
                            ({{ number_format(((float) $berkasDigital->file_size) / 1024, 0) }} KB).
                        </div>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('berkas-digital.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Perbarui Berkas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection