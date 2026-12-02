<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="google-site-verification" content="{{ config('app.google_verification') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $seoUrl = url('/');
        $seoImage = url(config('seo.image'));
        $socialLinks = $socialLinks ?? collect();
        $sameAs = $socialLinks->filter->isProfile()->pluck('url')
            ->merge(config('seo.same_as'))->unique()->values()->all();
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Person',
                    '@id' => $seoUrl . '#person',
                    'name' => config('seo.name'),
                    'jobTitle' => config('seo.job_title'),
                    'description' => config('seo.description'),
                    'url' => $seoUrl,
                    'image' => $seoImage,
                    'sameAs' => $sameAs,
                    'knowsAbout' => config('seo.knows_about'),
                    'alumniOf' => ['@type' => 'CollegeOrUniversity', 'name' => config('seo.alumni_of')],
                    'nationality' => ['@type' => 'Country', 'name' => config('seo.country')],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $seoUrl . '#website',
                    'url' => $seoUrl,
                    'name' => config('seo.name'),
                    'inLanguage' => 'en',
                    'publisher' => ['@id' => $seoUrl . '#person'],
                    'image' => url('/assets/images/logo.png'),
                ],
                [
                    '@type' => 'ProfilePage',
                    '@id' => $seoUrl . '#profile',
                    'url' => $seoUrl,
                    'name' => config('seo.title'),
                    'isPartOf' => ['@id' => $seoUrl . '#website'],
                    'mainEntity' => ['@id' => $seoUrl . '#person'],
                ],
            ],
        ];
    @endphp
    <title>{{ config('seo.title') }}</title>
    <meta name="description" content="{{ config('seo.description') }}">
    <meta name="author" content="{{ config('seo.name') }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
    <link rel="canonical" href="{{ $seoUrl }}">
    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0b0f17" media="(prefers-color-scheme: dark)">
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" href="/assets/images/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">

    <!-- Open Graph -->
    <meta property="og:type" content="profile">
    <meta property="og:site_name" content="{{ config('seo.name') }}">
    <meta property="og:title" content="{{ config('seo.title') }}">
    <meta property="og:description" content="{{ config('seo.description') }}">
    <meta property="og:url" content="{{ $seoUrl }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ config('seo.name') }} — {{ config('seo.job_title') }}">
    <meta property="og:locale" content="{{ config('seo.locale') }}">
    <meta property="profile:first_name" content="{{ \Illuminate\Support\Str::before(config('seo.name'), ' ') }}">
    <meta property="profile:last_name" content="{{ \Illuminate\Support\Str::after(config('seo.name'), ' ') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ config('seo.title') }}">
    <meta name="twitter:description" content="{{ config('seo.description') }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    @if (config('seo.twitter'))
        <meta name="twitter:site" content="{{ config('seo.twitter') }}">
    @endif

    <!-- Structured data -->
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/unicons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- MAIN STYLE -->
    <link rel="stylesheet" href="/assets/css/portfolio.css?v={{ filemtime(public_path('assets/css/portfolio.css')) }}">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-5Q4J4F3YN3"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-5Q4J4F3YN3');
    </script>
</head>

<body>
    <script>
        // Apply saved theme before paint to avoid a flash of the wrong theme
        (function() {
            try {
                var saved = localStorage.getItem('theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (saved === 'dark' || (!saved && prefersDark)) {
                    document.body.classList.add('dark-mode');
                }
            } catch (e) {}
        })();
    </script>

    <!-- MENU -->
    @include('partials.navbar')

    <!-- CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    @include('partials.footer')

    <script src="/assets/js/popper.min.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
    <script src="/assets/js/custom.js?v={{ filemtime(public_path('assets/js/custom.js')) }}"></script>

    <!-- Sweet Alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    @include('sweetalert::alert')

    @stack('scripts')
</body>

</html>
