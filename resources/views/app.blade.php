<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>PKL · SMK YPE Kroya</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/static/logo.png') }}">
    <meta name="description"
        content="Sistem Informasi PKL SMK YPE Kroya untuk mengelola penempatan industri, jurnal harian, dan monitoring pelaksanaan PKL siswa.">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="SI-PKL | SMK YPE Kroya">
    <meta property="og:title" content="SI-PKL | SMK YPE Kroya">
    <meta property="og:description"
        content="Sistem Informasi PKL SMK YPE Kroya untuk mengelola penempatan industri, jurnal harian, dan monitoring pelaksanaan PKL siswa.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('assets/static/logo.png') }}">
    <meta property="og:image:alt" content="Logo PKL SMK YPE Kroya">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="SI-PKL | SMK YPE Kroya">
    <meta name="twitter:description"
        content="Sistem Informasi PKL SMK YPE Kroya untuk mengelola penempatan industri, jurnal harian, dan monitoring pelaksanaan PKL siswa.">
    <meta name="twitter:image" content="{{ asset('assets/static/logo.png') }}">
    <meta name="theme-color" content="#005A9C">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="SI-PKL">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/static/pwa-192.png') }}">
    <script defer src="{{ asset('assets/pwa.js') }}" data-service-worker="{{ asset('service-worker.js') }}"></script>
    <script>
        ! function() {
            try {
                var t = localStorage.getItem("dash26-theme"),
                    e = window.matchMedia("(prefers-color-scheme: dark)").matches;
                document.documentElement.setAttribute("data-theme", t || (e ? "dark" : "light"))
            } catch (t) {
                document.documentElement.setAttribute("data-theme", "light")
            }
        }()
    </script>
    <script defer="defer" src="/assets/runtime.js"></script>
    <script defer="defer" src="/assets/vendor-fullcalendar.js"></script>
    <script defer="defer" src="/assets/vendor-chartjs.js"></script>
    <script defer="defer" src="/assets/vendors.js"></script>
    <script defer="defer" src="/assets/2026.js"></script>
    <script defer="defer" src="/assets/toasts.js"></script>
    <link href="/assets/style.css" rel="stylesheet">
    <link href="/assets/responsive.css" rel="stylesheet">
    <link href="/assets/toasts.css" rel="stylesheet">
    @stack('styles')
</head>

<body data-role="{{ session('auth_role') }}" data-user-name="{{ session('auth_name', session('auth_username', '')) }}"
    data-user-role="{{ session('auth_role', '') }}"
    data-active="{{ request()->segment(1) === 'id' ? (request()->segment(3) === 'pendaftaran' ? 'pendaftaran-siswa' : (request()->segment(3) === 'tugas' || request()->segment(3) === 'jurnal' || request()->segment(3) === 'absensi' ? request()->segment(3) . '-' . request()->segment(2) : request()->segment(3))) : (request()->segment(1) ?: 'dashboard') }}"
    data-crumbs="">
    <div class="shell">
        <div data-shell-sidebar></div>
        <div class="main">
            <div data-shell-topbar></div>
            <main class="content">
                @yield('content')
            </main>
            <div data-shell-footer></div>
        </div>
    </div>
    @include('partials.toasts')
</body>

</html>
