@extends('layouts.app')

@section('title', 'Transaksi Peminjaman Buku Baru')
@section('page-icon', 'bi-journal-plus')
@section('page-title', 'Transaksi Peminjaman Buku Baru')

@section('content')
@php
    // Kelompokkan eksemplar tersedia berdasarkan buku
    $groupedBooks = $availableExemplars->groupBy('book_id');
@endphp

<form action="{{ route('peminjaman.store') }}" method="POST" novalidate>
    @csrf

    <div class="row g-4 align-items-stretch">
        <!-- Kolom Kiri: Data Transaksi & Peminjam -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-receipt me-2 text-primary"></i>1. Data Transaksi &amp; Peminjam
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="kode_peminjaman" class="form-label fw-semibold">
                            Kode Peminjaman <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="kode_peminjaman"
                               name="kode_peminjaman"
                               class="form-control bg-light font-monospace @error('kode_peminjaman') is-invalid @enderror"
                               value="{{ old('kode_peminjaman', $kodePeminjaman ?? '') }}"
                               readonly>
                        @error('kode_peminjaman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="member_id" class="form-label fw-semibold">
                            Pilih Anggota <span class="text-danger">*</span>
                        </label>
                        <select name="member_id"
                                id="member_id"
                                class="form-select @error('member_id') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Anggota Aktif --</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}"
                                        data-dipinjam="{{ $member->buku_dipinjam_count ?? 0 }}"
                                        {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->no_kartu_anggota }} - {{ $member->user->nama_lengkap ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text" id="infoKuotaAnggota">
                            Pilih anggota untuk melihat sisa kuota peminjaman.
                        </div>
                        @error('member_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="tanggal_pinjam" class="form-label fw-semibold">
                                Tanggal Pinjam <span class="text-danger">*</span>
                            </label>
                            <input type="date"
                                   id="tanggal_pinjam"
                                   name="tanggal_pinjam"
                                   class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                   value="{{ old('tanggal_pinjam', now()->toDateString()) }}"
                                   required>
                            @error('tanggal_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal_jatuh_tempo" class="form-label fw-semibold">
                                Jatuh Tempo <span class="text-danger">*</span>
                            </label>
                            <input type="date"
                                   id="tanggal_jatuh_tempo"
                                   name="tanggal_jatuh_tempo"
                                   class="form-control @error('tanggal_jatuh_tempo') is-invalid @enderror"
                                   value="{{ old('tanggal_jatuh_tempo', now()->addDays(7)->toDateString()) }}"
                                   required>
                            @error('tanggal_jatuh_tempo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="border rounded bg-light px-3 py-2 small text-muted">
                        <i class="bi bi-person-badge me-1"></i>
                        Petugas pencatat: <strong class="text-dark">{{ Auth::user()->nama_lengkap ?? '-' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Pilih Eksemplar Buku Tersedia (Accordion) -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-upc-scan me-2 text-primary"></i>2. Pilih Eksemplar Buku Tersedia
                    </h6>
                    <span class="badge bg-primary" id="badgeSelectedCount">0 dipilih</span>
                </div>

                <div class="card-body">
                    <!-- Pencarian Judul atau Kode Barcode -->
                    <div class="input-group mb-3">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text"
                               id="searchBookOrCode"
                               class="form-control border-start-0"
                               placeholder="Ketik judul buku atau kode eksemplar untuk menyaring...">
                    </div>

                    @error('exemplar_ids')
                        <div class="alert alert-danger py-2 small mb-3">{{ $message }}</div>
                    @enderror

                    <!-- Daftar Buku (Accordion) -->
                    <div style="max-height: 400px; overflow-y: auto;" class="pe-1">
                        @if($groupedBooks->isEmpty())
                            <div class="text-center text-muted py-5 border rounded bg-light">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Tidak ada eksemplar buku yang sedang tersedia.
                            </div>
                        @else
                            <div class="accordion" id="accordionBukuPeminjaman">
                                @foreach($groupedBooks as $bookId => $items)
                                    @php
                                        $book = $items->first()->book;
                                        $bookTitle = $book->title ?? 'Judul Tidak Diketahui';
                                        $codesString = $items->pluck('copy_code')->join(' ');
                                    @endphp

                                    <div class="accordion-item book-group-item mb-2 border rounded overflow-hidden"
                                         data-book-title="{{ strtolower($bookTitle) }}"
                                         data-codes="{{ strtolower($codesString) }}">
                                        <h2 class="accordion-header" id="headingBook{{ $bookId }}">
                                            <button class="accordion-button collapsed py-3 bg-white shadow-none"
                                                    type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#collapseBook{{ $bookId }}"
                                                    aria-expanded="false"
                                                    aria-controls="collapseBook{{ $bookId }}">
                                                <div class="d-flex justify-content-between align-items-center w-100 pe-3 gap-2">
                                                    <div class="fw-semibold text-dark">
                                                        <i class="bi bi-book me-2 text-primary"></i>{{ $bookTitle }}
                                                    </div>
                                                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle book-picked-badge d-none"
                                                              id="pickedBook{{ $bookId }}">0 dipilih</span>
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                            {{ $items->count() }} tersedia
                                                        </span>
                                                    </div>
                                                </div>
                                            </button>
                                        </h2>

                                        <div id="collapseBook{{ $bookId }}"
                                             class="accordion-collapse collapse"
                                             aria-labelledby="headingBook{{ $bookId }}"
                                             data-bs-parent="#accordionBukuPeminjaman">
                                            <div class="accordion-body p-0 border-top">
                                                <table class="table table-sm table-hover align-middle mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th class="ps-3" style="width: 50px;">Pilih</th>
                                                            <th>Kode Barcode</th>
                                                            <th>Kondisi</th>
                                                            <th>Rak</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($items as $exemplar)
                                                            <tr class="exemplar-row"
                                                                data-code="{{ strtolower($exemplar->copy_code ?? '') }}"
                                                                data-title="{{ strtolower($bookTitle) }}">
                                                                <td class="ps-3">
                                                                    <input type="checkbox"
                                                                           name="exemplar_ids[]"
                                                                           value="{{ $exemplar->id }}"
                                                                           class="form-check-input check-exemplar"
                                                                           data-book-id="{{ $bookId }}"
                                                                           {{ in_array($exemplar->id, old('exemplar_ids', [])) ? 'checked' : '' }}>
                                                                </td>
                                                                <td class="font-monospace fw-semibold">
                                                                    {{ $exemplar->copy_code }}
                                                                </td>
                                                                <td>
                                                                    <small class="text-muted">{{ $exemplar->book_condition ?? 'Baik' }}</small>
                                                                </td>
                                                                <td>
                                                                    <small class="text-muted">
                                                                        {{ $exemplar->rak->kode_rak ?? '-' }}
                                                                    </small>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div id="noSearchResult" class="text-center text-muted py-4 border rounded bg-light d-none">
                                Buku atau kode eksemplar tidak ditemukan.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-3">
        <a href="{{ route('peminjaman.index') }}" class="btn btn-light border">Batal</a>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle me-1"></i>Simpan Transaksi Peminjaman
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchBookOrCode');
    const badgeTotal = document.getElementById('badgeSelectedCount');
    const bookGroups = Array.from(document.querySelectorAll('.book-group-item'));
    const noResult = document.getElementById('noSearchResult');
    const memberSelect = document.getElementById('member_id');
    const infoKuota = document.getElementById('infoKuotaAnggota');

    // Info kuota anggota saat dropdown diubah
    if (memberSelect && infoKuota) {
        function updateMemberInfo() {
            const selected = memberSelect.options[memberSelect.selectedIndex];
            if (!selected || !selected.value) {
                infoKuota.textContent = 'Pilih anggota untuk melihat sisa kuota peminjaman.';
                return;
            }
            const dipinjam = parseInt(selected.dataset.dipinjam || '0', 10);
            infoKuota.innerHTML = 'Buku yang sedang dipinjam saat ini: <strong>' + dipinjam + '</strong> eksemplar.';
        }

        memberSelect.addEventListener('change', updateMemberInfo);
        updateMemberInfo();
    }

    function updateSelectedCounters() {
        const allChecked = document.querySelectorAll('.check-exemplar:checked');
        if (badgeTotal) {
            badgeTotal.textContent = allChecked.length + ' dipilih';
        }

        bookGroups.forEach(group => {
            const checkedInGroup = group.querySelectorAll('.check-exemplar:checked').length;
            const pickedBadge = group.querySelector('.book-picked-badge');
            if (pickedBadge) {
                pickedBadge.textContent = checkedInGroup + ' dipilih';
                pickedBadge.classList.toggle('d-none', checkedInGroup === 0);
            }
        });
    }

    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('check-exemplar')) {
            updateSelectedCounters();
        }
    });

    // Filter berdasarkan judul buku atau kode eksemplar
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            let visibleCount = 0;

            bookGroups.forEach(group => {
                const title = group.dataset.bookTitle || '';
                const codes = group.dataset.codes || '';
                const matchBook = title.includes(keyword);
                const matchCode = codes.includes(keyword);
                const showGroup = keyword === '' || matchBook || matchCode;

                group.classList.toggle('d-none', !showGroup);
                if (showGroup) visibleCount++;

                const rows = group.querySelectorAll('.exemplar-row');
                rows.forEach(row => {
                    const rowCode = row.dataset.code || '';
                    const rowShow = keyword === '' || matchBook || rowCode.includes(keyword);
                    row.classList.toggle('d-none', !rowShow);
                });

                const collapseEl = group.querySelector('.accordion-collapse');
                if (collapseEl && typeof bootstrap !== 'undefined') {
                    if (keyword !== '' && matchCode && !matchBook) {
                        bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false }).show();
                    } else if (keyword === '') {
                        bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false }).hide();
                    }
                }
            });

            if (noResult) {
                noResult.classList.toggle('d-none', visibleCount > 0);
            }
        });
    }

    updateSelectedCounters();
});
</script>
@endsection