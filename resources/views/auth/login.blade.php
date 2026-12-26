<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Anggota - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0b1120;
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
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .brand-panel {
            background: linear-gradient(145deg, #1d4ed8 0%, #1e3a8a 100%);
            color: #ffffff;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .feature-pill {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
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
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #94a3b8;
            font-size: 0.8rem;
            margin: 1.25rem 0;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }
        .divider span {
            padding: 0 0.75rem;
        }
        .btn-google {
            background-color: #ffffff;
            color: #1e293b;
            border: 1px solid #cbd5e1;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .btn-google:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }
    </style>
</head>
<body>
    <div class="login-card row g-0">
        <!-- Panel Kiri -->
        <div class="col-lg-5 brand-panel">
            <div>
                <div class="d-inline-flex align-items-center justify-content-center bg-white text-primary rounded-3 p-2 mb-4" style="width: 46px; height: 46px;">
                    <i class="bi bi-book-half fs-4"></i>
                </div>
                <h2 class="fw-bold mb-3">Perpustakaan Digital</h2>
                <p class="text-white-50 small lh-base mb-4">
                    Portal layanan mandiri anggota untuk menjelajahi katalog koleksi fisik, membaca e-book digital, dan memantau riwayat peminjaman.
                </p>

                <div class="d-flex flex-column gap-2">
                    <div class="feature-pill">
                        <i class="bi bi-search"></i>
                        <span>Katalog Koleksi & Pelacakan Rak</span>
                    </div>
                    <div class="feature-pill">
                        <i class="bi bi-journal-bookmark"></i>
                        <span>Pantau Status Pinjaman & Jatuh Tempo</span>
                    </div>
                    <div class="feature-pill">
                        <i class="bi bi-file-earmark-pdf"></i>
                        <span>Akses Baca & Unduh E-Book Online</span>
                    </div>
                </div>
            </div>

            <div class="small text-white-50 mt-4">
                &copy; {{ date('Y') }} PerpusDigital &bull; Portal Anggota
            </div>
        </div>

        <!-- Panel Kanan (Form Login Anggota) -->
        <div class="col-lg-7 form-panel d-flex flex-column justify-content-center">
            <div class="mb-4">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 mb-2">
                    <i class="bi bi-person-badge me-1"></i> Portal Anggota
                </span>
                <h3 class="fw-bold text-dark mb-1">Selamat Datang Kembali</h3>
                <p class="text-muted small mb-0">Silakan masuk menggunakan akun anggota terdaftar Anda untuk melanjutkan.</p>
            </div>

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-dark">Alamat Email Anggota</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@perpustakaan.id"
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

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk sebagai Anggota
                </button>
            </form>

            <!-- Divider & Tombol Login Google -->
            <div class="divider">
                <span>atau</span>
            </div>

            <a href="{{ route('google.login') }}" class="btn btn-google w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"/>
                    <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"/>
                    <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"/>
                    <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"/>
                </svg>
                <span>Masuk dengan Google</span>
            </a>

            <!-- Pindah ke Login Petugas & Admin -->
            <div class="mt-4 pt-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <span class="small text-muted">Anda petugas atau administrator?</span>
                <a href="{{ route('login.staff') }}" class="btn btn-sm btn-outline-dark px-3">
                    <i class="bi bi-shield-lock me-1"></i> Login Petugas & Admin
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