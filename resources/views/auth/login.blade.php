<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - Perpustakaan Digital</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top left, #1e293b 0%, #0f172a 60%, #020617 100%);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .login-wrapper {
            width: 100%;
            max-width: 980px;
            background: #ffffff;
            border-radius: 1.25rem;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.55);
        }

        /* Panel Kiri (Branding & Informasi) */
        .login-banner {
            background: linear-gradient(145deg, #1d4ed8 0%, #1e3a8a 55%, #0f172a 100%);
            color: #ffffff;
            padding: 3rem 2.5rem;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .login-banner::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            top: -80px;
            right: -80px;
        }

        .login-banner::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.15);
            bottom: -70px;
            left: -60px;
        }

        .brand-badge {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(6px);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.65rem;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.65rem 0.9rem;
            border-radius: 0.75rem;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
        }

        .feature-item i {
            font-size: 1.15rem;
            color: #93c5fd;
        }

        /* Panel Kanan (Form Login) */
        .login-form-panel {
            padding: 3rem 2.75rem;
            background-color: #ffffff;
        }

        .form-control {
            padding: 0.65rem 0.9rem;
            border-color: #cbd5e1;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }

        .input-group-text {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #64748b;
        }

        .btn-login {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            padding: 0.72rem 1rem;
            font-weight: 600;
            letter-spacing: 0.01em;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }

        .demo-box {
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 0.75rem;
            padding: 0.9rem 1rem;
        }

        .demo-pill {
            cursor: pointer;
            transition: all 0.15s ease;
            font-size: 0.78rem;
        }

        .demo-pill:hover {
            background-color: #eff6ff !important;
            border-color: #2563eb !important;
            color: #1d4ed8 !important;
        }

        @media (max-width: 767.98px) {
            .login-banner {
                padding: 2rem 1.75rem;
            }
            .login-form-panel {
                padding: 2rem 1.75rem;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="row g-0">
        <!-- Kolom Kiri: Branding & Keunggulan Sistem -->
        <div class="col-lg-5 login-banner">
            <div class="position-relative z-1">
                <div class="brand-badge mb-4">
                    <i class="bi bi-book-half"></i>
                </div>
                <h2 class="fw-bold mb-2">Perpustakaan Digital</h2>
                <p class="text-white-50 mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                    Sistem Informasi Manajemen Perpustakaan Terpadu untuk pengelolaan koleksi fisik, sirkulasi, dan e-book digital.
                </p>

                <div class="d-flex flex-column gap-2 mt-4">
                    <div class="feature-item">
                        <i class="bi bi-journal-bookmark-fill"></i>
                        <span>Katalog Koleksi &amp; Pelacakan Rak</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-arrow-left-right"></i>
                        <span>Sirkulasi Peminjaman &amp; Denda Otomatis</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-file-earmark-pdf-fill"></i>
                        <span>Akses Baca &amp; Unduh E-Book Online</span>
                    </div>
                </div>
            </div>

            <div class="position-relative z-1 pt-4 mt-4 border-top border-white border-opacity-10 small text-white-50">
                &copy; {{ date('Y') }} PerpusDigital &bull; Versi 1.0
            </div>
        </div>

        <!-- Kolom Kanan: Form Login -->
        <div class="col-lg-7 login-form-panel d-flex flex-column justify-content-center">
            <div class="mb-4">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill mb-2">
                    <i class="bi bi-shield-lock me-1"></i>Portal Autentikasi
                </span>
                <h3 class="fw-bold text-dark mb-1">Selamat Datang Kembali</h3>
                <p class="text-muted small mb-0">Silakan masuk menggunakan akun terdaftar Anda untuk melanjutkan.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 px-3 small d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-exclamation-circle-fill fs-5"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger py-2 px-3 small d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-exclamation-circle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small text-dark">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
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
                    <label for="password" class="form-label fw-semibold small text-dark">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               id="password"
                               name="password"
                               placeholder="Masukkan kata sandi"
                               required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword" title="Tampilkan/Sembunyikan Sandi">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted" for="remember">
                            Ingat sesi saya
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-login w-100 rounded-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem
                </button>
            </form>

            <!-- Akun Uji Coba (Klik untuk Isi Otomatis) -->
            <div class="demo-box mt-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold text-dark">
                        <i class="bi bi-info-circle text-primary me-1"></i>Akun Uji Coba (Seeder)
                    </span>
                    <span class="text-muted" style="font-size: 0.72rem;">Klik peran untuk isi otomatis</span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button"
                            class="btn btn-sm bg-white border text-dark demo-pill flex-fill"
                            onclick="fillDemo('admin@perpus.test', 'password')">
                        <strong>Admin:</strong> admin@perpus.test
                    </button>
                    <button type="button"
                            class="btn btn-sm bg-white border text-dark demo-pill flex-fill"
                            onclick="fillDemo('petugas@perpus.test', 'password')">
                        <strong>Petugas:</strong> petugas@perpus.test
                    </button>
                    <button type="button"
                            class="btn btn-sm bg-white border text-dark demo-pill flex-fill"
                            onclick="fillDemo('anggota@perpus.test', 'password')">
                        <strong>Anggota:</strong> anggota@perpus.test
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle lihat/sembunyikan kata sandi
    document.getElementById('togglePassword').addEventListener('click', function () {
        const pwdInput = document.getElementById('password');
        const icon = document.getElementById('togglePasswordIcon');
        if (pwdInput.type === 'password') {
            pwdInput.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            pwdInput.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });

    // Isi otomatis email & password demo saat tombol akun diklik
    function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
</body>
</html>