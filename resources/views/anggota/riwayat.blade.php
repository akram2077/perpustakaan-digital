@extends('layouts.member')

@section('title', 'Riwayat Peminjaman Saya')

@section('content')
<div class="container py-4">
    <div class="p-4 rounded-2 mb-4 border" style="background-color: #fff6f6;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="text-uppercase fw-bold text-danger" style="font-size: 0.72rem; letter-spacing: 0.08em;">
                    KARTU ANGGOTA DIGITAL
                </span>
                <h4 class="font-serif-title fw-bold text-dark mb-1 mt-1">{{ $member->user->nama_lengkap ?? '-' }}</h4>
                <div class="text-muted small">
                    No Kartu: <span class="badge bg-white text-dark border font-monospace">{{ $member->no_kartu_anggota }}</span>
                    &bull; Maksimal Pinjam: <strong>{{ $member->maksimal_peminjaman }} buku</strong>
                </div>
            </div>

            <form action="{{ route('anggota.riwayat') }}" method="GET" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm bg-white" onchange="this.form.submit()">
                    <option value="">-- Semua Status Peminjaman --</option>
                    <option value="aktif" {{ ($status ?? '') === 'aktif' ? 'selected' : '' }}>Sedang Dipinjam ({{ $aktifCount }})</option>
                    <option value="selesai" {{ ($status ?? '') === 'selesai' ? 'selected' : '' }}>Selesai Dikembalikan</option>
                </select>
            </form>
        </div>
    </div>

    <div class="card border shadow-none">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Kode Transaksi</th>
                            <th>Buku Dipinjam</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamanList as $trx)
                            @php
                                $totalDendaTrx = $trx->detailPeminjaman
                                    ->map(fn ($d) => $d->detailPengembalian)
                                    ->filter()
                                    ->flatMap(fn ($dp) => $dp->denda)
                                    ->sum('jumlah_denda');
                                $isOverdue = $trx->status === 'aktif'
                                    && $trx->tanggal_jatuh_tempo
                                    && now()->startOfDay()->gt($trx->tanggal_jatuh_tempo);
                            @endphp
                            <tr>
                                <td class="ps-3 font-monospace fw-semibold">{{ $trx->kode_peminjaman }}</td>
                                <td>
                                    <ul class="mb-0 ps-3 small">
                                        @foreach($trx->detailPeminjaman as $detail)
                                            <li>
                                                {{ $detail->exemplar->book->title ?? '-' }}
                                                <span class="text-muted">({{ $detail->exemplar->copy_code ?? '' }})</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>{{ $trx->tanggal_pinjam?->format('d/m/Y') ?? '-' }}</td>
                                <td>
                                    <span class="{{ $isOverdue ? 'text-danger fw-bold' : '' }}">
                                        {{ $trx->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}
                                    </span>
                                    @if($isOverdue)
                                        <span class="badge bg-danger d-block mt-1" style="width: fit-content;">Terlambat</span>
                                    @endif
                                </td>
                                <td>
                                    @if($trx->status === 'aktif')
                                        <span class="badge bg-warning text-dark">Aktif</span>
                                    @else
                                        <span class="badge bg-success">Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    @if($totalDendaTrx > 0)
                                        <span class="fw-bold text-danger">Rp {{ number_format($totalDendaTrx, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-muted small">Rp 0</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Anda belum memiliki riwayat peminjaman buku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($peminjamanList->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $peminjamanList->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection