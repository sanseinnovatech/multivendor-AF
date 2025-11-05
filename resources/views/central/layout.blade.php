<!doctype html>
<html lang="en">
<head>
    {{-- Head partial harus memuat CSS (Bootstrap/Tailwind sesuai kebutuhan), meta, favicon, dll --}}
    @include('central.header')
    <title>Central Area</title>
</head>

<body>
    {{-- Overlay Loading --}}
    <div class="loading" style="display:none;">
        <div class="position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center"
             style="z-index: 99999; background-color: rgba(0, 0, 0, .7);" id="loading">
            <img src="{{ asset('images/loading.svg') }}" style="width: 100%; max-width: 200px;" alt="Loading...">
        </div>
    </div>

    <!-- Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper"
         data-layout="vertical"
         data-navbarbg="skin6"
         data-sidebartype="full"
         data-sidebar-position="fixed"
         data-header-position="fixed">

        <!-- Main wrapper -->
        <div class="body-wrapper">
            {{-- Header / Navbar & Sidebar --}}
            @include('central.navbar')
            @include('central.sidebar')

            {{-- Quick action bar (Logout) --}}
            @if (auth('central')->check())
                <div class="bg-white border-bottom">
                    <div class="container-fluid py-2 d-flex justify-content-end align-items-center gap-2">
                        <form method="POST" action="{{ route('central.logout') }}" class="m-0 p-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="ti ti-logout"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <div class="container-fluid">
                {{-- Page Title / Breadcrumb --}}
                @include('central.pagetittle')

                {{-- Page Content --}}
                @yield('content')

                {{-- Footer --}}
                @include('central.footer')
            </div>
        </div>
    </div>

    {{-- JS bundle (jQuery, Bootstrap, SweetAlert, dll) --}}
    @include('central.js')

    {{-- Tampilkan alert error dari session (opsional) --}}
    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Akses Ditolak',
                text: @json(session('error')),
                confirmButtonColor: '#d33'
            })
        </script>
    @endif

    <script>
        (function () {
            const showLoading = () => {
                $('.loading').fadeIn('fast');
                $('body').css('overflow', 'hidden');
            };
            const hideLoading = () => {
                $('.loading').fadeOut('fast');
                $('body').css('overflow', '');
            };

            $(document).ready(function () {
                // Pastikan loading tersembunyi saat awal
                hideLoading();

                // Sembunyikan setelah 1 detik (fallback saat render awal lambat)
                setTimeout(hideLoading, 1000);

                // Tampilkan loading saat form submit
                $(document).on('submit', 'form', function () {
                    showLoading();
                    // (opsional) auto-hide jika ada form AJAX yang tidak redirect
                    setTimeout(hideLoading, 1000);
                });

                // Intersepsi klik link untuk menampilkan loading (kecuali beberapa kasus)
                $(document).on('click', 'a[href]:not([target="_blank"]):not([href^="#"]):not([href^="javascript:"])', function (e) {
                    // Abaikan link yang dikontrol oleh Bootstrap dropdown/tab dll
                    const $a = $(this);
                    if ($a.attr('data-bs-toggle')) return;

                    const href = $a.attr('href');
                    if (!href) return;

                    e.preventDefault();
                    showLoading();
                    setTimeout(() => { window.location.href = href; }, 100);
                });

                // Sembunyikan loading setelah page diload dari cache (back/forward)
                window.addEventListener('pageshow', function (event) {
                    if (event.persisted || performance.getEntriesByType('navigation')[0]?.type === 'back_forward') {
                        hideLoading();
                    }
                });

                // (Opsional) Munculkan loading saat meninggalkan halaman
                window.addEventListener('pagehide', function () {
                    showLoading();
                });
            });
        })();
    </script>
</body>
</html>
