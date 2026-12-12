@php
    $isAnggota = auth()->user()->isAnggota();
@endphp
@extends($isAnggota ? 'layouts.member' : 'layouts.app')

@section('title', $book->title)
@section('page-icon', 'bi-book')
@section('page-title', 'Detail Koleksi Buku')

@section('content')
<div class="{{ $isAnggota ? 'container py-4' : '' }}">
    <!-- Informasi Koleksi -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0"><i class="bi bi-book me-2 text-primary"></i>Informasi Koleksi</h6>
            <a href="{{ route('katalog.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog
            </a>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-3 text-center">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}"
                             alt="{{ $book->title }}"
                             class="img-fluid rounded shadow-sm border"
                             style="max-height: 300px;">
                    @else
                        <div class="bg-light border rounded d-flex flex-column align-items-center justify-content-center text-muted mx-auto"
                             style="height: 270px; max-width: 195px;">
                            <i class="bi bi-book fs-1 mb-2"></i>
                            <span class="small">Tidak ada sampul</span>
                        </div>
                    @endif
                </div>

                <div class="col-md-9">
                    <h4 class="fw-bold text-dark mb-2">{{ $book->title }}</h4>
                    <div class="mb-3">
                        @foreach($book->categories as $category)
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle me-1">
                                {{ $category->nama_kategori }}
                            </span>
                        @endforeach
                    </div>

                    <table class="table table-sm table-borderless mb-3">
                        <tr>
                            <th style="width: 170px;" class="text-muted">Penulis</th>
                            <td>: {{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Penerbit</th>
                            <td>: {{ $book->publisher->nama_penerbit ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">ISBN</th>
                            <td>: {{ $book->isbn ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Tahun / Edisi</th>
                            <td>: {{ $book->publication_year ?: '-' }} / {{ $book->edisi ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Bahasa / Halaman</th>
                            <td>: {{ $book->bahasa }} / {{ $book->jumlah_halaman }} halaman</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Ketersediaan Fisik</th>
                            <td>:
                                @if($book->stok_tersedia > 0)
                                    <span class="badge bg-success">{{ $book->stok_tersedia }} eksemplar tersedia</span>
                                @else
                                    <span class="badge bg-secondary">Sedang tidak tersedia</span>
                                @endif
                            </td>
                        </tr>
                    </table>

                    <div>
                        <h6 class="fw-semibold text-muted small text-uppercase">Sinopsis / Deskripsi</h6>
                        <p class="text-dark mb-0">{{ $book->description ?: 'Belum ada deskripsi untuk buku ini.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Berkas Digital (E-Book) -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i>Versi Digital (E-Book)</h6>
                </div>
                <div class="card-body">
                    @forelse($book->berkasDigital as $berkas)
                        @php
                            $filePath = $berkas->file_path ?? $berkas->lokasi_berkas ?? $berkas->path_file ?? '';
                            $isExternalUrl = \Illuminate\Support\Str::startsWith($filePath, ['http://', 'https://']);
                            $fileFormat = strtoupper($berkas->file_format ?? $berkas->format ?? ($isExternalUrl ? 'URL / PDF' : (pathinfo($filePath, PATHINFO_EXTENSION) ?: 'PDF')));
                            $rawSize = $berkas->file_size ?? $berkas->ukuran_file ?? null;

                            if ($isExternalUrl) {
                                $sizeLabel = 'Tautan Eksternal (Online)';
                            } elseif (is_numeric($rawSize) && (float) $rawSize > 0) {
                                $sizeLabel = (float) $rawSize >= 1048576
                                    ? 'Ukuran: ' . number_format((float) $rawSize / 1048576, 2) . ' MB'
                                    : 'Ukuran: ' . number_format((float) $rawSize / 1024, 0) . ' KB';
                            } else {
                                $sizeLabel = 'Siap Dibaca';
                            }
                        @endphp

                        <div class="border rounded p-3 mb-2 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold text-dark">
                                    {{ $berkas->keterangan ?: 'Berkas ' . $fileFormat }}
                                </div>
                                <small class="text-muted">{{ $sizeLabel }}</small>
                            </div>
                            <div class="d-flex gap-1">
                                @if($isExternalUrl)
                                    <a href="{{ $filePath }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>Buka PDF
                                    </a>
                                @else
                                    <a href="{{ route('berkas-digital.read', $berkas) }}" target="_blank" class="btn btn-sm btn-primary">
                                        <i class="bi bi-book-half me-1"></i>Baca
                                    </a>
                                    <a href="{{ route('berkas-digital.download', $berkas) }}" class="btn btn-sm btn-outline-success" title="Unduh Berkas">
                                        <i class="bi bi-download"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum tersedia berkas digital untuk judul buku ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Lokasi Rak & Ketersediaan Eksemplar Fisik -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-bookshelf me-2 text-primary"></i>Lokasi Rak &amp; Eksemplar Fisik</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Kode Eksemplar</th>
                                    <th>Rak &amp; Lokasi</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($book->exemplars as $ex)
                                    @php
                                        $kodeItem = $ex->copy_code ?? $ex->kode_exemplar ?? $ex->kode_eksemplar ?? '-';
                                        $statusItem = strtolower($ex->status ?? '');
                                    @endphp
                                    <tr>
                                        <td class="ps-3 font-monospace fw-semibold">{{ $kodeItem }}</td>
                                        <td>
                                            @if($ex->rak)
                                                <span class="fw-medium">{{ $ex->rak->kode_rak }} - {{ $ex->rak->nama_rak }}</span>
                                                <small class="text-muted d-block">{{ $ex->rak->lokasi ?: '' }}</small>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(in_array($statusItem, ['available', 'tersedia']))
                                                <span class="badge bg-success">Tersedia</span>
                                            @elseif(in_array($statusItem, ['borrowed', 'dipinjam']))
                                                <span class="badge bg-warning text-dark">Dipinjam</span>
                                            @elseif(in_array($statusItem, ['maintenance', 'perawatan', 'rusak']))
                                                <span class="badge bg-secondary">Perawatan</span>
                                            @else
                                                <span class="badge bg-danger">Hilang</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-3 text-muted">
                                            Belum ada eksemplar fisik terdaftar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection