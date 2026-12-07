@extends('layouts.app')

@section('title', 'Laporan Perpustakaan')
@section('page-title', 'Laporan Sirkulasi & Inventaris')

@section('content')
<!-- Filter Periode & Tombol Cetak -->
<div class="card border-0 shadow-sm mb-4 d-print-none">
    <div class="card-body p-3">
        <form action="{{ route('laporan.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="tanggal_awal" class="form-label fw-medium small">Tanggal Awal</label>
                <input type="date" id="tanggal_awal" name="tanggal_awal" class="form-control" value="{{ $tanggalAwal }}" required>
            </div>
            <div class="col-md-3">
                <label for="tanggal_akhir" class="form-label fw-medium small">Tanggal Akhir</label>
                <input type="date" id="tanggal_akhir" name="tanggal_akhir" class="form-control" value="{{ $tanggalAkhir }}" required>
            </div>
            <div class="col-md-6 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i>Tampilkan Laporan
                </button>
                <button type="button" onclick="window.print()" class="btn btn-outline-dark">
                    <i class="bi bi-printer me-1"></i>Cetak Laporan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan Statistik Periode -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted text-uppercase fw-semibold">Transaksi Peminjaman</small>
                <h3 class="fw-bold text-primary mb-0 mt-1">{{ $peminjamanPeriode->count() }}</h3>
                <small class="text-muted">Periode terpilih</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted text-uppercase fw-semibold">Transaksi Pengembalian</small>
                <h3 class="fw-bold text-success mb-0 mt-1">{{ $pengembalianPeriode->count() }}</h3>
                <small class="text-muted">Periode terpilih</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted text-uppercase fw-semibold">Penerimaan Denda (Lunas)</small>
                <h4 class="fw-bold text-dark mb-0 mt-1">Rp {{ number_format($dendaLunasPeriode, 0, ',', '.') }}</h4>
                <small class="text-danger">Belum lunas: Rp {{ number_format($dendaBelumLunasPeriode, 0, ',', '.') }}</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted text-uppercase fw-semibold">Total Inventaris Koleksi</small>
                <h3 class="fw-bold text-info mb-0 mt-1">{{ $ringkasanInventaris['total_eksemplar'] }}</h3>
                <small class="text-muted">{{ $ringkasanInventaris['total_judul_buku'] }} judul buku</small>
            </div>
        </div>
    </div>
</div>

<!-- Rekapitulasi Inventaris Saat Ini -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-clipboard-data me-2 text-primary"></i>Rekapitulasi Inventaris &amp; Anggota Saat Ini</h6>
    </div>
    <div class="card-body">
        <div class="row text-center g-3">
            <div class="col-6 col-md-2">
                <div class="p-2 border rounded bg-light">
                    <div class="fw-bold fs-5">{{ $ringkasanInventaris['total_judul_buku'] }}</div>
                    <small class="text-muted">Judul Buku</small>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="p-2 border rounded bg-light">
                    <div class="fw-bold fs-5 text-success">{{ $ringkasanInventaris['eksemplar_tersedia'] }}</div>
                    <small class="text-muted">Eksemplar Tersedia</small>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="p-2 border rounded bg-light">
                    <div class="fw-bold fs-5 text-warning">{{ $ringkasanInventaris['eksemplar_dipinjam'] }}</div>
                    <small class="text-muted">Sedang Dipinjam</small>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="p-2 border rounded bg-light">
                    <div class="fw-bold fs-5 text-secondary">{{ $ringkasanInventaris['eksemplar_perawatan'] }}</div>
                    <small class="text-muted">Perawatan</small>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="p-2 border rounded bg-light">
                    <div class="fw-bold fs-5 text-danger">{{ $ringkasanInventaris['eksemplar_hilang'] }}</div>
                    <small class="text-muted">Hilang</small>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="p-2 border rounded bg-light">
                    <div class="fw-bold fs-5 text-primary">{{ $ringkasanInventaris['total_anggota_aktif'] }}</div>
                    <small class="text-muted">Anggota Aktif</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Transaksi Peminjaman pada Periode -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-journal-text me-2 text-primary"></i>
            Rincian Transaksi Peminjaman ({{ \Carbon\Carbon::parse($tanggalAwal)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') }})
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 50px;">No</th>
                        <th>Kode Transaksi</th>
                        <th>Anggota</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th class="text-center">Jumlah Buku</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanPeriode as $i => $trx)
                        <tr>
                            <td class="ps-3">{{ $i + 1 }}</td>
                            <td class="font-monospace">{{ $trx->kode_peminjaman }}</td>
                            <td>{{ $trx->member->user->nama_lengkap ?? '-' }} ({{ $trx->member->no_kartu_anggota ?? '-' }})</td>
                            <td>{{ $trx->tanggal_pinjam?->format('d/m/Y') }}</td>
                            <td>{{ $trx->tanggal_jatuh_tempo?->format('d/m/Y') }}</td>
                            <td class="text-center">{{ $trx->detailPeminjaman->count() }}</td>
                            <td class="text-capitalize">{{ $trx->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-3 text-muted">
                                Tidak ada transaksi peminjaman pada rentang tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection