<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login · PKL SMK YPE Kroya</title>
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
    <script defer="defer" src="/assets/toasts.js"></script>
    <link href="/assets/style.css" rel="stylesheet">
    <link href="/assets/toasts.css" rel="stylesheet">
    <style>
        .input-icon .password-input {
            padding-right: 42px;
        }

        .password-toggle {
            align-items: center;
            background: transparent;
            border: 0;
            color: var(--t-muted);
            cursor: pointer;
            display: flex;
            justify-content: center;
            padding: 6px;
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
        }

        .password-toggle:focus-visible {
            border-radius: 4px;
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        .password-toggle svg {
            fill: none;
            height: 18px;
            stroke: currentColor;
            stroke-width: 1.8;
            width: 18px;
        }

        .password-visibility-slash.is-hidden {
            display: none;
        }
    </style>
</head>

<body>
    <main class="auth-main">
        <div class="auth-card">
            <h2 style="text-align: center;">SMK YPE Kroya</h2>
            <p class="sub" style="text-align: center;">Sistem PKL | Masuk untuk mengakses dashboard</p>
            <form class="auth-form" action="{{ route('auth.login') }}" method="POST">
                @csrf
                <div class="field">
                    <label class="field-label" for="username">Username</label>
                    <div class="input-icon">
                        <span class="ico">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="m3 7 9 6 9-6" />
                            </svg>
                        </span>
                        <input type="text" class="input" id="username" name="username" placeholder="Username"
                            value="{{ old('username') }}" autocomplete="username" required>
                    </div>
                </div>

                <div class="field">
                    <div class="field-row">
                        <label class="field-label" for="password">Password</label>
                        <a href="#">Forgot?</a>
                    </div>
                    <div class="input-icon">
                        <span class="ico">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="11" width="18" height="11" rx="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                        </span>
                        <input class="input password-input" type="password" id="password" name="password"
                            placeholder="••••••••" autocomplete="current-password" required>
                        <button class="password-toggle" type="button" id="togglePassword"
                            aria-label="Tampilkan password" aria-controls="password" aria-pressed="false">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                                <path class="password-visibility-slash" d="m3 3 18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button class="btn btn--primary auth-submit" type="submit">Sign in
                    <svg viewBox="0 0 24 24">
                        <path d="M5 12h14M13 5l7 7-7 7" />
                    </svg>
                </button>
            </form>

            <div class="auth-divider">Tahun Ajaran 2026/2027</div>
        </div>

        <div class="auth-main-bottom">&copy; 2026. TKJ. SMK YPE Kroya. All rights reserved.</div>
    </main>
    @include('partials.toasts')
    <script>
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('togglePassword');
        const passwordVisibilitySlash = passwordToggle.querySelector('.password-visibility-slash');

        passwordToggle.addEventListener('click', function() {
            const isPasswordVisible = passwordInput.type === 'password';

            passwordInput.type = isPasswordVisible ? 'text' : 'password';
            passwordToggle.setAttribute('aria-label', isPasswordVisible ? 'Sembunyikan password' :
                'Tampilkan password');
            passwordToggle.setAttribute('aria-pressed', String(isPasswordVisible));
            passwordVisibilitySlash.classList.toggle('is-hidden', isPasswordVisible);
        });
    </script>
</body>

</html>
