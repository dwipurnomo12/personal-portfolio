@php
    $titles = [
        'dashboard' => 'Dashboard',
        'home-section' => 'Home Section',
        'about-section' => 'About Section',
        'experience-section' => 'Experience',
        'projects-section' => 'Projects',
        'skills-section' => 'Skills',
        'tools-section' => 'Tools',
        'social-links' => 'Social Links',
        'profile' => 'Profile',
        'integrations' => 'Integrations',
    ];
    $pageTitle = $titles[request()->segment(2)] ?? 'Admin';
    $user = auth()->user();
    $initials = collect(explode(' ', (string) $user?->name))->filter()->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
@endphp
<header class="app-header">
    <nav class="navbar navbar-expand navbar-light">
        <div class="d-flex align-items-center gap-3">
            <a class="ad-icon-btn sidebartoggler d-xl-none" id="headerCollapse" href="javascript:void(0)"
                aria-label="Toggle sidebar">
                <i class="ti ti-menu-2"></i>
            </a>
            <h1 class="ad-page-title">{{ $pageTitle }}</h1>
        </div>

        <div class="ad-header-actions ms-auto">
            <a href="/" target="_blank" rel="noopener" class="ad-icon-btn" title="View site" aria-label="View site">
                <iconify-icon icon="solar:global-line-duotone"></iconify-icon>
            </a>

            <div class="dropdown">
                <a class="ad-user" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <span class="ad-avatar">{{ $initials ?: 'A' }}</span>
                    <span class="ad-user-name">{{ $user?->name }}</span>
                    <iconify-icon icon="solar:alt-arrow-down-linear" class="ad-hide-sm"></iconify-icon>
                </a>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="drop2">
                    <div class="ad-dropdown-head">
                        <strong>{{ $user?->name }}</strong>
                        <small>{{ $user?->email }}</small>
                    </div>
                    <a href="/admin/profile" class="dropdown-item">
                        <iconify-icon icon="solar:user-circle-line-duotone"></iconify-icon> My Profile
                    </a>
                    <a href="/" target="_blank" rel="noopener" class="dropdown-item">
                        <iconify-icon icon="solar:global-line-duotone"></iconify-icon> View Site
                    </a>
                    <a href="#" class="dropdown-item text-danger"
                        onclick="event.preventDefault();
                        Swal.fire({
                            title: 'Konfirmasi Keluar',
                            text: 'Apakah Anda yakin ingin keluar?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#4f46e5',
                            cancelButtonColor: '#94a3b8',
                            confirmButtonText: 'Ya, Keluar!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById('logout-form').submit();
                            }
                        });">
                        <iconify-icon icon="solar:logout-2-line-duotone"></iconify-icon> {{ __('Keluar') }}
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </nav>
</header>
