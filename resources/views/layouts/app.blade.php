<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Perpustakaan Digital</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Tom Select Bootstrap 5 Theme (harus setelah Bootstrap CSS) -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">

    {{-- Favicon Dinamis per Halaman (Default: Ikon Buku Biru) --}}
    <link rel="icon" type="image/svg+xml" href="@yield('favicon', "data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%230d6efd'><path d='M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783'/></svg>")">

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
            --sidebar-active: #2563eb;
            --body-bg: #f1f5f9;
        }

        body {
            background-color: var(--body-bg);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            z-index: 1040;
            transition: transform 0.3s ease-in-out;
        }

        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            font-size: 1.15rem;
            font-weight: 700;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            flex-shrink: 0;
        }

        .sidebar-menu {
            flex: 1;
            overflow-y: auto;
            padding: 0.75rem 0.75rem 1.5rem;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }

        .sidebar-heading {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            padding: 0.75rem 0.75rem 0.35rem;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 0.6rem 0.9rem;
            border-radius: 0.5rem;
            margin-bottom: 0.2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.92rem;
            transition: all 0.2s;
        }

        .sidebar .nav-link:hover {
            background-color: var(--sidebar-hover);
            color: #ffffff;
        }

        .sidebar .nav-link.active {
            background-color: var(--sidebar-active);
            color: #ffffff;
            font-weight: 600;
        }

        .sidebar .nav-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        /* Main Content Area */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease-in-out;
        }

        .top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .content-area {
            padding: 1.5rem;
            flex-grow: 1;
        }

        .app-footer {
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 1rem 1.5rem;
            font-size: 0.875rem;
            color: #64748b;
        }

        /* Responsive Mobile Overlay */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.5);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .sidebar-backdrop.show {
                display: block;
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Backdrop untuk Mobile -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Navbar -->
        @include('layouts.navbar')

        <!-- Content -->
        <main class="content-area">
            <div class="container-fluid px-0">
                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        @include('layouts.footer')
    </div>

    <!-- Bootstrap 5.3 JS Bundle, Tom Select & GSAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

    <!-- Global UI Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Toggle Sidebar Mobile
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggleBtn');

            function toggleSidebar() {
                sidebar?.classList.toggle('show');
                backdrop?.classList.toggle('show');
            }

            if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
            if (backdrop) backdrop.addEventListener('click', toggleSidebar);

            // 2. Animasi GSAP Smooth saat Halaman Dibuka
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
                const tl = gsap.timeline({ defaults: { ease: 'power2.out' } });

                // Fade-in halus pada area konten utama
                tl.from('.content-area', {
                    opacity: 0,
                    y: 12,
                    duration: 0.35,
                    clearProps: 'transform,opacity'
                });

                // Animasi berurutan (stagger) untuk kartu / widget di dalam halaman
                const cards = document.querySelectorAll('.content-area .card, .content-area .book-store-card');
                if (cards.length > 0) {
                    tl.from(cards, {
                        opacity: 0,
                        y: 16,
                        duration: 0.4,
                        stagger: 0.05,
                        clearProps: 'transform,opacity'
                    }, '-=0.2');
                }

                // Animasi baris tabel jika ada
                const tableRows = document.querySelectorAll('.content-area tbody tr');
                if (tableRows.length > 0 && tableRows.length <= 25) {
                    tl.from(tableRows, {
                        opacity: 0,
                        y: 8,
                        duration: 0.3,
                        stagger: 0.025,
                        clearProps: 'transform,opacity'
                    }, '-=0.25');
                }
            }

            // 3. Inisialisasi Tom Select (Dropdown Pencarian Penulis & Kategori)
            document.querySelectorAll('.select-search').forEach(function (el) {
                new TomSelect(el, {
                    plugins: ['remove_button'],
                    placeholder: el.getAttribute('data-placeholder') || 'Ketik untuk mencari...',
                    maxOptions: null
                });
            });

            // 4. Nonaktifkan Validasi Bawaan Browser & Anti-Spam Double Submit
            document.querySelectorAll('form').forEach(function (form) {
                form.setAttribute('novalidate', true);

                if (!form.classList.contains('form-delete') && form.method.toUpperCase() !== 'GET') {
                    form.addEventListener('submit', function (e) {
                        if (form.dataset.submitting === 'true') {
                            e.preventDefault();
                            return;
                        }

                        form.dataset.submitting = 'true';

                        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
                            btn.disabled = true;
                            if (btn.tagName === 'BUTTON') {
                                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Menyimpan...';
                            }
                        });
                    });
                }
            });
        });
    </script>

    <!-- SweetAlert2 Global Notification & Delete Confirmation -->
    @include('partials.sweetalert')
    @stack('scripts')
</body>
</html>