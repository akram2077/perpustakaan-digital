<header class="top-navbar d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" id="sidebarToggleBtn" aria-label="Toggle Menu">
            <i class="bi bi-list fs-5"></i>
        </button>
        <h5 class="mb-0 fw-semibold text-dark">@yield('page-title', 'Dashboard')</h5>
    </div>

    <div class="d-flex align-items-center gap-3">
        @auth
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle text-uppercase px-2 py-1">
                {{ auth()->user()->role->name_role ?? 'User' }}
            </span>

            <div class="dropdown">
                <button class="btn btn-light border dropdown-toggle d-flex align-items-center gap-2 py-1 px-2"
                        type="button"
                        id="userMenuDropdown"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <i class="bi bi-person-circle fs-5 text-secondary"></i>
                    <span class="fw-medium text-dark d-none d-sm-inline">{{ Auth::user()->nama_lengkap }}</span>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2"
                    aria-labelledby="userMenuDropdown"
                    style="min-width: 230px;">
                    <li class="px-3 py-2">
                        <div class="fw-bold text-dark">{{ Auth::user()->nama_lengkap }}</div>
                        <div class="small text-muted">{{ Auth::user()->email }}</div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('account.profile') }}">
                            <i class="bi bi-person-gear text-primary"></i>
                            <span>Profil &amp; Keamanan Akun</span>
                        </a>
                    </li>
                    @if(Auth::user()->role && Auth::user()->role->name_role === 'admin')
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('users.index') }}">
                                <i class="bi bi-shield-lock text-primary"></i>
                                <span>Kelola Akun Admin/Petugas</span>
                            </a>
                        </li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="form-logout">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        @else
            <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">Mode Pratinjau</span>
        @endauth
    </div>
</header>