@extends('layouts.app')

@section('title', 'Tambah Eksemplar (Bulk Insert)')
@section('page-title', 'Tambah Eksemplar Buku Massal')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-layers-half me-2 text-primary"></i>Form Bulk Insert Eksemplar Buku
                </h6>
                <a href="{{ route('exemplars.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('exemplars.store') }}" method="POST">
                    @csrf

                    <!-- Pilih Buku -->
                    <div class="mb-3">
                        <label for="book_id" class="form-label fw-medium">Judul Buku <span class="text-danger">*</span></label>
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

                    <div class="row g-3 mb-3">
                        <!-- Jumlah Eksemplar -->
                        <div class="col-md-6">
                            <label for="jumlah" class="form-label fw-medium">Jumlah Eksemplar <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control @error('jumlah') is-invalid @enderror"
                                   id="jumlah"
                                   name="jumlah"
                                   value="{{ old('jumlah', 5) }}"
                                   min="1"
                                   max="500"
                                   required>
                            <div class="form-text">Masukkan jumlah kopi fisik (maksimal 500 sekaligus).</div>
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Lokasi Rak -->
                        <div class="col-md-6">
                            <label for="rak_id" class="form-label fw-medium">Lokasi Rak Penyimpanan</label>
                            <select class="form-select @error('rak_id') is-invalid @enderror" id="rak_id" name="rak_id">
                                <option value="">-- Pilih Rak (Opsional) --</option>
                                @foreach($raks as $rak)
                                    <option value="{{ $rak->id }}" {{ old('rak_id') == $rak->id ? 'selected' : '' }}>
                                        {{ $rak->nama_rak }} {{ $rak->kode_rak ? '(' . $rak->kode_rak . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('rak_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Pengaturan Penomoran Kode Otomatis -->
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        <div class="small fw-bold text-dark mb-2">
                            <i class="bi bi-upc-scan me-1 text-primary"></i>Format Kode Eksemplar Otomatis
                        </div>
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label for="prefix_kode" class="form-label small fw-medium">Awalan Kode (Prefix) <span class="text-danger">*</span></label>
                                <input type="text"
                                       class="form-control form-control-sm @error('prefix_kode') is-invalid @enderror"
                                       id="prefix_kode"
                                       name="prefix_kode"
                                       value="{{ old('prefix_kode', 'EKS') }}"
                                       placeholder="Contoh: EKS atau BK-2026"
                                       required>
                            </div>
                            <div class="col-md-4">
                                <label for="nomor_mulai" class="form-label small fw-medium">Nomor Urut Awal <span class="text-danger">*</span></label>
                                <input type="number"
                                       class="form-control form-control-sm @error('nomor_mulai') is-invalid @enderror"
                                       id="nomor_mulai"
                                       name="nomor_mulai"
                                       value="{{ old('nomor_mulai', $defaultStartNumber) }}"
                                       min="1"
                                       required>
                            </div>
                            <div class="col-md-3">
                                <label for="digit_angka" class="form-label small fw-medium">Panjang Digit</label>
                                <select class="form-select form-select-sm" id="digit_angka" name="digit_angka">
                                    <option value="3" {{ old('digit_angka') == 3 ? 'selected' : '' }}>3 Digit (001)</option>
                                    <option value="4" {{ old('digit_angka', 4) == 4 ? 'selected' : '' }}>4 Digit (0001)</option>
                                    <option value="5" {{ old('digit_angka') == 5 ? 'selected' : '' }}>5 Digit (00001)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Kotak Live Preview -->
                        <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <span class="small text-muted">Pratinjau Kode yang Dibuat:</span>
                            <span id="previewKode" class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 font-monospace">
                                EKS-0001 s/d EKS-0005
                            </span>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <!-- Status Awal -->
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-medium">Status Awal <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="available" {{ old('status', 'available') === 'available' ? 'selected' : '' }}>Tersedia (Available)</option>
                                <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>Perawatan (Maintenance)</option>
                            </select>
                        </div>

                        <!-- Kondisi Fisik -->
                        <div class="col-md-6">
                            <label for="kondisi" class="form-label fw-medium">Kondisi Fisik</label>
                            <select class="form-select @error('kondisi') is-invalid @enderror" id="kondisi" name="kondisi">
                                <option value="baik" {{ old('kondisi', 'baik') === 'baik' ? 'selected' : '' }}>Baik / Baru</option>
                                <option value="rusak_ringan" {{ old('kondisi') === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('exemplars.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>Simpan Semua Eksemplar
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
    function updateKodePreview() {
        const prefix = (document.getElementById('prefix_kode').value || 'EKS').trim();
        const start  = parseInt(document.getElementById('nomor_mulai').value) || 1;
        const jumlah = parseInt(document.getElementById('jumlah').value) || 1;
        const digit  = parseInt(document.getElementById('digit_angka').value) || 4;

        const pad = (num) => String(num).padStart(digit, '0');
        const awal  = `${prefix}-${pad(start)}`;
        const akhir = `${prefix}-${pad(start + Math.max(1, jumlah) - 1)}`;

        const previewEl = document.getElementById('previewKode');
        previewEl.textContent = jumlah === 1
            ? `${awal} (1 eksemplar)`
            : `${awal}  s/d  ${akhir} (${jumlah} eksemplar)`;
    }

    ['prefix_kode', 'nomor_mulai', 'jumlah', 'digit_angka'].forEach(id => {
        document.getElementById(id).addEventListener('input', updateKodePreview);
        document.getElementById(id).addEventListener('change', updateKodePreview);
    });

    document.addEventListener('DOMContentLoaded', updateKodePreview);
</script>
@endpush