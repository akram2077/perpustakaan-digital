<?php
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\AnggotaPortalController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BerkasDigitalController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\ExemplarBookController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\RakBookController;
use App\Http\Controllers\TrashController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Redirect halaman awal sesuai role pengguna
Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    /** @var \App\Models\User $user */
    $user = Auth::user();

    return $user->isAnggota()
        ? redirect()->route('katalog.index')
        : redirect()->route('dashboard');
});

// Route Autentikasi (Hanya untuk tamu / belum login)
Route::middleware('guest')->group(function () {
    // Halaman Login Khusus Anggota (Utama)
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');
    // Halaman Login Khusus Petugas & Admin
    Route::get('/login/staff', [LoginController::class, 'showStaffLoginForm'])->name('login.staff');
    Route::post('/login/staff', [LoginController::class, 'loginStaff'])->name('login.staff.post');
});

// Route Terproteksi (Wajib Login - Semua Role)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Pengaturan Profil & Kata Sandi Akun Sendiri (Semua Role)
    Route::get('/profil-akun', [ProfileController::class, 'profile'])->name('account.profile');
    Route::put('/profil-akun', [ProfileController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/profil-akun/password', [ProfileController::class, 'updatePassword'])->name('account.password.update');

    // Dashboard (Jika anggota mengakses, otomatis diarahkan ke katalog)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Katalog Buku & Baca/Unduh E-Book (Semua Role)
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
    Route::get('/katalog/{book}', [KatalogController::class, 'show'])->name('katalog.show');
    Route::get('/berkas-digital/{berkasDigital}/read', [BerkasDigitalController::class, 'read'])
        ->name('berkas-digital.read');
    Route::get('/berkas-digital/{berkasDigital}/download', [BerkasDigitalController::class, 'download'])
        ->name('berkas-digital.download');

    // Portal Khusus Anggota
    Route::middleware('role:anggota')->group(function () {
        Route::get('/riwayat-saya', [AnggotaPortalController::class, 'riwayat'])->name('anggota.riwayat');
    });

    // Route Master Data & Sirkulasi (Admin & Petugas)
    Route::middleware('role:admin,petugas')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('authors', AuthorController::class)->except(['show']);
        Route::resource('publishers', PublisherController::class)->except(['show']);
        Route::resource('raks', RakBookController::class)->except(['show']);

        // Lookup Google Books API (harus sebelum resource books)
        Route::get('/books/google-lookup', [BookController::class, 'lookupGoogleBooks'])
            ->name('books.google-lookup');
        Route::resource('books', BookController::class);

        // Hapus sekaligus eksemplar (harus sebelum resource exemplars)
        Route::delete('/exemplars/bulk-destroy', [ExemplarBookController::class, 'bulkDestroy'])
            ->name('exemplars.bulk-destroy');
        Route::resource('exemplars', ExemplarBookController::class)->except(['show']);

        Route::resource('members', MemberController::class);
        Route::resource('berkas-digital', BerkasDigitalController::class)->except(['show']);

        // Transaksi Peminjaman, Pengembalian & Denda
        Route::resource('peminjaman', PeminjamanController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
        Route::resource('pengembalian', PengembalianController::class)->only(['index', 'create', 'store', 'show']);
        Route::get('/denda', [DendaController::class, 'index'])->name('denda.index');
        Route::patch('/denda/{denda}/lunasi', [PengembalianController::class, 'lunasiDenda'])->name('denda.lunasi');
    });

    // Route Administrasi Sistem & Laporan (Khusus Admin)
    Route::middleware('role:admin')->group(function () {
        Route::resource('petugas', PetugasController::class)->except(['show'])->parameters(['petugas' => 'petugas']);
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

        // Manajemen Data Terhapus (Soft Delete / Recycle Bin)
        Route::prefix('trash')->name('trash.')->group(function () {
            Route::get('/', [TrashController::class, 'index'])->name('index');
            Route::post('/{module}/{id}/restore', [TrashController::class, 'restore'])->name('restore');
            Route::post('/{module}/restore-all', [TrashController::class, 'restoreAll'])->name('restore-all');
            Route::delete('/{module}/{id}/force-delete', [TrashController::class, 'forceDelete'])->name('force-delete');
        });
    });
});