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
                <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-2 border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle fs-5 text-secondary"></i>
                    <span class="d-none d-sm-inline fw-medium">{{ auth()->user()->nama_lengkap }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <div class="dropdown-header">
                            <div class="fw-semibold text-dark">{{ auth()->user()->nama_lengkap }}</div>
                            <small class="text-muted">{{ auth()->user()->email }}</small>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        @if(Route::has('logout'))
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                </button>
                            </form>
                        @else
                            <a class="dropdown-item text-danger" href="#">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar
                            </a>
                        @endif
                    </li>
                </ul>
            </div>
        @else
            <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">Mode Pratinjau</span>
        @endauth
    </div>
</header>