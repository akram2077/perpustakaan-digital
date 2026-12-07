@php
    $isAnggota = strtolower(auth()->user()->role?->nama_role ?? auth()->user()->role?->name ?? '') === 'anggota';
@endphp
@extends(auth()->user()->isAnggota() ? 'layouts.member' : 'layouts.app')

@section('title', 'Baca: ' . ($berkasDigital->book->title ?? 'E-Book'))
@section('page-title', 'Pembaca Buku Digital')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-book-half text-primary me-2"></i>{{ $berkasDigital->book->title ?? 'Berkas Digital' }}
            </h6>
            <small class="text-muted">
                Format: <strong>{{ strtoupper($berkasDigital->file_format) }}</strong>
                @if($berkasDigital->book && $berkasDigital->book->authors->isNotEmpty())
                    &bull; Penulis: {{ $berkasDigital->book->authors->pluck('nama_penulis')->join(', ') }}
                @endif
            </small>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('berkas-digital.download', $berkasDigital) }}" class="btn btn-sm btn-success">
                <i class="bi bi-download me-1"></i>Unduh ({{ strtoupper($berkasDigital->file_format) }})
            </a>
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}"
               class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        @if(strtolower($berkasDigital->file_format) === 'pdf')
            <div class="ratio" style="--bs-aspect-ratio: 75%; min-height: 75vh;">
                <iframe src="{{ asset('storage/' . $berkasDigital->lokasi_berkas) }}#toolbar=1"
                        title="{{ $berkasDigital->book->title ?? 'PDF Viewer' }}"
                        class="w-100 border-0"
                        allowfullscreen></iframe>
            </div>
        @else
            <div class="text-center py-5 px-3">
                <i class="bi bi-file-earmark-text display-1 text-primary mb-3 d-block"></i>
                <h5 class="fw-bold">Pratinjau Langsung Tidak Tersedia untuk Format {{ strtoupper($berkasDigital->file_format) }}</h5>
                <p class="text-muted mb-4">
                    Silakan unduh berkas ini untuk membacanya menggunakan aplikasi pembaca dokumen di perangkat Anda.
                </p>
                <a href="{{ route('berkas-digital.download', $berkasDigital) }}" class="btn btn-primary">
                    <i class="bi bi-download me-1"></i>Unduh Berkas Sekarang
                </a>
            </div>
        @endif
    </div>
</div>
@endsection