@extends('layouts.app')

@section('title', 'Proses Pengembalian Buku')
@section('page-title', 'Proses Pengembalian Buku')

@section('content')
<!-- Langkah 1: Pilih Transaksi Peminjaman Aktif -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-search me-2 text-primary"></i>1. Pilih Transaksi Peminjaman Aktif</h6>
        <a href="{{ route('pengembalian.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('pengembalian.create') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-9">
                <label for="peminjaman_id_select" class="form-label fw-medium">Kode Transaksi / Nama Anggota Peminjam</label>
                <select name="peminjaman_id" id="peminjaman_id_select" class="form-select" required>
                    <option value="">-- Pilih Transaksi Peminjaman yang Masih Aktif --</option>
                    @foreach($activePeminjaman as $trx)
                        <option value="{{ $trx->id }}" {{ ($selectedPeminjaman?->id ?? '') == $trx->id ? 'selected' : '' }}>
                            {{ $trx->kode_peminjaman }} | {{ $trx->member->no_kartu_anggota ?? '-' }} - {{ $trx->member->user->nama_lengkap ?? '-' }} (Jatuh Tempo: {{ $trx->tanggal_jatuh_tempo?->format('d/m/Y') }} | Sisa: {{ $trx->detailPeminjaman->count() }} buku)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-arrow-right-circle me-1"></i>Tampilkan Buku
                </button>
            </div>
        </form>
    </div>
</div>

@if($selectedPeminjaman)
    @php
        $tglJatuhTempoStr = $selectedPeminjaman->tanggal_jatuh_tempo->format('Y-m-d');
    @endphp
    <form action="{{ route('pengembalian.store') }}" method="POST">
        @csrf
        <input type="hidden" name="peminjaman_id" value="{{ $selectedPeminjaman->id }}">

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-check2-square me-2 text-success"></i>2. Detail Pengembalian &amp; Perhitungan Denda</h6>
            </div>
            <div class="card-body p-4">
                <!-- Info Ringkas Peminjam -->
                <div class="row g-3 bg-light rounded p-3 mb-4 border">
                    <div class="col-md-3">
                        <small class="text-muted d-block">Kode Peminjaman</small>
                        <strong class="font-monospace">{{ $selectedPeminjaman->kode_peminjaman }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Peminjam</small>
                        <strong>{{ $selectedPeminjaman->member->user->nama_lengkap ?? '-' }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Tanggal Pinjam</small>
                        <strong>{{ $selectedPeminjaman->tanggal_pinjam->format('d/m/Y') }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Tanggal Jatuh Tempo</small>
                        <strong class="text-danger" id="labelJatuhTempo" data-date="{{ $tglJatuhTempoStr }}">
                            {{ $selectedPeminjaman->tanggal_jatuh_tempo->format('d/m/Y') }}
                        </strong>
                    </div>
                </div>

                <!-- Parameter Tanggal Kembali & Tarif Denda -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="tanggal_kembali" class="form-label fw-medium">Tanggal Pengembalian <span class="text-danger">*</span></label>
                        <input type="date"
                               class="form-control @error('tanggal_kembali') is-invalid @enderror"
                               id="tanggal_kembali"
                               name="tanggal_kembali"
                               value="{{ old('tanggal_kembali', date('Y-m-d')) }}"
                               required>
                        @error('tanggal_kembali')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="tarif_per_hari" class="form-label fw-medium">Tarif Denda Terlambat / Hari (Rp) <span class="text-danger">*</span></label>
                        <input type="number"
                               class="form-control @error('tarif_per_hari') is-invalid @enderror"
                               id="tarif_per_hari"
                               name="tarif_per_hari"
                               value="{{ old('tarif_per_hari', $tarifDendaPerHari) }}"
                               min="0"
                               step="500"
                               required>
                        @error('tarif_per_hari')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Status Keterlambatan</label>
                        <div class="form-control bg-light fw-bold" id="infoKeterlambatan">Menghitung...</div>
                    </div>
                </div>

                @error('items')
                    <div class="alert alert-danger py-2 small">{{ $message }}</div>
                @enderror

                <!-- Daftar Eksemplar yang Belum Dikembalikan -->
                <div class="table-responsive border rounded mb-4">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;" class="text-center">Kembali</th>
                                <th style="width: 145px;">Kode Barcode</th>
                                <th>Judul Buku</th>
                                <th style="width: 155px;">Kondisi Buku</th>
                                <th style="width: 175px;">Denda Rusak/Hilang (Rp)</th>
                                <th style="width: 155px;">Status Bayar Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($selectedPeminjaman->detailPeminjaman as $idx => $detail)
                                <tr>
                                    <td class="text-center">
                                        <input type="hidden" name="items[{{ $idx }}][detail_peminjaman_id]" value="{{ $detail->id }}">
                                        <input class="form-check-input item-check"
                                               type="checkbox"
                                               name="items[{{ $idx }}][selected]"
                                               value="1"
                                               checked>
                                    </td>
                                    <td class="font-monospace fw-semibold">{{ $detail->exemplar->copy_code ?? '-' }}</td>
                                    <td>{{ $detail->exemplar->book->title ?? '-' }}</td>
                                    <td>
                                        <select name="items[{{ $idx }}][kondisi_buku]" class="form-select form-select-sm kondisi-select" data-idx="{{ $idx }}">
                                            <option value="dikembalikan baik" selected>Baik</option>
                                            <option value="dikembalikan rusak">Rusak</option>
                                            <option value="dinyatakan hilang">Hilang</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number"
                                               name="items[{{ $idx }}][denda_kondisi]"
                                               id="denda_kondisi_{{ $idx }}"
                                               class="form-control form-control-sm denda-kondisi-input"
                                               value="0"
                                               min="0"
                                               step="1000"
                                               readonly>
                                    </td>
                                    <td>
                                      <td>
    <select name="items[{{ $idx }}][status_pembayaran]" class="form-select form-select-sm">
        <option value="lunas">Lunas</option>
        <option value="belum_dibayar">Belum Dibayar</option>
    </select>
</td>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Ringkasan Estimasi Total Denda -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center bg-light p-3 rounded border mb-4">
                    <div>
                        <span class="text-muted">Estimasi Total Denda Keseluruhan:</span>
                        <h4 class="fw-bold text-danger mb-0" id="estimasiTotalDenda">Rp 0</h4>
                    </div>
                    <div class="text-muted small mt-2 mt-md-0">
                        *Denda keterlambatan = Hari terlambat &times; Tarif per hari &times; Jumlah buku dipilih.
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('pengembalian.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check2-circle me-1"></i>Simpan Pengembalian Buku
                    </button>
                </div>
            </div>
        </div>
    </form>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const labelJatuhTempo = document.getElementById('labelJatuhTempo');
        if (!labelJatuhTempo) return;

        const jatuhTempoStr = labelJatuhTempo.getAttribute('data-date');
        const tglKembaliInput = document.getElementById('tanggal_kembali');
        const tarifInput = document.getElementById('tarif_per_hari');
        const infoKeterlambatan = document.getElementById('infoKeterlambatan');
        const estimasiTotalEl = document.getElementById('estimasiTotalDenda');
        const itemChecks = document.querySelectorAll('.item-check');
        const kondisiSelects = document.querySelectorAll('.kondisi-select');
        const dendaKondisiInputs = document.querySelectorAll('.denda-kondisi-input');

        kondisiSelects.forEach(function (select) {
            select.addEventListener('change', function () {
                const idx = this.getAttribute('data-idx');
                const input = document.getElementById('denda_kondisi_' + idx);
                if (this.value === 'baik') {
                    input.value = 0;
                    input.setAttribute('readonly', true);
                } else {
                    input.removeAttribute('readonly');
                    if (parseFloat(input.value) === 0) {
                        input.value = this.value === 'hilang' ? 50000 : 15000;
                    }
                }
                hitungTotalDenda();
            });
        });

        function hitungTotalDenda() {
            const jt = new Date(jatuhTempoStr + 'T00:00:00');
            const tk = new Date(tglKembaliInput.value + 'T00:00:00');
            const tarif = parseFloat(tarifInput.value) || 0;

            let hariTerlambat = 0;
            if (!isNaN(tk.getTime()) && tk > jt) {
                const diffTime = tk - jt;
                hariTerlambat = Math.floor(diffTime / (1000 * 60 * 60 * 24));
            }

            if (hariTerlambat > 0) {
                infoKeterlambatan.innerHTML = '<span class="text-danger">Terlambat ' + hariTerlambat + ' hari</span>';
            } else {
                infoKeterlambatan.innerHTML = '<span class="text-success">Tepat Waktu (0 hari)</span>';
            }

            let totalDenda = 0;
            itemChecks.forEach(function (cb, idx) {
                if (cb.checked) {
                    const dendaTelat = hariTerlambat * tarif;
                    const dendaKondisi = parseFloat(dendaKondisiInputs[idx].value) || 0;
                    totalDenda += (dendaTelat + dendaKondisi);
                }
            });

            estimasiTotalEl.textContent = 'Rp ' + totalDenda.toLocaleString('id-ID');
        }

        tglKembaliInput.addEventListener('change', hitungTotalDenda);
        tarifInput.addEventListener('input', hitungTotalDenda);
        itemChecks.forEach(cb => cb.addEventListener('change', hitungTotalDenda));
        dendaKondisiInputs.forEach(inp => inp.addEventListener('input', hitungTotalDenda));

        hitungTotalDenda();
    });
</script>
@endpush