@extends('layouts.app')

@section('title', 'Manajemen Denda')
@section('page-title', 'Manajemen Denda Perpustakaan')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm border-start border-danger border-4">
            <div class="card-body">
                <small class="text-muted text-uppercase fw-semibold">Total Sisa Denda Belum Dibayar</small>
                <h4 class="fw-bold text-danger mb-0 mt-1">Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm border-start border-success border-4">
            <div class="card-body">
                <small class="text-muted text-uppercase fw-semibold">Total Denda Sudah Dibayar</small>
                <h4 class="fw-bold text-success mb-0 mt-1">Rp {{ number_format($totalLunas, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <form action="{{ route('denda.index') }}" method="GET" class="row g-2" style="max-width: 820px;">
            <div class="col-md-4">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari kode TRX, nama anggota..."
                       value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-3">
                <select name="jenis_denda" class="form-select">
                    <option value="">-- Semua Jenis --</option>
                    <option value="keterlambatan" {{ ($jenis ?? '') === 'keterlambatan' ? 'selected' : '' }}>Keterlambatan</option>
                    <option value="buku_rusak" {{ ($jenis ?? '') === 'buku_rusak' ? 'selected' : '' }}>Buku Rusak</option>
                    <option value="buku_hilang" {{ ($jenis ?? '') === 'buku_hilang' ? 'selected' : '' }}>Buku Hilang</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="belum_dibayar" {{ ($status ?? '') === 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                    <option value="sebagian" {{ ($status ?? '') === 'sebagian' ? 'selected' : '' }}>Dibayar Sebagian</option>
                    <option value="lunas" {{ ($status ?? '') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-outline-secondary w-100"><i class="bi bi-search"></i></button>
                @if(!empty($search) || !empty($status) || !empty($jenis))
                    <a href="{{ route('denda.index') }}" class="btn btn-outline-danger"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th>Kode TRX &amp; Anggota</th>
                        <th>Buku</th>
                        <th>Jenis Denda</th>
                        <th>Nominal Denda</th>
                        <th>Dibayar</th>
                        <th>Status</th>
                        <th class="text-end pe-3" style="width: 145px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dendaList as $index => $denda)
                        @php
                            $peminjaman = $denda->detailPengembalian->pengembalian->peminjaman ?? null;
                            $exemplar   = $denda->detailPengembalian->exemplar ?? null;
                        @endphp
                        <tr>
                            <td class="ps-3">{{ $dendaList->firstItem() + $index }}</td>
                            <td>
                                <span class="badge bg-dark-subtle text-dark border font-monospace">
                                    {{ $peminjaman->kode_peminjaman ?? '-' }}
                                </span>
                                <div class="fw-semibold text-dark small mt-1">
                                    {{ $peminjaman->member->user->nama_lengkap ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="small fw-medium">{{ $exemplar->book->title ?? '-' }}</div>
                                <small class="text-muted font-monospace">{{ $exemplar->copy_code ?? '' }}</small>
                            </td>
                            <td class="text-capitalize">{{ str_replace('_', ' ', $denda->jenis_denda) }}</td>
                            <td class="fw-bold text-dark">Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}</td>
                            <td class="text-muted">Rp {{ number_format($denda->jumlah_dibayar, 0, ',', '.') }}</td>
                            <td>
                                @if($denda->status_pembayaran === 'lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($denda->status_pembayaran === 'sebagian')
                                    <span class="badge bg-warning text-dark">Sebagian</span>
                                @else
                                    <span class="badge bg-danger">Belum Dibayar</span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                @if($denda->status_pembayaran !== 'lunas')
                                    <form action="{{ route('denda.lunasi', $denda) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check2-circle me-1"></i>Lunasi
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small"><i class="bi bi-check-all text-success"></i> Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada catatan denda perpustakaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($dendaList->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $dendaList->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection