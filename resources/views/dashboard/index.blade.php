@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Perpustakaan')

@section('content')
@if($role === 'anggota')
    <!-- DASHBOARD KHUSUS ANGGOTA -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Halo, {{ auth()->user()->nama_lengkap }}!</h4>
                    <p class="text-muted mb-0">
                        Nomor Kartu Anggota:
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                            {{ $member->no_kartu_anggota ?? 'Belum Terdaftar' }}
                        </span>
                    </p>
                </div>
                <a href="{{ Route::has('katalog.index') ? route('katalog.index') : '#' }}" class="btn btn-primary">
                    <i class="bi bi-search me-2"></i>Jelajahi Katalog Buku
                </a>
            </div>
        </div>
    </div>

    <!-- Kartu Statistik Anggota -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Pinjaman Aktif</div>
                            <h3 class="fw-bold mb-0">{{ $totalPinjamanAktif }} <small class="fs-6 text-muted fw-normal">/ {{ $maksimalPeminjaman }}</small></h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                            <i class="bi bi-book fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Total Riwayat Pinjam</div>
                            <h3 class="fw-bold mb-0">{{ $totalRiwayatPinjaman }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 text-info rounded-3 p-2">
                            <i class="bi bi-clock-history fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Koleksi E-Book</div>
                            <h3 class="fw-bold mb-0">{{ $totalBerkasDigital }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-2">
                            <i class="bi bi-file-earmark-pdf fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Tunggakan Denda</div>
                            <h4 class="fw-bold mb-0 {{ $tunggakanDenda > 0 ? 'text-danger' : 'text-dark' }}">
                                Rp {{ number_format($tunggakanDenda, 0, ',', '.') }}
                            </h4>
                        </div>
                        <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-2">
                            <i class="bi bi-cash-coin fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Pinjaman Aktif Anggota -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0"><i class="bi bi-bookmark-check me-2 text-primary"></i>Peminjaman Aktif Anda</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Kode Transaksi</th>
                            <th>Daftar Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pinjamanAktif as $pinjam)
                            @php
                                $terlambat = now()->startOfDay()->gt($pinjam->tanggal_jatuh_tempo);
                            @endphp
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $pinjam->kode_peminjaman }}</td>
                                <td>
                                    <ul class="mb-0 ps-3 small">
                                        @foreach($pinjam->detailPeminjaman as $detail)
                                            <li>{{ $detail->exemplar->book->title ?? '-' }} <span class="text-muted">({{ $detail->exemplar->copy_code ?? '' }})</span></li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>{{ $pinjam->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td>{{ $pinjam->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                                <td>
                                    @if($terlambat)
                                        <span class="badge bg-danger">Terlambat</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Anda tidak memiliki peminjaman aktif saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@else
    <!-- DASHBOARD ADMIN & PETUGAS -->
    <!-- Baris 1: 4 Kartu Koleksi & Anggota -->
    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Total Judul Buku</div>
                            <h3 class="fw-bold mb-1">{{ number_format($stats['total_buku']) }}</h3>
                            <span class="small text-muted">{{ number_format($stats['berkas_digital']) }} berkas digital</span>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                            <i class="bi bi-book fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Total Anggota</div>
                            <h3 class="fw-bold mb-1">{{ number_format($stats['total_anggota']) }}</h3>
                            <span class="small text-muted">Anggota terdaftar</span>
                        </div>
                        <div class="bg-info bg-opacity-10 text-info rounded-3 p-2">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Total Eksemplar</div>
                            <h3 class="fw-bold mb-1">{{ number_format($stats['total_eksemplar']) }}</h3>
                            <span class="small text-success fw-medium">{{ number_format($stats['buku_tersedia']) }} tersedia</span>
                        </div>
                        <div class="bg-secondary bg-opacity-10 text-secondary rounded-3 p-2">
                            <i class="bi bi-upc-scan fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Buku Tersedia</div>
                            <h3 class="fw-bold text-success mb-1">{{ number_format($stats['buku_tersedia']) }}</h3>
                            <span class="small text-muted">Siap dipinjam</span>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-2">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 2: 4 Kartu Sirkulasi & Denda -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Buku Dipinjam</div>
                            <h3 class="fw-bold text-warning mb-1">{{ number_format($stats['buku_dipinjam']) }}</h3>
                            <span class="small text-muted">Eksemplar keluar</span>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2">
                            <i class="bi bi-journal-arrow-up fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Total Transaksi Pinjam</div>
                            <h3 class="fw-bold mb-1">{{ number_format($stats['total_transaksi']) }}</h3>
                            <span class="small text-primary fw-medium">{{ number_format($stats['transaksi_aktif']) }} sedang aktif</span>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                            <i class="bi bi-arrow-left-right fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Total Pengembalian</div>
                            <h3 class="fw-bold mb-1">{{ number_format($stats['total_pengembalian']) }}</h3>
                            <span class="small text-muted">Transaksi selesai</span>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-2">
                            <i class="bi bi-box-arrow-in-down-left fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Tunggakan Denda</div>
                            <h4 class="fw-bold text-danger mb-1">Rp {{ number_format($stats['tunggakan_denda'], 0, ',', '.') }}</h4>
                            <span class="small text-muted">Total tercatat: Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}</span>
                        </div>
                        <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-2">
                            <i class="bi bi-cash-coin fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 3: Grafik Visualisasi (Chart.js) -->
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Tren Peminjaman &amp; Pengembalian (6 Bulan Terakhir)</h6>
                </div>
                <div class="card-body">
                    <div style="height: 290px;">
                        <canvas id="sirkulasiChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart me-2 text-primary"></i>Status Eksemplar Buku</h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-center">
                    <div style="height: 230px;">
                        <canvas id="eksemplarChart"></canvas>
                    </div>
                    <div class="row text-center mt-3 small">
                        <div class="col-6 mb-1"><span class="badge bg-success">&nbsp;</span> Tersedia: <strong>{{ $statusEksemplar['available'] }}</strong></div>
                        <div class="col-6 mb-1"><span class="badge bg-warning">&nbsp;</span> Dipinjam: <strong>{{ $statusEksemplar['borrowed'] }}</strong></div>
                        <div class="col-6"><span class="badge bg-secondary">&nbsp;</span> Perawatan: <strong>{{ $statusEksemplar['maintenance'] }}</strong></div>
                        <div class="col-6"><span class="badge bg-danger">&nbsp;</span> Hilang: <strong>{{ $statusEksemplar['lost'] }}</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 4: Tabel Transaksi Peminjaman Terbaru -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Transaksi Peminjaman Terbaru</h6>
            @if(Route::has('peminjaman.index'))
                <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Kode</th>
                            <th>Anggota</th>
                            <th>Jumlah Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Petugas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamanTerbaru as $trx)
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $trx->kode_peminjaman }}</td>
                                <td>
                                    <div class="fw-medium">{{ $trx->member->user->nama_lengkap ?? '-' }}</div>
                                    <small class="text-muted">{{ $trx->member->no_kartu_anggota ?? '' }}</small>
                                </td>
                                <td>{{ $trx->detailPeminjaman->count() }} eksemplar</td>
                                <td>{{ $trx->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td>{{ $trx->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                                <td>{{ $trx->petugas->nama_lengkap ?? '-' }}</td>
                                <td>
                                    @if($trx->status === 'aktif')
                                        <span class="badge bg-warning text-dark">Aktif</span>
                                    @else
                                        <span class="badge bg-success">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada data transaksi peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection

@if($role !== 'anggota')
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

@php
    $chartData = [
        'bulanLabels' => $bulanLabels,
        'peminjaman' => $dataPeminjamanBulanan,
        'pengembalian' => $dataPengembalianBulanan,
        'eksemplar' => [
            $statusEksemplar['available'] ?? 0,
            $statusEksemplar['borrowed'] ?? 0,
            $statusEksemplar['maintenance'] ?? 0,
            $statusEksemplar['lost'] ?? 0,
        ],
    ];
@endphp

<script type="application/json" id="dashboard-chart-data">@json($chartData)</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dataEl = document.getElementById('dashboard-chart-data');
        if (!dataEl) return;

        const chartData = JSON.parse(dataEl.textContent);

        // Grafik Batang: Tren Peminjaman & Pengembalian
        const ctxSirkulasi = document.getElementById('sirkulasiChart');
        if (ctxSirkulasi) {
            new Chart(ctxSirkulasi, {
                type: 'bar',
                data: {
                    labels: chartData.bulanLabels,
                    datasets: [
                        {
                            label: 'Peminjaman',
                            data: chartData.peminjaman,
                            backgroundColor: 'rgba(37, 99, 235, 0.85)',
                            borderRadius: 6
                        },
                        {
                            label: 'Pengembalian',
                            data: chartData.pengembalian,
                            backgroundColor: 'rgba(16, 185, 129, 0.85)',
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        // Grafik Donat: Status Eksemplar
        const ctxEksemplar = document.getElementById('eksemplarChart');
        if (ctxEksemplar) {
            new Chart(ctxEksemplar, {
                type: 'doughnut',
                data: {
                    labels: ['Tersedia', 'Dipinjam', 'Perawatan', 'Hilang'],
                    datasets: [{
                        data: chartData.eksemplar,
                        backgroundColor: [
                            '#198754',
                            '#ffc107',
                            '#6c757d',
                            '#dc3545'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
@endif