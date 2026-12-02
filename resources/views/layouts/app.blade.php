<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Sign in') · {{ config('seo.name') }}</title>
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" href="/assets/images/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="/auth/assets/css/styles.min.css" />
    <link rel="stylesheet" href="/auth/assets/css/auth.css?v={{ filemtime(public_path('auth/assets/css/auth.css')) }}">
</head>

<body>
    <div class="auth-shell">
        <!-- Form side -->
        <main class="auth-main">
            <a href="/" class="auth-brand">
                <img src="/assets/images/logo.svg" alt="">
                <span>{{ config('seo.name') }}</span>
            </a>

            <div class="auth-form-wrap">
                @yield('content')
            </div>

            <p class="auth-foot">&copy; {{ date('Y') }} {{ config('seo.name') }} ·
                <a href="/">Back to portfolio</a>
            </p>
        </main>

        <!-- Brand side -->
        <aside class="auth-aside" aria-hidden="true">
            <div class="auth-aside-inner">
                <span class="auth-eyebrow">Portfolio Admin</span>
                <h2>Keep your portfolio fresh, in one place.</h2>
                <p>Update projects, experience, skills and links — changes go live on your site instantly.</p>

                <div class="auth-mock">
                    <div class="auth-mock-bar"><i></i><i></i><i></i></div>
                    <div class="auth-mock-body">
                        <div class="auth-mock-stats">
                            <div><b></b><span></span></div>
                            <div><b></b><span></span></div>
                            <div><b></b><span></span></div>
                        </div>
                        <svg viewBox="0 0 300 90" preserveAspectRatio="none" class="auth-mock-chart">
                            <defs>
                                <linearGradient id="authArea" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0" stop-color="#a5b4fc" stop-opacity=".45" />
                                    <stop offset="1" stop-color="#a5b4fc" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                            <path d="M0 70 C30 60 45 40 75 45 S120 70 150 50 S205 15 235 25 S280 10 300 6 V90 H0Z"
                                fill="url(#authArea)" />
                            <path d="M0 70 C30 60 45 40 75 45 S120 70 150 50 S205 15 235 25 S280 10 300 6"
                                fill="none" stroke="#c7d2fe" stroke-width="2.5" stroke-linecap="round" />
                        </svg>
                        <div class="auth-mock-rows">
                            <span></span><span></span><span></span>
                        </div>
                    </div>
                </div>

                <ul class="auth-points">
                    <li><span>✓</span> Projects, experience &amp; skills</li>
                    <li><span>✓</span> Traffic insights from Google Analytics</li>
                    <li><span>✓</span> Social links &amp; SEO built in</li>
                </ul>
            </div>
        </aside>
    </div>

    <script src="/auth/assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="/auth/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
