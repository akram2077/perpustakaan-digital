@extends('layouts.app')

@section('title', 'Transaksi Pengembalian')
@section('page-title', 'Manajemen Pengembalian Buku')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <form action="{{ route('pengembalian.index') }}" method="GET" class="d-flex gap-2" style="max-width: 440px; width: 100%;">
            <div class="input-group">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari kode kembali, kode pinjam, nama anggota..."
                       value="{{ $search ?? '' }}">
                <button class="btn btn-outline-secondary" type="submit" title="Cari">
                    <i class="bi bi-search"></i>
                </button>
                @if(!empty($search))
                    <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-danger" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <a href="{{ route('pengembalian.create') }}" class="btn btn-primary">
            <i class="bi bi-box-arrow-in-down-left me-1"></i>Proses Pengembalian Baru
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th>Kode Kembali / Pinjam</th>
                        <th>Anggota</th>
                        <th>Waktu Kembali</th>
                        <th>Keterlambatan</th>
                        <th>Total Denda</th>
                        <th>Petugas</th>
                        <th class="text-end pe-3" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalianList as $index => $kembali)
                        @php
                            $totalDenda = $kembali->detailPengembalian->flatMap->denda->sum('jumlah_denda');
                        @endphp
                        <tr>
                            <td class="ps-3">{{ $pengembalianList->firstItem() + $index }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace">
                                    {{ $kembali->kode_pengembalian }}
                                </span>
                                <small class="text-muted d-block font-monospace mt-1">
                                    Pinjam: {{ $kembali->peminjaman->kode_peminjaman ?? '-' }}
                                </small>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $kembali->peminjaman->member->user->nama_lengkap ?? '-' }}</div>
                                <small class="text-muted font-monospace">{{ $kembali->peminjaman->member->no_kartu_anggota ?? '-' }}</small>
                            </td>
                            <td>{{ $kembali->waktu_kembali?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>
                                @if($kembali->terlambat_hari > 0)
                                    <span class="badge bg-danger">{{ $kembali->terlambat_hari }} hari</span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Tepat Waktu</span>
                                @endif
                            </td>
                            <td>
                                @if($totalDenda > 0)
                                    <span class="fw-bold text-danger">
                                        Rp {{ number_format($totalDenda, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="badge bg-light text-dark border">Rp 0</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $kembali->petugas->nama_lengkap ?? '-' }}</td>
                            <td class="text-end pe-3">
                                <a href="{{ route('pengembalian.show', $kembali) }}"
                                   class="btn btn-sm btn-outline-info"
                                   title="Detail Pengembalian">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada riwayat transaksi pengembalian buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($pengembalianList->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $pengembalianList->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection