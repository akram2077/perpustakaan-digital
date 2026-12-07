@extends('layouts.app')

@section('title', 'Buat Peminjaman Baru')
@section('page-title', 'Transaksi Peminjaman Buku Baru')

@section('content')
<form action="{{ route('peminjaman.store') }}" method="POST">
    @csrf

    <div class="row g-4">
        <!-- Kolom Kiri: Informasi Transaksi & Anggota -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-receipt me-2 text-primary"></i>1. Data Transaksi &amp; Peminjam</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="kode_peminjaman" class="form-label fw-medium">Kode Peminjaman <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control font-monospace bg-light @error('kode_peminjaman') is-invalid @enderror"
                               id="kode_peminjaman"
                               name="kode_peminjaman"
                               value="{{ old('kode_peminjaman', $kodePeminjaman) }}"
                               readonly
                               required>
                        @error('kode_peminjaman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="member_id" class="form-label fw-medium">Pilih Anggota <span class="text-danger">*</span></label>
                        <select class="form-select @error('member_id') is-invalid @enderror" id="member_id" name="member_id" required>
                            <option value="">-- Pilih Anggota Aktif --</option>
                            @foreach($members as $member)
                                @php
                                    $sisaKuota = max(0, ($member->maksimal_peminjaman ?? 3) - $member->buku_dipinjam_count);
                                @endphp
                                <option value="{{ $member->id }}"
                                        data-kuota="{{ $sisaKuota }}"
                                        data-maks="{{ $member->maksimal_peminjaman }}"
                                        data-aktif="{{ $member->buku_dipinjam_count }}"
                                        {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->no_kartu_anggota }} - {{ $member->user->nama_lengkap ?? '-' }} (Sisa kuota: {{ $sisaKuota }})
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text" id="infoKuotaAnggota">Pilih anggota untuk melihat sisa kuota peminjaman.</div>
                        @error('member_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="tanggal_pinjam" class="form-label fw-medium">Tanggal Pinjam <span class="text-danger">*</span></label>
                            <input type="date"
                                   class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                   id="tanggal_pinjam"
                                   name="tanggal_pinjam"
                                   value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                                   required>
                            @error('tanggal_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="tanggal_jatuh_tempo" class="form-label fw-medium">Jatuh Tempo <span class="text-danger">*</span></label>
                            <input type="date"
                                   class="form-control @error('tanggal_jatuh_tempo') is-invalid @enderror"
                                   id="tanggal_jatuh_tempo"
                                   name="tanggal_jatuh_tempo"
                                   value="{{ old('tanggal_jatuh_tempo', date('Y-m-d', strtotime('+7 days'))) }}"
                                   required>
                            @error('tanggal_jatuh_tempo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="alert alert-light border small text-muted mb-0">
                        <i class="bi bi-person-badge me-1"></i>
                        Petugas pencatat: <strong>{{ auth()->user()->nama_lengkap }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Pemilihan Eksemplar Buku Tersedia -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-upc-scan me-2 text-primary"></i>2. Pilih Eksemplar Buku Tersedia</h6>
                    <span class="badge bg-primary" id="counterDipilih">0 dipilih</span>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <input type="text"
                               id="filterEksemplarInput"
                               class="form-control"
                               placeholder="Ketik kode eksemplar atau judul buku untuk menyaring daftar...">
                    </div>

                    @error('exemplar_ids')
                        <div class="alert alert-danger py-2 small">{{ $message }}</div>
                    @enderror

                    <div class="table-responsive border rounded" style="max-height: 360px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0" id="tabelEksemplarTersedia">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th style="width: 45px;" class="text-center">Pilih</th>
                                    <th style="width: 145px;">Kode Barcode</th>
                                    <th>Judul Buku</th>
                                    <th>Rak</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($availableExemplars as $ex)
                                    <tr class="exemplar-row">
                                        <td class="text-center">
                                            <input class="form-check-input exemplar-checkbox"
                                                   type="checkbox"
                                                   name="exemplar_ids[]"
                                                   value="{{ $ex->id }}"
                                                   id="ex_{{ $ex->id }}"
                                                   {{ in_array($ex->id, old('exemplar_ids', [])) ? 'checked' : '' }}>
                                        </td>
                                        <td>
                                            <label for="ex_{{ $ex->id }}" class="font-monospace fw-semibold mb-0" style="cursor: pointer;">
                                                {{ $ex->copy_code }}
                                            </label>
                                        </td>
                                        <td>
                                            <label for="ex_{{ $ex->id }}" class="fw-medium text-dark mb-0 d-block" style="cursor: pointer;">
                                                {{ $ex->book->title ?? '-' }}
                                            </label>
                                            <small class="text-muted">Kondisi: {{ $ex->book_condition ?: 'Baik' }}</small>
                                        </td>
                                        <td class="small text-muted">
                                            {{ $ex->rak ? $ex->rak->kode_rak : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            Tidak ada eksemplar buku dengan status <strong>Tersedia (available)</strong> saat ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary" {{ $availableExemplars->isEmpty() ? 'disabled' : '' }}>
                            <i class="bi bi-check2-circle me-1"></i>Simpan Transaksi Peminjaman
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterInput = document.getElementById('filterEksemplarInput');
        const rows = document.querySelectorAll('.exemplar-row');
        const checkboxes = document.querySelectorAll('.exemplar-checkbox');
        const counterBadge = document.getElementById('counterDipilih');
        const memberSelect = document.getElementById('member_id');
        const infoKuota = document.getElementById('infoKuotaAnggota');

        // Filter baris eksemplar secara real-time
        if (filterInput) {
            filterInput.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();
                rows.forEach(function (row) {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(keyword) ? '' : 'none';
                });
            });
        }

        // Hitung jumlah checkbox eksemplar yang dipilih
        function updateCounter() {
            const totalChecked = document.querySelectorAll('.exemplar-checkbox:checked').length;
            counterBadge.textContent = totalChecked + ' dipilih';
        }

        checkboxes.forEach(function (cb) {
            cb.addEventListener('change', updateCounter);
        });
        updateCounter();

        // Tampilkan informasi sisa kuota saat anggota dipilih
        function updateMemberQuotaInfo() {
            const selected = memberSelect.options[memberSelect.selectedIndex];
            if (selected && selected.value) {
                const kuota = selected.getAttribute('data-kuota');
                const maks = selected.getAttribute('data-maks');
                const aktif = selected.getAttribute('data-aktif');
                infoKuota.innerHTML = 'Sedang meminjam: <strong>' + aktif + '</strong> dari maksimal <strong>' + maks + '</strong> buku. Sisa kuota: <strong class="text-primary">' + kuota + ' buku</strong>.';
            } else {
                infoKuota.textContent = 'Pilih anggota untuk melihat sisa kuota peminjaman.';
            }
        }

        if (memberSelect) {
            memberSelect.addEventListener('change', updateMemberQuotaInfo);
            updateMemberQuotaInfo();
        }
    });
</script>
@endpush