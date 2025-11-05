<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Central Login | PMMSITE</title>

  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />


  <link rel="stylesheet" href="{{ asset('template/src') }}/assets/css/styles.min.css" />
</head>

<body class="font-sans text-gray-900 antialiased">
  <div class="min-vh-100 d-flex align-items-center justify-content-center">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 col-xxl-4">
          <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">

              <div class="text-center mb-3">
                <a href="#" class="text-decoration-none">
                  <h3 class="m-0 fw-bold">DOCU</h3>
                </a>
              </div>
              <p class="text-center text-muted mb-4">Silakan login untuk mulai menggunakan aplikasi.</p>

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

              <form method="POST" action="{{ route('central.login.post') }}" novalidate>
                @csrf
                <div class="mb-3">
                  <label for="login" class="form-label">Email atau Username</label>
                  <input
                    id="login"
                    type="text"
                    name="login"
                    class="form-control @error('login') is-invalid @enderror @error('email') is-invalid @enderror"
                    value="{{ old('login', $last_login ?? '') }}"
                    required
                    autocomplete="username"
                    autofocus
                  >
                  @error('login')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required
                    autocomplete="current-password"
                  >
                  @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="d-flex align-items-center justify-content-between mb-4">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Remember this Device</label>
                  </div>

                  @if (Route::has('central.password.request'))
                    <a class="fw-semibold text-primary text-decoration-none" href="{{ route('central.password.request') }}">Lupa password?</a>
                  @elseif (Route::has('password.request'))
                    <a class="fw-semibold text-primary text-decoration-none" href="{{ route('password.request') }}">Lupa password?</a>
                  @endif
                </div>

                <button type="submit" class="btn btn-primary w-100">Masuk</button>
              </form>

              <!-- (Opsional) Kartu download -->
              <!--
              <div class="card border-0 text-center p-4 mt-3 download-card" style="cursor:pointer;">
                <h6 class="fw-bold mb-2">Download APK DOCU</h6>
                <p class="text-muted mb-3">Klik untuk mengunduh aplikasi DOCU.</p>
                <button class="btn btn-outline-primary px-4">Download Sekarang</button>
              </div>
              -->

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- (Opsional) JS template -->
  <!-- <script src="{{ asset('template/src') }}/assets/js/app.min.js"></script> -->
  <script>
    const dl = document.querySelector('.download-card');
    if (dl) {
      dl.addEventListener('click', () => {
        window.location.href = "https://drive.google.com/file/d/1joWBHundQo4ICknKJXLPxDxK0Bvlckl6/view?usp=sharing";
      });
    }
  </script>
</body>
</html>
