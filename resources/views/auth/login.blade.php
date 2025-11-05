<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
         data-sidebar-position="fixed" data-header-position="fixed">
        <div class="overflow-hidden position-relative radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
            <div class="d-flex align-items-center justify-content-center w-100">
                <div class="row justify-content-center w-100">
                    <div class="col-md-8 col-lg-6 col-xxl-3">
                        <div class="card mb-0">
                            <div class="card-body">
                                <a href="#" class="py-3 text-center text-nowrap logo-img d-block w-100">
                                    <h3>DOCU</h3>
                                </a>
                                <p class="text-center">Silakan login untuk mulai menggunakan aplikasi.</p>

                                {{-- Notifikasi error/pesan global (tanpa bergantung flash) --}}
                                @if (!empty($error))
                                    <div class="alert alert-danger py-2 px-3 mb-3">{{ $error }}</div>
                                @endif
                                @if (session('auth_error'))
                                    <div class="alert alert-danger py-2 px-3 mb-3">{{ session('auth_error') }}</div>
                                @endif
                                @if ($errors->any())
                                    <div class="alert alert-danger py-2 px-3 mb-3">
                                        @foreach ($errors->all() as $e)
                                            <div>{{ $e }}</div>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- Penting: action diarahkan eksplisit ke /{vendor}/login --}}
                                <form method="POST" action="{{ url((request()->route('vendor')).'/login') }}">
                                    @csrf

                                    {{-- Email/Username --}}
                                    <div>
                                        <x-input-label for="login" :value="__('Email atau Username')" />
                                        <x-text-input
                                            id="login"
                                            class="block w-full mt-1"
                                            type="text"
                                            name="login"
                                            :value="old('login', $last_login ?? '')"
                                            required
                                            autofocus
                                            autocomplete="username"
                                        />
                                        {{-- Tampilkan error dari berbagai sumber --}}
                                        <x-input-error :messages="$errors->get('login')" class="mt-2" />
                                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                    </div>

                                    {{-- Password --}}
                                    <div class="mt-4">
                                        <x-input-label for="password" :value="__('Password')" />
                                        <x-text-input
                                            id="password"
                                            class="block w-full mt-1"
                                            type="password"
                                            name="password"
                                            required
                                            autocomplete="current-password"
                                        />
                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                    </div>

                                    {{-- Remember & Lupa Password --}}
                                    <div class="mt-4 mb-4 d-flex align-items-center justify-content-between">
                                        <div class="form-check">
                                            <input class="form-check-input primary" type="checkbox" value="1"
                                                   id="flexCheckChecked" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                            <label class="form-check-label text-dark" for="flexCheckChecked">
                                                Remember this Device
                                            </label>
                                        </div>
                                        <a class="text-primary fw-bold" href="{{ route('password.request') }}">
                                            Lupa password ?
                                        </a>
                                    </div>

                                    <x-primary-submit class="w-100">
                                        {{ __('Masuk') }}
                                    </x-primary-submit>
                                </form>

                                {{-- Download APK (optional) --}}
                                {{--
                                <div class="card shadow-sm border-0 text-center p-4 mt-3 download-card"
                                     style="cursor: pointer; transition: all 0.3s ease;">
                                    <h5 class="fw-bold mb-2">Download APK DOCU</h5>
                                    <p class="text-muted mb-3">Klik di bawah untuk mengunduh aplikasi DOCU.</p>
                                    <button class="btn btn-primary px-4">
                                        <i class="fas fa-download me-2"></i> Download Sekarang
                                    </button>
                                </div>
                                --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-guest-layout>

@push('extraJS')
<script>
    // Hindari error kalau elemen download-card tidak ada
    const dl = document.querySelector('.download-card');
    if (dl) {
        dl.addEventListener('click', function () {
            window.location.href = "https://drive.google.com/file/d/1joWBHundQo4ICknKJXLPxDxK0Bvlckl6/view?usp=sharing";
        });
    }

    @if (session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: "{{ session('success') }}",
        timer: 2000,
        showConfirmButton: false
    });
    @endif

    @if (session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: "{{ session('error') }}",
    });
    @endif
</script>
@endpush
