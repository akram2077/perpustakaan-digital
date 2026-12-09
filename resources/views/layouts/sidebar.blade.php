@php
    $userRole = auth()->check() && auth()->user()->role ? auth()->user()->role->name_role : 'admin';
@endphp

<aside class="sidebar" id="appSidebar">
    <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/') }}" class="sidebar-brand">
        <i class="bi bi-book-half text-primary fs-4"></i>
        <span>PerpusDigital</span>
    </a>

    <div class="sidebar-menu">
        <ul class="nav flex-column">
            <!-- Menu Umum -->
            <li class="nav-item">
                <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}"
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Katalog & Perpustakaan Digital (Semua Role) -->
            <li class="sidebar-heading">Perpustakaan Digital</li>
            <li class="nav-item">
                <a href="{{ Route::has('katalog.index') ? route('katalog.index') : '#' }}"
                   class="nav-link {{ request()->routeIs('katalog.*') ? 'active' : '' }}">
                    <i class="bi bi-collection"></i>
                    <span>Katalog Buku</span>
                </a>
            </li>

            @if($userRole === 'anggota')
                <li class="sidebar-heading">Aktivitas Saya</li>
                <li class="nav-item">
                    <a href="{{ Route::has('anggota.riwayat') ? route('anggota.riwayat') : '#' }}"
                       class="nav-link {{ request()->routeIs('anggota.riwayat') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i>
                        <span>Riwayat Peminjaman</span>
                    </a>
                </li>
            @endif

            <!-- Master Data (Admin & Petugas) -->
            @if(in_array($userRole, ['admin', 'petugas']))
                <li class="sidebar-heading">Master Data</li>
                <li class="nav-item">
                    <a href="{{ Route::has('books.index') ? route('books.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                        <i class="bi bi-book"></i>
                        <span>Data Buku</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ Route::has('exemplars.index') ? route('exemplars.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('exemplars.*') ? 'active' : '' }}">
                        <i class="bi bi-upc-scan"></i>
                        <span>Eksemplar Buku</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ Route::has('berkas-digital.index') ? route('berkas-digital.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('berkas-digital.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-pdf"></i>
                        <span>Berkas Digital</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ Route::has('categories.index') ? route('categories.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ Route::has('authors.index') ? route('authors.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('authors.*') ? 'active' : '' }}">
                        <i class="bi bi-pen"></i>
                        <span>Penulis</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ Route::has('publishers.index') ? route('publishers.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('publishers.*') ? 'active' : '' }}">
                        <i class="bi bi-building"></i>
                        <span>Penerbit</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ Route::has('raks.index') ? route('raks.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('raks.*') ? 'active' : '' }}">
                        <i class="bi bi-bookshelf"></i>
                        <span>Rak Buku</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ Route::has('members.index') ? route('members.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span>Data Anggota</span>
                    </a>
                </li>

                <!-- Sirkulasi & Transaksi (Admin & Petugas) -->
                <li class="sidebar-heading">Sirkulasi &amp; Transaksi</li>
                <li class="nav-item">
                    <a href="{{ Route::has('peminjaman.index') ? route('peminjaman.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Peminjaman</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ Route::has('pengembalian.index') ? route('pengembalian.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
                        <i class="bi bi-box-arrow-in-down-left"></i>
                        <span>Pengembalian</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ Route::has('denda.index') ? route('denda.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('denda.*') ? 'active' : '' }}">
                        <i class="bi bi-cash-coin"></i>
                        <span>Manajemen Denda</span>
                    </a>
                </li>
            @endif

         <!-- Administrasi Sistem (Khusus Admin) -->
            @if($userRole === 'admin')
                <li class="sidebar-heading">Administrasi Sistem</li>
                <li class="nav-item">
                    <a href="{{ Route::has('users.index') ? route('users.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear"></i>
                        <span>Manajemen Pengguna</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ Route::has('laporan.index') ? route('laporan.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                        <span>Laporan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ Route::has('trash.index') ? route('trash.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('trash.*') ? 'active' : '' }}">
                        <i class="bi bi-trash3"></i>
                        <span>Data Terhapus</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>
</aside>