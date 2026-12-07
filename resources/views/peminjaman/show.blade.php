@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Transaksi Peminjaman')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-journal-text me-2 text-primary"></i>
            Ringkasan Transaksi: <span class="font-monospace">{{ $peminjaman->kode_peminjaman }}</span>
        </h6>
        <div class="d-flex gap-2">
            @if($peminjaman->status === 'aktif')
                <a href="{{ route('pengembalian.create', ['peminjaman_id' => $peminjaman->id]) }}"
                   class="btn btn-sm btn-success">
                    <i class="bi bi-box-arrow-in-down-left me-1"></i>Proses Pengembalian
                </a>
            @endif
            <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th style="width: 175px;" class="text-muted">Kode Peminjaman</th>
                        <td class="font-monospace fw-bold">: {{ $peminjaman->kode_peminjaman }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Nama Anggota</th>
                        <td class="fw-semibold">: {{ $peminjaman->member->user->nama_lengkap ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">No Kartu Anggota</th>
                        <td class="font-monospace">: {{ $peminjaman->member->no_kartu_anggota ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th style="width: 175px;" class="text-muted">Tanggal Pinjam</th>
                        <td>: {{ $peminjaman->tanggal_pinjam?->format('d F Y') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Jatuh Tempo</th>
                        <td>: {{ $peminjaman->tanggal_jatuh_tempo?->format('d F Y') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status Transaksi</th>
                        <td>:
                            @if($peminjaman->status === 'aktif')
                                <span class="badge bg-warning text-dark">Aktif</span>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Eksemplar Buku yang Dipinjam -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-book me-2 text-primary"></i>Daftar Buku Dipinjam</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th>Kode Eksemplar</th>
                        <th>Judul Buku</th>
                        <th>Rak</th>
                        <th>Status Item</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman->detailPeminjaman as $index => $detail)
                        <tr>
                            <td class="ps-3">{{ $index + 1 }}</td>
                            <td class="font-monospace fw-semibold">{{ $detail->exemplar->copy_code ?? '-' }}</td>
                            <td>{{ $detail->exemplar->book->title ?? '-' }}</td>
                            <td>{{ $detail->exemplar->rak->kode_rak ?? '-' }}</td>
                            <td>
                                @if($detail->status === 'dipinjam')
                                    <span class="badge bg-warning text-dark">Dipinjam</span>
                                @elseif($detail->status === 'dikembalikan')
                                    <span class="badge bg-success">Dikembalikan</span>
                                @elseif($detail->status === 'rusak')
                                    <span class="badge bg-secondary">Rusak</span>
                                @else
                                    <span class="badge bg-danger">Hilang</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Tidak ada rincian buku pada transaksi ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection