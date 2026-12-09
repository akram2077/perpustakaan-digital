@extends('layouts.app')

@section('title', 'Manajemen Berkas Digital')
@section('page-title', 'Manajemen Berkas Digital (E-Book)')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <form action="{{ route('berkas-digital.index') }}" method="GET" class="row g-2 flex-grow-1" style="max-width: 720px;">
            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari judul buku atau format..."
                       value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-5">
                <select name="book_id" class="form-select">
                    <option value="">-- Semua Judul Buku --</option>
                    @foreach($books as $b)
                        <option value="{{ $b->id }}" {{ ($bookId ?? '') == $b->id ? 'selected' : '' }}>
                            {{ \Illuminate\Support\Str::limit($b->title, 45) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-outline-secondary w-100" type="submit" title="Filter">
                    <i class="bi bi-search"></i>
                </button>
                @if(!empty($search) || !empty($bookId))
                    <a href="{{ route('berkas-digital.index') }}" class="btn btn-outline-danger" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        <a href="{{ route('berkas-digital.create') }}" class="btn btn-primary">
            <i class="bi bi-cloud-arrow-up me-1"></i>Unggah Berkas Digital
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th>Judul Buku Terkait</th>
                        <th>Lokasi Berkas</th>
                        <th style="width: 100px;">Format</th>
                        <th style="width: 120px;">Ukuran</th>
                        <th style="width: 140px;">Diunggah Pada</th>
                        <th class="text-end pe-3" style="width: 195px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($berkasList as $index => $berkas)
                        @php
                            $sizeKb = ((float) $berkas->file_size) / 1024;
                            $formattedSize = $sizeKb >= 1024
                                ? number_format($sizeKb / 1024, 2) . ' MB'
                                : number_format($sizeKb, 0) . ' KB';
                        @endphp
                        <tr>
                            <td class="ps-3">{{ $berkasList->firstItem() + $index }}</td>
                            <td class="fw-semibold text-dark">
                                <i class="bi bi-file-earmark-pdf text-danger me-1"></i>
                                {{ $berkas->book->title ?? '-' }}
                            </td>
                            <td class="small text-muted font-monospace">
                                @if($berkas->lokasi_berkas)
                                    {{ basename($berkas->lokasi_berkas) }}
                                @else
                                    <span class="badge bg-danger-subtle text-danger">File kosong (perlu unggah ulang)</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-dark border text-uppercase">
                                    {{ $berkas->file_format }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $formattedSize }}</td>
                            <td class="small text-muted">{{ $berkas->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('berkas-digital.read', $berkas) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Baca Online">
                                        <i class="bi bi-book-half"></i>
                                    </a>
                                    <a href="{{ route('berkas-digital.download', $berkas) }}"
                                       class="btn btn-sm btn-outline-success"
                                       title="Unduh Berkas">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <a href="{{ route('berkas-digital.edit', $berkas) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit / Unggah Ulang">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('berkas-digital.destroy', $berkas) }}"
                                          method="POST"
                                          class="form-delete" data-confirm="Yakin ingin menghapus berkas digital ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Berkas">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada berkas digital yang diunggah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($berkasList->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $berkasList->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection