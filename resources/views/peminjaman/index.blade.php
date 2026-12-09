@extends('layouts.app')

@section('title', 'Transaksi Peminjaman')
@section('page-title', 'Manajemen Peminjaman Buku')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <form action="{{ route('peminjaman.index') }}" method="GET" class="row g-2 flex-grow-1" style="max-width: 680px;">
            <div class="col-md-6">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari kode TRX, nama anggota, no kartu..."
                       value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="aktif" {{ ($status ?? '') === 'aktif' ? 'selected' : '' }}>Aktif (Dipinjam)</option>
                    <option value="selesai" {{ ($status ?? '') === 'selesai' ? 'selected' : '' }}>Selesai (Kembali)</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-outline-secondary w-100" type="submit" title="Filter">
                    <i class="bi bi-search"></i>
                </button>
                @if(!empty($search) || !empty($status))
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-danger" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Transaksi Peminjaman Baru
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th>Kode Transaksi</th>
                        <th>Anggota</th>
                        <th>Buku Dipinjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th class="text-end pe-3" style="width: 175px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanList as $index => $trx)
                        @php
                            $isOverdue = $trx->status === 'aktif'
                                && $trx->tanggal_jatuh_tempo
                                && now()->startOfDay()->gt($trx->tanggal_jatuh_tempo);
                        @endphp
                        <tr>
                            <td class="ps-3">{{ $peminjamanList->firstItem() + $index }}</td>
                            <td>
                                <span class="badge bg-dark-subtle text-dark border font-monospace">
                                    {{ $trx->kode_peminjaman }}
                                </span>
                                <small class="text-muted d-block mt-1">Petugas: {{ $trx->petugas->nama_lengkap ?? '-' }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $trx->member->user->nama_lengkap ?? '-' }}</div>
                                <small class="text-muted font-monospace">{{ $trx->member->no_kartu_anggota ?? '-' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info border border-info-subtle mb-1">
                                    {{ $trx->detailPeminjaman->count() }} eksemplar
                                </span>
                                <ul class="mb-0 ps-3 small text-muted">
                                    @foreach($trx->detailPeminjaman->take(2) as $detail)
                                        <li>{{ \Illuminate\Support\Str::limit($detail->exemplar->book->title ?? '-', 32) }}</li>
                                    @endforeach
                                    @if($trx->detailPeminjaman->count() > 2)
                                        <li class="fst-italic">+{{ $trx->detailPeminjaman->count() - 2 }} buku lainnya</li>
                                    @endif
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
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('peminjaman.show', $trx) }}"
                                       class="btn btn-sm btn-outline-info"
                                       title="Detail Transaksi">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    @if($trx->status === 'aktif' && Route::has('pengembalian.create'))
                                        <a href="{{ route('pengembalian.create', ['peminjaman_id' => $trx->id]) }}"
                                           class="btn btn-sm btn-outline-success"
                                           title="Proses Pengembalian">
                                            <i class="bi bi-box-arrow-in-down-left"></i>
                                        </a>
                                    @endif

                                    @if($trx->status === 'aktif')
                                        <form action="{{ route('peminjaman.destroy', $trx) }}"
                                              method="POST"
                                              class="form-delete" data-confirm="Batalkan transaksi {{ $trx->kode_peminjaman }}? Stok eksemplar akan dikembalikan ke tersedia.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Batalkan Peminjaman">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada data transaksi peminjaman.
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
@endsection