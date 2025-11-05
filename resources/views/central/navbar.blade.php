<header class="app-header bg-primary">
    <nav class="navbar navbar-expand-lg navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
                <a class="nav-link topbartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                    <i class="ti ti-menu-2"></i>
                </a>
            </li>

            <li class="nav-item d-flex align-items-center">
                <div class="text-white fw-bold">
                    <span class="d-none d-md-inline fs-5">DOCU</span>
                </div>
            </li>
        </ul>

        <div class="px-0 navbar-collapse justify-content-end" id="navbarNav">
            <ul class="flex-row navbar-nav ms-auto align-items-center justify-content-end">
                @if (auth('central')->check())
                    <li class="nav-item dropdown d-flex gap-2 align-items-center">
                        {{-- Nama user --}}
                        <div class="text-white d-flex flex-column align-items-end" data-bs-toggle="dropdown" style="cursor:pointer">
                            <span class="fs-3">{{ auth('central')->user()->name }}</span>
                        </div>

                        {{-- Avatar --}}
                        <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ asset('template/src/assets/images/profile/user-1.jpg') }}" alt="avatar" width="35" height="35" class="rounded-circle pe-0">
                        </a>

                        {{-- Dropdown --}}
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="drop2">
                            <li class="px-3 py-2">
                                <div class="small text-muted">Signed in as</div>
                                <div class="fw-semibold">{{ auth('central')->user()->email }}</div>
                            </li>
                            <li><hr class="dropdown-divider"></li>

                            {{-- Profile (sesuaikan rute jika ada halaman profil central khusus) --}}
                            <li>
                                <a href="{{ route('central.users.index') }}" class="gap-2 d-flex align-items-center dropdown-item">
                                    <i class="ti ti-mail fs-6"></i>
                                    <p class="mb-0 fs-3">Profile</p>
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            {{-- Tombol Logout (POST) --}}
                            <li class="px-3 pb-2">
                                <form method="POST" action="{{ route('central.logout') }}" class="m-0 p-0">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger w-100">
                                        <i class="ti ti-logout"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endif
            </ul>
        </div>
    </nav>
</header>
