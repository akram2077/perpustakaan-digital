@extends('layouts.app')

@section('title', 'Edit Buku')
@section('page-title', 'Edit Data Buku')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-warning"></i>Form Edit Buku</h6>
        <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <!-- Judul Buku -->
                <div class="col-md-8">
                    <label for="title" class="form-label fw-medium">Judul Buku <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control @error('title') is-invalid @enderror"
                           id="title"
                           name="title"
                           value="{{ old('title', $book->title) }}"
                           maxlength="200"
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
                           value="{{ old('isbn', $book->isbn) }}"
                           maxlength="20">
                    @error('isbn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Penerbit -->
                <div class="col-md-4">
                    <label for="publisher_id" class="form-label fw-medium">Penerbit <span class="text-danger">*</span></label>
                    <select class="form-select @error('publisher_id') is-invalid @enderror" id="publisher_id" name="publisher_id" required>
                        <option value="">-- Pilih Penerbit --</option>
                        @foreach($publishers as $publisher)
                            <option value="{{ $publisher->id }}"
                                {{ old('publisher_id', $book->publisher_id) == $publisher->id ? 'selected' : '' }}>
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
                           value="{{ old('publication_year', $book->publication_year) }}"
                           min="1901"
                           max="{{ date('Y') + 1 }}">
                    @error('publication_year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Jumlah Halaman -->
                <div class="col-md-2">
                    <label for="jumlah_halaman" class="form-label fw-medium">Halaman <span class="text-danger">*</span></label>
                    <input type="number"
                           class="form-control @error('jumlah_halaman') is-invalid @enderror"
                           id="jumlah_halaman"
                           name="jumlah_halaman"
                           value="{{ old('jumlah_halaman', $book->jumlah_halaman) }}"
                           min="1"
                           required>
                    @error('jumlah_halaman')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Bahasa -->
                <div class="col-md-2">
                    <label for="bahasa" class="form-label fw-medium">Bahasa <span class="text-danger">*</span></label>
                    <select class="form-select @error('bahasa') is-invalid @enderror" id="bahasa" name="bahasa" required>
                        @foreach(['Indonesia', 'Inggris', 'Lainnya'] as $lang)
                            <option value="{{ $lang }}" {{ old('bahasa', $book->bahasa) === $lang ? 'selected' : '' }}>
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
                           value="{{ old('edisi', $book->edisi) }}"
                           maxlength="50">
                    @error('edisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Penulis -->
                <div class="col-md-6">
                    <label for="authors" class="form-label fw-medium">Penulis <span class="text-danger">*</span></label>
                    <select class="form-select @error('authors') is-invalid @enderror"
                            id="authors"
                            name="authors[]"
                            multiple
                            size="5"
                            required>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}"
                                {{ in_array($author->id, old('authors', $selectedAuthors)) ? 'selected' : '' }}>
                                {{ $author->nama_penulis }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Tahan tombol <kbd>Ctrl</kbd> untuk memilih lebih dari satu penulis.</div>
                    @error('authors')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kategori -->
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
                                {{ in_array($category->id, old('categories', $selectedCategories)) ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Tahan tombol <kbd>Ctrl</kbd> untuk memilih lebih dari satu kategori.</div>
                    @error('categories')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div class="col-md-8">
                    <label for="description" class="form-label fw-medium">Deskripsi / Sinopsis</label>
                    <textarea class="form-control @error('description') is-invalid @enderror"
                              id="description"
                              name="description"
                              rows="4">{{ old('description', $book->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Cover Image -->
                <div class="col-md-4">
                    <label for="cover_image" class="form-label fw-medium">Ganti Gambar Sampul</label>
                    <input type="file"
                           class="form-control @error('cover_image') is-invalid @enderror"
                           id="cover_image"
                           name="cover_image"
                           accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">Biarkan kosong jika tidak ingin mengganti sampul.</div>
                    @error('cover_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if($book->cover_image)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $book->cover_image) }}"
                                 alt="Cover Saat Ini"
                                 class="rounded border"
                                 style="height: 90px;">
                        </div>
                    @endif
                </div>
            </div>

            <!-- Pilihan Penulis -->
<div class="mb-3">
    <label for="authors" class="form-label">Penulis</label>
    <select name="authors[]"
            id="authors"
            multiple
            data-placeholder="Cari dan pilih penulis..."
            class="form-select select-search @error('authors') is-invalid @enderror">
        @foreach($authors as $author)
            <option value="{{ $author->id }}"
                {{ in_array($author->id, old('authors', $selectedAuthors ?? [])) ? 'selected' : '' }}>
                {{ $author->nama_penulis }}
            </option>
        @endforeach
    </select>
    @error('authors')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<!-- Pilihan Kategori -->
<div class="mb-3">
    <label for="categories" class="form-label">Kategori</label>
    <select name="categories[]"
            id="categories"
            multiple
            data-placeholder="Cari dan pilih kategori..."
            class="form-select select-search @error('categories') is-invalid @enderror">
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ in_array($category->id, old('categories', $selectedCategories ?? [])) ? 'selected' : '' }}>
                {{ $category->nama_kategori }}
            </option>
        @endforeach
    </select>
    @error('categories')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('books.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Perbarui Buku
                </button>
            </div>
        </form>
    </div>
</div>
@endsection