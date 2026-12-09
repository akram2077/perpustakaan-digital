@extends('layouts.app')

@section('title', 'Data Terhapus (Soft Delete)')
@section('page-title', 'Tempat Sampah / Data Terhapus')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="fw-bold mb-0">
                <i class="bi bi-trash3 me-2 text-danger"></i>Arsip Data Terhapus ({{ $currentConfig['label'] }})
            </h6>
            <small class="text-muted">Data yang dihapus sementara dapat dipulihkan kembali atau dihapus permanen.</small>
        </div>

        @if($trashedItems->total() > 0)
            <form action="{{ route('trash.restore-all', $activeTab) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-success">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Pulihkan Semua ({{ $trashedItems->total() }})
                </button>
            </form>
        @endif
    </div>

    <!-- Tab Navigasi Antar Modul -->
    <div class="card-header bg-light border-bottom px-3 pt-2 pb-0">
        <ul class="nav nav-tabs card-header-tabs flex-nowrap overflow-auto">
            @foreach($modules as $key => $config)
                <li class="nav-item">
                    <a class="nav-link text-nowrap {{ $activeTab === $key ? 'active fw-semibold' : 'text-muted' }}"
                       href="{{ route('trash.index', ['module' => $key]) }}">
                        {{ $config['label'] }}
                        @if(($counts[$key] ?? 0) > 0)
                            <span class="badge rounded-pill bg-danger ms-1">{{ $counts[$key] }}</span>
                        @else
                            <span class="badge rounded-pill bg-secondary-subtle text-secondary ms-1">0</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 60px;">No</th>
                        <th>Identitas Data</th>
                        <th>ID Asli</th>
                        <th>Waktu Dihapus</th>
                        <th class="text-end pe-4" style="width: 240px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trashedItems as $index => $item)
                        <tr>
                            <td class="ps-4 text-muted">{{ $trashedItems->firstItem() + $index }}</td>
                            <td class="fw-medium text-dark">{{ $item->display_name }}</td>
                            <td><span class="badge bg-light text-dark border">#{{ $item->id }}</span></td>
                            <td class="small text-muted">
                                {{ $item->deleted_at?->format('d M Y, H:i') }}
                                <span class="d-block text-secondary">({{ $item->deleted_at?->diffForHumans() }})</span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <!-- Tombol Restore -->
                                    <form action="{{ route('trash.restore', [$activeTab, $item->id]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Pulihkan Data">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i>Pulihkan
                                        </button>
                                    </form>

                                    <!-- Tombol Hapus Permanen -->
                                    <form action="{{ route('trash.force-delete', [$activeTab, $item->id]) }}"
                                          method="POST"
                                          class="form-delete"
                                          data-confirm="Data ini akan dihapus PERMANEN dari database dan tidak bisa dikembalikan lagi!">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus Permanen">
                                            <i class="bi bi-x-circle me-1"></i>Permanen
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-check2-circle fs-2 d-block mb-2 text-success"></i>
                                Tidak ada data terhapus pada kategori <strong>{{ $currentConfig['label'] }}</strong>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($trashedItems->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $trashedItems->links() }}
        </div>
    @endif
</div>
@endsection