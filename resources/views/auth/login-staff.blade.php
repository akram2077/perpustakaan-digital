<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas & Admin - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #090d16;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            padding: 1.5rem;
        }
        .login-card {
            max-width: 960px;
            width: 100%;
            border-radius: 1.25rem;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.65);
        }
        .brand-panel {
            background: linear-gradient(145deg, #1e293b 0%, #0f172a 100%);
            color: #ffffff;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }
        .feature-pill {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .form-panel {
            background: #ffffff;
            padding: 3rem 2.75rem;
        }
    </style>
</head>
<body>
    <div class="login-card row g-0">
        <!-- Panel Kiri -->
        <div class="col-lg-5 brand-panel">
            <div>
                <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-3 p-2 mb-4" style="width: 46px; height: 46px;">
                    <i class="bi bi-shield-lock-fill fs-4"></i>
                </div>
                <h2 class="fw-bold mb-3">Panel Manajemen Perpustakaan</h2>
                <p class="text-white-50 small lh-base mb-4">
                    Akses khusus Administrator dan Petugas untuk pengelolaan katalog buku, sirkulasi peminjaman, denda, dan pelaporan sistem.
                </p>

                <div class="d-flex flex-column gap-2">
                    <div class="feature-pill">
                        <i class="bi bi-bookshelf text-warning"></i>
                        <span>Manajemen Buku, Eksemplar & Rak</span>
                    </div>
                    <div class="feature-pill">
                        <i class="bi bi-arrow-left-right text-warning"></i>
                        <span>Sirkulasi Peminjaman & Pengembalian</span>
                    </div>
                    <div class="feature-pill">
                        <i class="bi bi-bar-chart-line text-warning"></i>
                        <span>Laporan Statistik & Administrasi User</span>
                    </div>
                </div>
            </div>

            <div class="small text-white-50 mt-4">
                &copy; {{ date('Y') }} PerpusDigital &bull; Portal Staf & Admin
            </div>
        </div>

        <!-- Panel Kanan (Form Login Petugas & Admin) -->
        <div class="col-lg-7 form-panel d-flex flex-column justify-content-center">
            <div class="mb-4">
                <span class="badge bg-dark text-warning rounded-pill px-3 py-1 mb-2">
                    <i class="bi bi-key-fill me-1"></i> Portal Petugas & Admin
                </span>
                <h3 class="fw-bold text-dark mb-1">Autentikasi Pengelola</h3>
                <p class="text-muted small mb-0">Masuk menggunakan akun Petugas atau Administrator yang berwenang.</p>
            </div>

            <form action="{{ route('login.staff.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-dark">Email Petugas / Admin</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="staf@perpustakaan.id"
                               required
                               autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold text-dark">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                        <input type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               id="password"
                               name="password"
                               placeholder="Masukkan kata sandi"
                               required>
                        <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard Pengelola
                </button>
            </form>

            <!-- Navigasi kembali ke Login Anggota -->
            <div class="mt-4 pt-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <span class="small text-muted">Masuk sebagai anggota perpustakaan?</span>
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary px-3">
                    <i class="bi bi-person me-1"></i> Login Anggota
                </a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const pwd = document.getElementById('password');
            const icon = this.querySelector('i');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    </script>

    @include('partials.sweetalert')
</body>
</html>