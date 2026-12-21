@extends('layouts.app')

@section('title', 'Detail Pengembalian')
@section('page-title', 'Detail Transaksi Pengembalian')

@section('content')
@php
    $grandTotalDenda = $pengembalian->detailPengembalian->flatMap->denda->sum('jumlah_denda');
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-check-circle me-2 text-success"></i>Ringkasan Pengembalian: <span class="font-monospace">{{ $pengembalian->kode_pengembalian }}</span></h6>
        <a href="{{ route('pengembalian.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th style="width: 185px;" class="text-muted">Kode Pengembalian</th>
                        <td class="font-monospace fw-bold">: {{ $pengembalian->kode_pengembalian }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Kode Peminjaman</th>
                        <td class="font-monospace">: {{ $pengembalian->peminjaman->kode_peminjaman ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Nama Anggota</th>
                        <td class="fw-semibold">: {{ $pengembalian->peminjaman->member->user->nama_lengkap ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Petugas Penerima</th>
                        <td>: {{ $pengembalian->petugas->nama_lengkap ?? '-' }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th style="width: 185px;" class="text-muted">Tanggal Jatuh Tempo</th>
                        <td>: {{ $pengembalian->peminjaman->tanggal_jatuh_tempo?->format('d F Y') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Waktu Dikembalikan</th>
                        <td>: {{ $pengembalian->waktu_kembali?->format('d F Y H:i') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Keterlambatan</th>
                        <td>: <strong>{{ $pengembalian->terlambat_hari }}</strong> hari</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Total Denda</th>
                        <td class="fw-bold text-danger">: Rp {{ number_format($grandTotalDenda, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Rincian Buku & Denda -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-list-check me-2 text-primary"></i>Rincian Eksemplar &amp; Denda</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kode Eksemplar</th>
                        <th>Judul Buku</th>
                        <th>Kondisi Kembali</th>
                        <th>Rincian Denda</th>
                        <th class="text-end pe-3">Subtotal Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengembalian->detailPengembalian as $detail)
                        @php
                            $subtotalDenda = $detail->denda->sum('jumlah_denda');
                            $kondisiRaw = $detail->kondisi_kembali
                                ?? $detail->condition_on_return
                                ?? $detail->return_condition
                                ?? $detail->kondisi
                                ?? '';
                            $kondisi = strtolower(trim((string) $kondisiRaw));
                        @endphp
                        <tr>
                            <td class="ps-3 font-monospace fw-semibold">
                                {{ $detail->exemplar->copy_code ?? '-' }}
                            </td>
                            <td>{{ $detail->exemplar->book->title ?? '-' }}</td>
                            <td>
                                @if(in_array($kondisi, ['baik', 'good', 'normal', 'aman', 'available', 'tersedia', 'dikembalikan']))
                                    <span class="badge bg-success">Baik</span>
                                @elseif(in_array($kondisi, ['rusak', 'rusak_ringan', 'rusak ringan', 'rusak_berat', 'rusak berat', 'damaged', 'minor_damage', 'maintenance', 'perawatan']))
                                    <span class="badge bg-warning text-dark">Rusak</span>
                                @elseif(in_array($kondisi, ['hilang', 'lost']))
                                    <span class="badge bg-danger">Hilang</span>
                                @else
                                    <span class="badge bg-success">
                                        {{ $kondisiRaw !== '' ? ucfirst(str_replace('_', ' ', $kondisiRaw)) : 'Baik' }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                @forelse($detail->denda as $d)
                                    <div class="d-flex align-items-center gap-2 mb-1 small">
                                        <span class="text-capitalize">{{ $d->jenis_denda }}</span>
                                        <span>: <strong>Rp {{ number_format($d->jumlah_denda, 0, ',', '.') }}</strong></span>

                                        @if($d->status_pembayaran === 'lunas')
                                            <span class="badge bg-success">Lunas</span>
                                        @else
                                            <span class="badge bg-danger">Belum Lunas</span>
                                            <form action="{{ route('denda.lunasi', $d) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-xs btn-outline-success py-0 px-2" style="font-size: 0.75rem;">
                                                    Tandai Lunas
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @empty
                                    <span class="text-muted small">Tidak ada denda</span>
                                @endforelse
                            </td>
                            <td class="text-end pe-3 fw-semibold">
                                Rp {{ number_format($subtotalDenda, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection