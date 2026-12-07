@extends('layouts.app')

@section('title', 'Unggah Berkas Digital')
@section('page-title', 'Unggah Berkas Digital (E-Book)')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-cloud-arrow-up me-2 text-primary"></i>Form Unggah E-Book / Berkas Digital</h6>
                <a href="{{ route('berkas-digital.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <form id="uploadForm" action="{{ route('berkas-digital.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="book_id" class="form-label fw-medium">Judul Buku Terkait <span class="text-danger">*</span></label>
                        <select class="form-select @error('book_id') is-invalid @enderror" id="book_id" name="book_id" required>
                            <option value="">-- Pilih Judul Buku --</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}"
                                    {{ old('book_id', $selectedBookId) == $book->id ? 'selected' : '' }}>
                                    {{ $book->title }} {{ $book->isbn ? '(ISBN: ' . $book->isbn . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="file" class="form-label fw-medium">Pilih File Digital <span class="text-danger">*</span></label>
                        <input type="file"
                               class="form-control @error('file') is-invalid @enderror"
                               id="file"
                               name="file"
                               accept=".pdf,.epub,.doc,.docx"
                               required>
                        <div class="form-text">
                            Format didukung: <strong>PDF, EPUB, DOC, DOCX</strong>. Ukuran maksimal <strong>1 GB</strong>.
                        </div>
                        <div id="fileSizeError" class="text-danger small mt-1 d-none"></div>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('berkas-digital.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" id="btnSubmit" class="btn btn-primary">
                            <i class="bi bi-cloud-arrow-up me-1"></i>Unggah Berkas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const maxSizeBytes = 1024 * 1024 * 1024; // 1 GB
    const fileInput = document.getElementById('file');
    const errorBox = document.getElementById('fileSizeError');
    const submitBtn = document.getElementById('btnSubmit');

    fileInput.addEventListener('change', function () {
        errorBox.classList.add('d-none');
        submitBtn.disabled = false;

        if (this.files.length > 0) {
            const fileSize = this.files[0].size;
            if (fileSize > maxSizeBytes) {
                const sizeGB = (fileSize / (1024 * 1024 * 1024)).toFixed(2);
                errorBox.textContent = `Ukuran file (${sizeGB} GB) melebihi batas maksimal 1 GB.`;
                errorBox.classList.remove('d-none');
                submitBtn.disabled = true;
            }
        }
    });

    document.getElementById('uploadForm').addEventListener('submit', function () {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mengunggah...';
    });
</script>
@endpush