@php
    $menu = [
        'Overview' => [
            ['url' => 'admin/dashboard', 'icon' => 'solar:widget-2-line-duotone', 'label' => 'Dashboard'],
        ],
        'Content' => [
            ['url' => 'admin/home-section', 'icon' => 'solar:home-smile-line-duotone', 'label' => 'Home'],
            ['url' => 'admin/about-section', 'icon' => 'solar:user-id-line-duotone', 'label' => 'About'],
            ['url' => 'admin/experience-section', 'icon' => 'solar:case-round-line-duotone', 'label' => 'Experience'],
            ['url' => 'admin/projects-section', 'icon' => 'solar:folder-with-files-line-duotone', 'label' => 'Projects'],
            ['url' => 'admin/skills-section', 'icon' => 'solar:code-square-line-duotone', 'label' => 'Skills'],
            ['url' => 'admin/tools-section', 'icon' => 'solar:settings-minimalistic-line-duotone', 'label' => 'Tools'],
            ['url' => 'admin/social-links', 'icon' => 'solar:share-circle-line-duotone', 'label' => 'Social Links'],
        ],
        'Settings' => [
            ['url' => 'admin/profile', 'icon' => 'solar:user-circle-line-duotone', 'label' => 'Profile'],
            ['url' => 'admin/integrations', 'icon' => 'solar:plug-circle-line-duotone', 'label' => 'Integrations'],
        ],
    ];
@endphp
<ul id="sidebarnav">
    @foreach ($menu as $group => $items)
        <li class="nav-small-cap">
            <span class="hide-menu">{{ $group }}</span>
        </li>
        @foreach ($items as $item)
            @php($active = request()->is($item['url']) || request()->is($item['url'] . '/*'))
            <li class="sidebar-item {{ $active ? 'selected' : '' }}">
                <a class="sidebar-link {{ $active ? 'active' : '' }}" href="/{{ $item['url'] }}"
                    @if ($active) aria-current="page" @endif>
                    <iconify-icon icon="{{ $item['icon'] }}"></iconify-icon>
                    <span class="hide-menu">{{ $item['label'] }}</span>
                </a>
            </li>
        @endforeach
    @endforeach
</ul>

<div class="ad-sidebar-card hide-menu">
    <strong>Your portfolio is live</strong>
    <p>See how visitors experience your latest changes.</p>
    <a href="/" target="_blank" rel="noopener">
        View site <iconify-icon icon="solar:arrow-right-up-linear"></iconify-icon>
    </a>
</div>
