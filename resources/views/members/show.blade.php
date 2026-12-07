@extends('layouts.app')

@section('title', 'Detail Anggota')
@section('page-title', 'Detail Profil Anggota')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-person-vcard me-2 text-primary"></i>Kartu &amp; Profil Anggota</h6>
        <div class="d-flex gap-2">
            <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil-square me-1"></i>Edit Anggota
            </a>
            <a href="{{ route('members.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th style="width: 185px;" class="text-muted">No Kartu Anggota</th>
                        <td>: <span class="badge bg-primary-subtle text-primary border font-monospace">{{ $member->no_kartu_anggota }}</span></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Nama Lengkap</th>
                        <td class="fw-semibold">: {{ $member->user->nama_lengkap ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Alamat Email</th>
                        <td>: {{ $member->user->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status Akun</th>
                        <td>:
                            @php $st = $member->user->status ?? 'inactive'; @endphp
                            @if($st === 'active')
                                <span class="badge bg-success">Aktif</span>
                            @elseif($st === 'suspended')
                                <span class="badge bg-danger">Ditangguhkan</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th style="width: 185px;" class="text-muted">No Telepon / WA</th>
                        <td>: {{ $member->no_telepon ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Batas Maksimal Pinjam</th>
                        <td>: <strong>{{ $member->maksimal_peminjaman }}</strong> transaksi/buku</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Terdaftar Sejak</th>
                        <td>: {{ $member->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Alamat Domisili</th>
                        <td>: {{ $member->alamat ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Peminjaman Anggota -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Peminjaman ({{ $member->peminjaman->count() }})</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kode Transaksi</th>
                        <th>Daftar Eksemplar Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($member->peminjaman as $trx)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $trx->kode_peminjaman }}</td>
                            <td>
                                <ul class="mb-0 ps-3 small">
                                    @foreach($trx->detailPeminjaman as $detail)
                                        <li>{{ $detail->exemplar->book->title ?? '-' }} <span class="text-muted">({{ $detail->exemplar->copy_code ?? '' }})</span></li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>{{ $trx->tanggal_pinjam?->format('d/m/Y') ?? '-' }}</td>
                            <td>{{ $trx->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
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
                            <td colspan="5" class="text-center py-4 text-muted">
                                Anggota ini belum memiliki riwayat peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection