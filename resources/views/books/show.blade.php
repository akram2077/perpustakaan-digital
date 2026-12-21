@extends('layouts.app')

@section('title', 'Detail Buku')
@section('page-icon', 'bi-book')
@section('page-title', 'Detail Informasi Buku')

@section('content')
@php
    $totalEksemplar = $book->exemplars->count();
    $tersediaEksemplar = $book->exemplars->whereIn('status', ['available', 'tersedia'])->count();
    $raks = $raks ?? \App\Models\RakBook::orderBy('kode_rak')->get();
@endphp

<!-- Informasi Bibliografi -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-book me-2 text-primary"></i>Informasi Bibliografi</h6>
        <div class="d-flex gap-2">
            <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil-square me-1"></i>Edit Buku
            </a>
            <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-3 text-center">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}"
                         alt="{{ $book->title }}"
                         class="img-fluid rounded shadow-sm border"
                         style="max-height: 290px;">
                @else
                    <div class="bg-light border rounded d-flex flex-column align-items-center justify-content-center text-muted mx-auto"
                         style="height: 260px; max-width: 190px;">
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
                        <th class="text-muted">Tahun Terbit / Edisi</th>
                        <td>: {{ $book->publication_year ?: '-' }} / {{ $book->edisi ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Bahasa / Halaman</th>
                        <td>: {{ $book->bahasa }} / {{ $book->jumlah_halaman }} halaman</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Stok Fisik</th>
                        <td>: <strong>{{ $tersediaEksemplar }}</strong> tersedia dari total <strong>{{ $totalEksemplar }}</strong> eksemplar</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Berkas Digital</th>
                        <td>: <strong>{{ $book->berkasDigital->count() }}</strong> file tersedia</td>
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

<!-- Daftar Eksemplar Fisik -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-upc-scan me-2 text-primary"></i>Daftar Eksemplar Fisik ({{ $totalEksemplar }})
        </h6>
        <div class="d-flex align-items-center gap-2">
            <button type="button"
                    id="btnHapusTerpilih"
                    class="btn btn-sm btn-danger"
                    disabled>
                <i class="bi bi-trash me-1"></i>Hapus Terpilih (<span id="jumlahTerpilih">0</span>)
            </button>
            <button type="button"
                    class="btn btn-sm btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambahEksemplar">
                <i class="bi bi-plus-lg me-1"></i>Tambah Eksemplar
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 40px;">
                            <input type="checkbox"
                                   id="checkAllExemplars"
                                   class="form-check-input"
                                   title="Pilih Semua">
                        </th>
                        <th style="width: 55px;">No</th>
                        <th>Kode Eksemplar</th>
                        <th>Lokasi Rak</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                        <th class="text-end pe-3" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($book->exemplars as $index => $exemplar)
                        @php
                            $kodeItem = $exemplar->copy_code ?? $exemplar->kode_exemplar ?? $exemplar->kode_eksemplar ?? '-';
                            $kondisiItem = $exemplar->book_condition ?? $exemplar->kondisi ?? '-';
                            $statusItem = strtolower($exemplar->status ?? '');
                        @endphp
                        <tr>
                            <td class="ps-3">
                                @if(!in_array($statusItem, ['borrowed', 'dipinjam']))
                                    <input type="checkbox"
                                           class="form-check-input check-exemplar-item"
                                           value="{{ $exemplar->id }}">
                                @else
                                    <input type="checkbox"
                                           class="form-check-input"
                                           disabled
                                           title="Sedang dipinjam, tidak dapat dihapus">
                                @endif
                            </td>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">
                                <span class="badge bg-secondary-subtle text-dark border px-2 py-1 font-monospace">
                                    {{ $kodeItem }}
                                </span>
                            </td>
                            <td>{{ $exemplar->rak ? $exemplar->rak->kode_rak . ' - ' . $exemplar->rak->nama_rak : 'Belum ditempatkan' }}</td>
                            <td>{{ $kondisiItem ?: '-' }}</td>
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
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-warning"
                                            title="Edit Eksemplar"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditEksemplar{{ $exemplar->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('exemplars.destroy', $exemplar) }}"
                                          method="POST"
                                          class="form-delete"
                                          data-confirm="Yakin ingin menghapus eksemplar {{ $kodeItem }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Eksemplar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada eksemplar fisik yang terdaftar untuk buku ini. Klik <strong>+ Tambah Eksemplar</strong> untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Daftar Berkas Digital (E-Book) -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-file-earmark-pdf me-2 text-danger"></i>Daftar Berkas Digital / E-Book ({{ $book->berkasDigital->count() }})
        </h6>
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahDigital">
            <i class="bi bi-cloud-upload me-1"></i>Unggah / Tambah Link
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th>Lokasi Berkas / URL</th>
                        <th>Format</th>
                        <th>Ukuran</th>
                        <th>Diunggah Pada</th>
                        <th class="text-end pe-3" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($book->berkasDigital as $idx => $berkas)
                        @php
                            $filePath = $berkas->file_path ?? $berkas->lokasi_berkas ?? $berkas->path_file ?? '';
                            $isExternalUrl = \Illuminate\Support\Str::startsWith($filePath, ['http://', 'https://']);
                            $fileUrl = $isExternalUrl ? $filePath : ($filePath ? asset('storage/' . $filePath) : '');
                            $fileFormat = strtoupper($berkas->format ?? $berkas->file_format ?? ($isExternalUrl ? 'URL' : (pathinfo($filePath, PATHINFO_EXTENSION) ?: 'PDF')));
                            $fileSize = $berkas->ukuran_file ?? $berkas->file_size ?? null;

                            if ($isExternalUrl) {
                                $displaySize = 'Tautan Eksternal';
                            } elseif (is_numeric($fileSize) && $fileSize > 0) {
                                $displaySize = $fileSize >= 1048576
                                    ? number_format($fileSize / 1048576, 2) . ' MB'
                                    : number_format($fileSize / 1024, 0) . ' KB';
                            } else {
                                $displaySize = '-';
                            }
                        @endphp
                        <tr>
                            <td class="ps-3">{{ $idx + 1 }}</td>
                            <td>
                                @if($isExternalUrl)
                                    <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none small font-monospace">
                                        <i class="bi bi-link-45deg me-1"></i>{{ \Illuminate\Support\Str::limit($filePath, 48) }}
                                    </a>
                                @else
                                    <span class="font-monospace small text-dark">{{ basename($filePath) ?: '-' }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $isExternalUrl ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-light text-dark border' }}">
                                    {{ $fileFormat }}
                                </span>
                            </td>
                            <td><small class="text-muted">{{ $displaySize }}</small></td>
                            <td>{{ $berkas->created_at ? $berkas->created_at->format('d/m/Y H:i') : '-' }}</td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    @if($fileUrl)
                                        <a href="{{ $fileUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Buka / Baca E-Book">
                                            <i class="bi {{ $isExternalUrl ? 'bi-box-arrow-up-right' : 'bi-book' }}"></i>
                                        </a>
                                        @if(!$isExternalUrl)
                                            <a href="{{ $fileUrl }}"
                                               download
                                               class="btn btn-sm btn-outline-success"
                                               title="Unduh Berkas">
                                                <i class="bi bi-download"></i>
                                            </a>
                                        @endif
                                    @endif
                                    <button type="button"
                                            class="btn btn-sm btn-outline-warning"
                                            title="Edit Berkas"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditDigital{{ $berkas->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('berkas-digital.destroy', $berkas) }}"
                                          method="POST"
                                          class="form-delete"
                                          data-confirm="Yakin ingin menghapus berkas digital ini?">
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
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada berkas digital (e-book) untuk buku ini. Klik <strong>Unggah / Tambah Link</strong> untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ===================================================================== --}}
{{-- FORM TERSEMBUNYI UNTUK HAPUS SEKALIGUS EKSEMPLAR                      --}}
{{-- ===================================================================== --}}
<form id="formBulkDeleteExemplar"
      action="{{ route('exemplars.bulk-destroy') }}"
      method="POST"
      class="d-none">
    @csrf
    @method('DELETE')
    <input type="hidden" name="book_id" value="{{ $book->id }}">
    <div id="bulkDeleteInputs"></div>
</form>

{{-- ===================================================================== --}}
{{-- SEMUA MODAL DILETAKKAN DI LUAR TABEL AGAR TAMPILAN & FORM NORMAL      --}}
{{-- ===================================================================== --}}

<!-- Modal Edit Eksemplar -->
@foreach($book->exemplars as $exemplar)
    @php
        $kodeItem = $exemplar->copy_code ?? $exemplar->kode_exemplar ?? $exemplar->kode_eksemplar ?? '-';
        $kondisiItem = $exemplar->book_condition ?? $exemplar->kondisi ?? '';
        $statusItem = strtolower($exemplar->status ?? '');
    @endphp
    <div class="modal fade" id="modalEditEksemplar{{ $exemplar->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('exemplars.update', $exemplar) }}" method="POST" class="modal-content" novalidate>
                @csrf
                @method('PUT')
                <input type="hidden" name="book_id" value="{{ $book->id }}">

                <div class="modal-header bg-white">
                    <h5 class="modal-title fw-bold">Edit Eksemplar ({{ $kodeItem }})</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body bg-white">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Kode Eksemplar</label>
                        <input type="text"
                               name="kode_exemplar"
                               class="form-control bg-light fw-semibold text-muted font-monospace"
                               value="{{ $kodeItem }}"
                               readonly>
                        <div class="form-text">Kode eksemplar bersifat permanen dan tidak dapat diubah.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Lokasi Rak</label>
                        <select name="rak_id" class="form-select">
                            <option value="">-- Belum Ditempatkan --</option>
                            @foreach($raks as $rak)
                                <option value="{{ $rak->id }}" {{ ($exemplar->rak_book_id ?? $exemplar->rak_id) == $rak->id ? 'selected' : '' }}>
                                    {{ $rak->kode_rak }} - {{ $rak->nama_rak }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Kondisi</label>
                        <input type="text"
                               name="kondisi"
                               class="form-control"
                               value="{{ $kondisiItem !== '-' ? $kondisiItem : '' }}"
                               placeholder="Contoh: Baik">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-medium">Status</label>
                        <select name="status" class="form-select">
                            <option value="available" {{ in_array($statusItem, ['available', 'tersedia']) ? 'selected' : '' }}>Tersedia</option>
                            <option value="borrowed" {{ in_array($statusItem, ['borrowed', 'dipinjam']) ? 'selected' : '' }}>Dipinjam</option>
                            <option value="maintenance" {{ in_array($statusItem, ['maintenance', 'perawatan', 'rusak']) ? 'selected' : '' }}>Perawatan</option>
                            <option value="lost" {{ in_array($statusItem, ['lost', 'hilang']) ? 'selected' : '' }}>Hilang</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-white">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

<!-- Modal Edit Berkas Digital -->
@foreach($book->berkasDigital as $berkas)
    @php
        $filePath = $berkas->file_path ?? $berkas->lokasi_berkas ?? $berkas->path_file ?? '';
        $isExternalUrl = \Illuminate\Support\Str::startsWith($filePath, ['http://', 'https://']);
    @endphp
    <div class="modal fade" id="modalEditDigital{{ $berkas->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('berkas-digital.update', $berkas) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="modal-content"
                  novalidate>
                @csrf
                @method('PUT')
                <input type="hidden" name="book_id" value="{{ $book->id }}">

                <div class="modal-header bg-white">
                    <h5 class="modal-title fw-bold">Perbarui Berkas Digital</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body bg-white">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Ganti dengan Upload File (PDF / EPUB)</label>
                        <input type="file"
                               name="file_berkas"
                               accept=".pdf,.epub"
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Atau Gunakan Tautan URL PDF</label>
                        <input type="url"
                               name="url_berkas"
                               class="form-control"
                               value="{{ $isExternalUrl ? $filePath : '' }}"
                               placeholder="https://contoh.com/dokumen.pdf">
                        <div class="form-text">Isi salah satu saja (File atau URL). Kosongkan keduanya jika tidak ingin mengubah sumber berkas.</div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-medium">Keterangan / Catatan (Opsional)</label>
                        <input type="text"
                               name="keterangan"
                               class="form-control"
                               value="{{ $berkas->keterangan ?? '' }}"
                               placeholder="Contoh: Edisi Lengkap PDF">
                    </div>
                </div>
                <div class="modal-footer bg-white">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

<!-- Modal Tambah Eksemplar -->
<div class="modal fade" id="modalTambahEksemplar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('exemplars.store') }}" method="POST" class="modal-content" novalidate>
            @csrf
            <input type="hidden" name="book_id" value="{{ $book->id }}">

            <div class="modal-header bg-white">
                <h5 class="modal-title fw-bold">Tambah Eksemplar - {{ $book->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-white">
                <div class="mb-3">
                    <label class="form-label fw-medium">Kode Eksemplar Berikutnya (Otomatis)</label>
                    <input type="text"
                           class="form-control bg-light fw-semibold text-primary font-monospace"
                           value="{{ \App\Models\ExemplarBook::generatePreviewCode($book) }}"
                           readonly>
                    <div class="form-text">
                        Format otomatis: <strong>3 Inisial Judul</strong> - <strong>3 Digit ISBN / Acak</strong> - <strong>3 Digit Urutan</strong> (tidak dapat diubah).
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Jumlah Eksemplar <span class="text-danger">*</span></label>
                        <input type="number"
                               name="jumlah"
                               class="form-control @error('jumlah') is-invalid @enderror"
                               value="{{ old('jumlah', 1) }}"
                               min="1"
                               max="500"
                               required>
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Status Awal <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="available" {{ old('status', 'available') === 'available' ? 'selected' : '' }}>Tersedia</option>
                            <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>Perawatan</option>
                            <option value="lost" {{ old('status') === 'lost' ? 'selected' : '' }}>Hilang</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Lokasi Rak</label>
                    <select name="rak_id" class="form-select @error('rak_id') is-invalid @enderror">
                        <option value="">-- Pilih Lokasi Rak (Opsional) --</option>
                        @foreach($raks as $rak)
                            <option value="{{ $rak->id }}" {{ old('rak_id') == $rak->id ? 'selected' : '' }}>
                                {{ $rak->kode_rak }} - {{ $rak->nama_rak }}
                            </option>
                        @endforeach
                    </select>
                    @error('rak_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-0">
                    <label class="form-label fw-medium">Kondisi Fisik (Opsional)</label>
                    <input type="text"
                           name="kondisi"
                           class="form-control @error('kondisi') is-invalid @enderror"
                           value="{{ old('kondisi', 'Baik') }}"
                           placeholder="Contoh: Baik">
                    @error('kondisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="modal-footer bg-white">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Eksemplar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Unggah / Tambah Berkas Digital -->
<div class="modal fade" id="modalTambahDigital" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('berkas-digital.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="modal-content"
              novalidate>
            @csrf
            <input type="hidden" name="book_id" value="{{ $book->id }}">

            <div class="modal-header bg-white">
                <h5 class="modal-title fw-bold">Tambah Berkas Digital - {{ $book->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-white">
                <div class="mb-3">
                    <label class="form-label fw-semibold d-block">Sumber Berkas Digital</label>
                    <div class="btn-group w-100" role="group">
                        <input type="radio" class="btn-check" name="sumber_digital" id="srcFile" value="file" {{ old('url_berkas') ? '' : 'checked' }}>
                        <label class="btn btn-outline-primary" for="srcFile">
                            <i class="bi bi-upload me-1"></i>Unggah File Lokal
                        </label>

                        <input type="radio" class="btn-check" name="sumber_digital" id="srcUrl" value="url" {{ old('url_berkas') ? 'checked' : '' }}>
                        <label class="btn btn-outline-primary" for="srcUrl">
                            <i class="bi bi-link-45deg me-1"></i>Tautan URL PDF
                        </label>
                    </div>
                </div>

                <div class="mb-3 {{ old('url_berkas') ? 'd-none' : '' }}" id="groupFileBerkas">
                    <label class="form-label">Pilih File E-Book (PDF / EPUB)</label>
                    <input type="file"
                           name="file_berkas"
                           id="inputFileBerkas"
                           accept=".pdf,.epub"
                           class="form-control @error('file_berkas') is-invalid @enderror">
                    <div class="form-text">Cocok untuk file ukuran kecil–sedang (maks. 50 MB).</div>
                    @error('file_berkas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 {{ old('url_berkas') ? '' : 'd-none' }}" id="groupUrlBerkas">
                    <label class="form-label">Tautan URL ke File PDF</label>
                    <input type="url"
                           name="url_berkas"
                           id="inputUrlBerkas"
                           class="form-control @error('url_berkas') is-invalid @enderror"
                           value="{{ old('url_berkas') }}"
                           placeholder="https://drive.google.com/file/d/... atau https://domain.com/buku.pdf">
                    <div class="form-text">Direkomendasikan untuk file PDF berukuran besar agar hemat penyimpanan.</div>
                    @error('url_berkas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-0">
                    <label class="form-label">Keterangan / Catatan (Opsional)</label>
                    <input type="text"
                           name="keterangan"
                           class="form-control @error('keterangan') is-invalid @enderror"
                           value="{{ old('keterangan') }}"
                           placeholder="Contoh: Versi Digital Resmi / Google Drive">
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="modal-footer bg-white">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Simpan Berkas
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Toggle Sumber Berkas Digital (File Lokal vs URL)
        const srcFile = document.getElementById('srcFile');
        const srcUrl = document.getElementById('srcUrl');
        const groupFile = document.getElementById('groupFileBerkas');
        const groupUrl = document.getElementById('groupUrlBerkas');
        const inputFile = document.getElementById('inputFileBerkas');
        const inputUrl = document.getElementById('inputUrlBerkas');

        function toggleDigitalSource() {
            if (srcUrl && srcUrl.checked) {
                groupFile.classList.add('d-none');
                groupUrl.classList.remove('d-none');
                if (inputFile) inputFile.value = '';
            } else {
                groupUrl.classList.add('d-none');
                groupFile.classList.remove('d-none');
                if (inputUrl) inputUrl.value = '';
            }
        }

        if (srcFile && srcUrl) {
            srcFile.addEventListener('change', toggleDigitalSource);
            srcUrl.addEventListener('change', toggleDigitalSource);
        }

        // 2. Hapus Sekaligus (Bulk Delete) Eksemplar
        const checkAll = document.getElementById('checkAllExemplars');
        const btnHapus = document.getElementById('btnHapusTerpilih');
        const jumlahSpan = document.getElementById('jumlahTerpilih');
        const bulkForm = document.getElementById('formBulkDeleteExemplar');
        const bulkInputs = document.getElementById('bulkDeleteInputs');

        function getCheckboxes() {
            return Array.from(document.querySelectorAll('.check-exemplar-item'));
        }

        function updateBulkUI() {
            const checkboxes = getCheckboxes();
            const checked = checkboxes.filter(cb => cb.checked);

            if (jumlahSpan) jumlahSpan.textContent = checked.length;

            if (btnHapus) {
                btnHapus.disabled = checked.length === 0;
            }

            if (checkAll && checkboxes.length > 0) {
                checkAll.checked = checked.length === checkboxes.length;
                checkAll.indeterminate = checked.length > 0 && checked.length < checkboxes.length;
            }
        }

        if (checkAll) {
            checkAll.addEventListener('change', function () {
                getCheckboxes().forEach(cb => {
                    cb.checked = checkAll.checked;
                });
                updateBulkUI();
            });
        }

        document.addEventListener('change', function (e) {
            if (e.target.classList.contains('check-exemplar-item')) {
                updateBulkUI();
            }
        });

        if (btnHapus && bulkForm && bulkInputs) {
            btnHapus.addEventListener('click', function () {
                const checked = getCheckboxes().filter(cb => cb.checked);
                if (checked.length === 0) return;

                const confirmAction = () => {
                    bulkInputs.innerHTML = '';
                    checked.forEach(cb => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'exemplar_ids[]';
                        input.value = cb.value;
                        bulkInputs.appendChild(input);
                    });
                    bulkForm.submit();
                };

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hapus Sekaligus?',
                        text: 'Yakin ingin menghapus ' + checked.length + ' eksemplar yang dipilih?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!', 
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            confirmAction();
                        }
                    });
                } else if (confirm('Yakin ingin menghapus ' + checked.length + ' eksemplar yang dipilih?')) {
                    confirmAction();
                }
            });
        }
    });
</script>

@if(request()->boolean('add_exemplar') || $errors->hasAny(['jumlah', 'rak_id', 'status', 'kondisi']))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new bootstrap.Modal(document.getElementById('modalTambahEksemplar')).show();
        });
    </script>
@endif

@if(request()->boolean('add_digital') || $errors->hasAny(['file_berkas', 'url_berkas', 'file', 'berkas']))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new bootstrap.Modal(document.getElementById('modalTambahDigital')).show();
        });
    </script>
@endif
@endsection