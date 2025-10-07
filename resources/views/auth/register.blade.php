<x-guest-layout>
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <div
            class="overflow-hidden position-relative radial-gradient min-vh-100 
            d-flex align-items-center justify-content-center">

            <div class="d-flex align-items-center justify-content-center w-100">
                <div class="row justify-content-center w-100">
                    <div class="col-md-8 col-lg-6 col-xxl-3">

                        <div class="card shadow-lg border-0">
                            <div class="card-body p-4">
                                <div class="text-center mb-4">
                                    <h3 class="fw-bold">REGISTER</h3>
                                </div>

                                <form method="POST" action="{{ route('register') }}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-6">
                                            {{-- Nama --}}
                                            <div class="mb-3">
                                                <label for="name" class="form-label">Nama</label>
                                                <input type="text" id="name" name="name" class="form-control"
                                                    placeholder="Masukkan nama" value="{{ old('name') }}" required>
                                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                            </div>

                                            {{-- Email --}}
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" id="email" name="email" class="form-control"
                                                    placeholder="Masukkan Email" value="{{ old('email') }}" required>
                                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            {{-- Username --}}
                                            <div class="mb-3">
                                                <label for="username" class="form-label">Username</label>
                                                <input type="text" id="username" name="username"
                                                    class="form-control" placeholder="Masukkan username"
                                                    value="{{ old('username') }}" required>
                                                <x-input-error :messages="$errors->get('username')" class="mt-2" />
                                            </div>

                                            {{-- Password --}}
                                            <div class="mb-3">
                                                <label for="password" class="form-label">Password</label>
                                                <input type="password" id="password" name="password"
                                                    class="form-control" placeholder="Masukkan Password" required>
                                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            {{-- Lokasi --}}
                                            <div class="mb-3">
                                                <label for="lokasi" class="form-label">Lokasi</label>
                                                <select id="lokasi" name="lokasi" class="form-select" required>
                                                    <option value="">Pilih Lokasi</option>
                                                    <option value="Head Office Cilegon">Head Office Cilegon</option>
                                                    <option value="Cabang Jakarta">Cabang Jakarta</option>
                                                    <option value="Cabang Surabaya">Cabang Surabaya</option>
                                                </select>
                                                <x-input-error :messages="$errors->get('lokasi')" class="mt-2" />
                                            </div>

                                            {{-- Roles --}}
                                            <div class="mb-4">
                                                <label for="role" class="form-label">Roles</label>
                                                <select id="role" name="role" class="form-select" required>
                                                    <option value="">Pilih Role</option>
                                                    <option value="Admin">Admin</option>
                                                    <option value="User">User</option>
                                                    <option value="Manager">Manager</option>
                                                </select>
                                                <x-input-error :messages="$errors->get('role')" class="mt-2" />
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100">
                                        Simpan
                                    </button>

                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</x-guest-layout>
