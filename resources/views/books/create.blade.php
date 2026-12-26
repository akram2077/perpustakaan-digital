@extends('layouts.app')

@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Data Buku Baru')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-primary"></i>Form Tambah Buku</h6>
        <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="border rounded bg-light p-3 mb-4">
    <label for="googleBookQuery" class="form-label fw-semibold small mb-2">
        <i class="bi bi-google me-1 text-primary"></i>Isi Otomatis dari Google Books (Opsional)
    </label>
    <div class="input-group">
        <input type="text"
               id="googleBookQuery"
               class="form-control"
               placeholder="Ketik ISBN (contoh: 9786020332956) atau judul buku...">
        <button type="button" id="btnCariGoogleBook" class="btn btn-outline-primary">
            <i class="bi bi-search me-1"></i>Cari &amp; Isi Otomatis
        </button>
    </div>
    <div id="googleBookStatus" class="form-text mt-1"></div>
</div>

            <div class="row g-3">
                <!-- Judul Buku -->
                <div class="col-md-8">
                    <label for="title" class="form-label fw-medium">Judul Buku <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control @error('title') is-invalid @enderror"
                           id="title"
                           name="title"
                           value="{{ old('title') }}"
                           maxlength="200"
                           placeholder="Masukkan judul lengkap buku"
                           required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- ISBN -->
                <div class="col-md-4">
                    <label for="isbn" class="form-label fw-medium">ISBN</label>
                    <input type="text"
                           class="form-control @error('isbn') is-invalid @enderror"
                           id="isbn"
                           name="isbn"
                           value="{{ old('isbn') }}"
                           maxlength="20"
                           placeholder="Contoh: 978-602-03-1234-5">
                    @error('isbn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Penerbit -->
                <div class="col-md-4">
                    <label for="publisher_id" class="form-label fw-medium">Penerbit</label>
                    <select name="publisher_id"
                            id="publisher_id"
                            class="form-select @error('publisher_id') is-invalid @enderror">
                        <option value="">-- Pilih Penerbit --</option>
                        @foreach($publishers as $publisher)
                            <option value="{{ $publisher->id }}" {{ old('publisher_id') == $publisher->id ? 'selected' : '' }}>
                                {{ $publisher->nama_penerbit }}
                            </option>
                        @endforeach
                    </select>
                    @error('publisher_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tahun Terbit -->
                <div class="col-md-2">
                    <label for="publication_year" class="form-label fw-medium">Tahun Terbit</label>
                    <input type="number"
                           class="form-control @error('publication_year') is-invalid @enderror"
                           id="publication_year"
                           name="publication_year"
                           value="{{ old('publication_year') }}"
                           min="1901"
                           max="{{ date('Y') + 1 }}"
                           placeholder="{{ date('Y') }}">
                    @error('publication_year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Jumlah Halaman -->
                <div class="col-md-2">
                    <label for="jumlah_halaman" class="form-label fw-medium">Halaman</label>
                    <input type="number"
                           class="form-control @error('jumlah_halaman') is-invalid @enderror"
                           id="jumlah_halaman"
                           name="jumlah_halaman"
                           value="{{ old('jumlah_halaman') }}"
                           min="1"
                           placeholder="Opsional">
                    @error('jumlah_halaman')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Bahasa -->
                <div class="col-md-2">
                    <label for="bahasa" class="form-label fw-medium">Bahasa <span class="text-danger">*</span></label>
                    <select class="form-select @error('bahasa') is-invalid @enderror" id="bahasa" name="bahasa" required>
                        @foreach(['Indonesia', 'Inggris', 'Lainnya'] as $lang)
                            <option value="{{ $lang }}" {{ old('bahasa', 'Indonesia') === $lang ? 'selected' : '' }}>
                                {{ $lang }}
                            </option>
                        @endforeach
                    </select>
                    @error('bahasa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Edisi -->
                <div class="col-md-2">
                    <label for="edisi" class="form-label fw-medium">Edisi</label>
                    <input type="text"
                           class="form-control @error('edisi') is-invalid @enderror"
                           id="edisi"
                           name="edisi"
                           value="{{ old('edisi') }}"
                           maxlength="50"
                           placeholder="Cetakan ke-1">
                    @error('edisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Penulis (Multiple Select) -->
                <div class="col-md-6">
                    <label for="authors" class="form-label fw-medium">Penulis</label>
                    <select class="form-select @error('authors') is-invalid @enderror"
                            id="authors"
                            name="authors[]"
                            multiple
                            size="5">
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}"
                                {{ in_array($author->id, old('authors', [])) ? 'selected' : '' }}>
                                {{ $author->nama_penulis }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Tahan tombol <kbd>Ctrl</kbd> (Windows) untuk memilih lebih dari satu penulis.</div>
                    @error('authors')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kategori (Multiple Select) -->
                <div class="col-md-6">
                    <label for="categories" class="form-label fw-medium">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select @error('categories') is-invalid @enderror"
                            id="categories"
                            name="categories[]"
                            multiple
                            size="5"
                            required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ in_array($category->id, old('categories', [])) ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Tahan tombol <kbd>Ctrl</kbd> (Windows) untuk memilih lebih dari satu kategori.</div>
                    @error('categories')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Deskripsi / Sinopsis -->
                <div class="col-md-8">
                    <label for="description" class="form-label fw-medium">Deskripsi / Sinopsis</label>
                    <textarea class="form-control @error('description') is-invalid @enderror"
                              id="description"
                              name="description"
                              rows="4"
                              placeholder="Ringkasan isi buku...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Cover Image -->
                <div class="col-md-4">
                    <label for="cover_image" class="form-label fw-medium">Gambar Sampul (Cover)</label>
                    <input type="file"
                           class="form-control @error('cover_image') is-invalid @enderror"
                           id="cover_image"
                           name="cover_image"
                           accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">Format JPG, PNG, WEBP. Maksimal 2 MB.</div>
                    @error('cover_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="alert alert-info mt-4 mb-0 small">
                <i class="bi bi-info-circle me-1"></i>
                <strong>Catatan Stok:</strong> <code>total_stok</code> dan <code>stok_tersedia</code> otomatis bernilai <strong>0</strong> saat buku dibuat dan akan bertambah otomatis ketika Anda menambahkan eksemplar buku pada modul <strong>Eksemplar Buku</strong>.
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('books.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan Buku
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnCari = document.getElementById('btnCariGoogleBook');
    const inputQuery = document.getElementById('googleBookQuery');
    const statusText = document.getElementById('googleBookStatus');

    if (!btnCari || !inputQuery) return;

    async function fetchGoogleBook() {
        const q = inputQuery.value.trim();
        if (!q) {
            statusText.className = 'form-text mt-1 text-danger';
            statusText.textContent = 'Ketik ISBN atau judul buku terlebih dahulu.';
            return;
        }

        btnCari.disabled = true;
        statusText.className = 'form-text mt-1 text-muted';
        statusText.textContent = 'Mencari data buku di Google Books...';

        try {
            const url = `{{ route('books.google-lookup') }}?q=${encodeURIComponent(q)}`;
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();

            if (!res.ok) {
                statusText.className = 'form-text mt-1 text-danger';
                statusText.textContent = data.message || 'Buku tidak ditemukan.';
                return;
            }

            if (data.title) document.getElementById('title').value = data.title;
            if (data.isbn) document.getElementById('isbn').value = data.isbn;
            if (data.publication_year) document.getElementById('publication_year').value = data.publication_year;
            if (data.jumlah_halaman) document.getElementById('jumlah_halaman').value = data.jumlah_halaman;
            if (data.description) document.getElementById('description').value = data.description;
            if (data.bahasa) document.getElementById('bahasa').value = data.bahasa;

            let infoTambahan = [];
            if (data.publisher_name) infoTambahan.push('Penerbit: ' + data.publisher_name);
            if (data.authors_text) infoTambahan.push('Penulis: ' + data.authors_text);

            statusText.className = 'form-text mt-1 text-success';
            statusText.textContent = 'Data buku berhasil diisi otomatis.' +
                (infoTambahan.length ? ' (Info referensi — ' + infoTambahan.join(' | ') + ')' : '');
        } catch (err) {
            statusText.className = 'form-text mt-1 text-danger';
            statusText.textContent = 'Terjadi kesalahan saat menghubungi server.';
        } finally {
            btnCari.disabled = false;
        }
    }

    btnCari.addEventListener('click', fetchGoogleBook);
    inputQuery.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            fetchGoogleBook();
        }
    });
});
</script>
@endsection