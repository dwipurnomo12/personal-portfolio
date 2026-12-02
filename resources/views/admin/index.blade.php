@extends('admin.layouts.main')

@section('title', 'Dashboard')

@section('content')
    @php
        $hour = now()->hour;
        $greeting = $hour < 11 ? 'Good morning' : ($hour < 15 ? 'Good afternoon' : ($hour < 19 ? 'Good evening' : 'Good night'));
        $doneCount = collect($checklist)->where('done', true)->count();
        $progress = (int) round($doneCount / max(count($checklist), 1) * 100);
    @endphp

    <div class="container-fluid">
        <!-- Welcome -->
        <div class="ad-welcome">
            <div>
                <small>{{ now()->translatedFormat('l, d F Y') }}</small>
                <h2>{{ $greeting }}, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }} 👋</h2>
                <p>Here's what's happening with your portfolio.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="/admin/projects-section" class="btn btn-light">
                    <iconify-icon icon="solar:add-circle-line-duotone" class="me-1"></iconify-icon> New Project
                </a>
                <a href="/" target="_blank" rel="noopener" class="btn btn-ghost">View Site</a>
            </div>
        </div>

        <!-- Stats -->
        <div class="row g-3 mb-1">
            @foreach ($stats as $stat)
                <div class="col-6 col-md-4 col-xl">
                    <a href="{{ $stat['url'] }}" class="card ad-stat">
                        <span class="ad-stat-icon tone-{{ $stat['tone'] }}">
                            <iconify-icon icon="{{ $stat['icon'] }}"></iconify-icon>
                        </span>
                        <span>
                            <span class="ad-stat-value d-block">{{ $stat['value'] }}</span>
                            <span class="ad-stat-label">{{ $stat['label'] }}</span>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="row g-3">
            <!-- Traffic -->
            <div class="col-xl-8">
                <div class="card h-100 mb-0">
                    <div class="card-body">
                        <div class="ad-card-head">
                            <div>
                                <h5>Traffic Overview</h5>
                                <p>Google Analytics · last 14 days</p>
                            </div>
                            @if ($analyticsLive)
                                <span class="ad-badge is-live">Live</span>
                            @else
                                <a href="/admin/integrations" class="ad-badge is-off text-decoration-none">Not
                                    connected</a>
                            @endif
                        </div>

                        @if (!empty($analyticsError))
                            <div class="ad-notice">
                                <iconify-icon icon="solar:danger-triangle-line-duotone" class="fs-5"></iconify-icon>
                                <span>Analytics couldn't be loaded. Check the
                                    <a href="/admin/integrations">Integrations</a> settings.</span>
                            </div>
                        @endif

                        <div class="ad-metrics">
                            <div class="ad-metric" style="--dot:#4f46e5">
                                <small>Visitors</small>
                                <strong>{{ number_format($totalVisitors) }}</strong>
                            </div>
                            <div class="ad-metric" style="--dot:#22c55e">
                                <small>Page Views</small>
                                <strong>{{ number_format($totalPageViews) }}</strong>
                            </div>
                            <div class="ad-metric" style="--dot:#94a3b8">
                                <small>Views / Visitor</small>
                                <strong>{{ $totalVisitors > 0 ? number_format($totalPageViews / $totalVisitors, 1) : '–' }}</strong>
                            </div>
                        </div>

                        <div id="analytics-line-chart" style="min-height: 300px;"></div>
                    </div>
                </div>
            </div>

            <!-- Checklist -->
            <div class="col-xl-4">
                <div class="card h-100 mb-0">
                    <div class="card-body">
                        <div class="ad-card-head mb-3">
                            <div>
                                <h5>Portfolio Completeness</h5>
                                <p>{{ $doneCount }} of {{ count($checklist) }} items done</p>
                            </div>
                            <strong class="fs-5">{{ $progress }}%</strong>
                        </div>
                        <div class="progress mb-3" style="height: 8px; border-radius: 99px;">
                            <div class="progress-bar" role="progressbar"
                                style="width: {{ $progress }}%; background: linear-gradient(90deg,#6366f1,#4f46e5);"
                                aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <ul class="ad-list">
                            @foreach ($checklist as $item)
                                <li>
                                    <iconify-icon
                                        icon="{{ $item['done'] ? 'solar:check-circle-bold' : 'solar:circle-line-duotone' }}"
                                        class="fs-5 {{ $item['done'] ? 'text-success' : 'text-muted' }}"></iconify-icon>
                                    <span class="flex-grow-1 ad-list-title fw-medium {{ $item['done'] ? 'text-muted' : '' }}">
                                        {{ $item['label'] }}
                                    </span>
                                    @unless ($item['done'])
                                        <a href="{{ $item['url'] }}" class="small fw-semibold">Fix</a>
                                    @endunless
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-1 mb-4">
            <!-- Recent projects -->
            <div class="col-lg-6 col-xl-5">
                <div class="card h-100 mb-0">
                    <div class="card-body">
                        <div class="ad-card-head">
                            <div>
                                <h5>Recent Projects</h5>
                                <p>Latest updated</p>
                            </div>
                            <a href="/admin/projects-section" class="small fw-semibold">View all</a>
                        </div>
                        @if ($recentProjects->isEmpty())
                            <div class="ad-empty">No projects yet.</div>
                        @else
                            <ul class="ad-list">
                                @foreach ($recentProjects as $project)
                                    <li>
                                        <img src="{{ asset('storage/' . ltrim($project->featured_image, '/')) }}"
                                            class="ad-list-thumb" alt="" loading="lazy">
                                        <span class="flex-grow-1 min-w-0">
                                            <span class="ad-list-title d-block text-truncate">{{ $project->project_name }}</span>
                                            <span class="ad-list-meta">Updated {{ $project->updated_at?->diffForHumans() ?? '-' }}</span>
                                        </span>
                                        @if ($project->url_preview)
                                            <a href="{{ $project->url_preview }}" target="_blank" rel="noopener"
                                                class="ad-icon-btn" style="width:34px;height:34px;font-size:16px"
                                                aria-label="Open preview">
                                                <iconify-icon icon="solar:arrow-right-up-linear"></iconify-icon>
                                            </a>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Experience -->
            <div class="col-lg-6 col-xl-4">
                <div class="card h-100 mb-0">
                    <div class="card-body">
                        <div class="ad-card-head">
                            <div>
                                <h5>Experience</h5>
                                <p>Shown on your timeline</p>
                            </div>
                            <a href="/admin/experience-section" class="small fw-semibold">Manage</a>
                        </div>
                        @if ($recentExperiences->isEmpty())
                            <div class="ad-empty">No experience added yet.</div>
                        @else
                            <ul class="ad-list">
                                @foreach ($recentExperiences as $exp)
                                    <li>
                                        <span class="ad-stat-icon tone-{{ $exp->is_current ? 'green' : 'slate' }}"
                                            style="flex-basis:38px;width:38px;height:38px;font-size:18px">
                                            <iconify-icon icon="solar:case-round-line-duotone"></iconify-icon>
                                        </span>
                                        <span class="flex-grow-1 min-w-0">
                                            <span class="ad-list-title d-block text-truncate">{{ $exp->job_title }}</span>
                                            <span class="ad-list-meta">{{ $exp->company }} ·
                                                {{ \Carbon\Carbon::parse($exp->start_date)->format('M Y') }} –
                                                {{ $exp->is_current ? 'Present' : \Carbon\Carbon::parse($exp->end_date)->format('M Y') }}</span>
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick actions -->
            <div class="col-xl-3">
                <div class="card h-100 mb-0">
                    <div class="card-body">
                        <div class="ad-card-head">
                            <div>
                                <h5>Quick Actions</h5>
                                <p>Jump to a section</p>
                            </div>
                        </div>
                        <div class="ad-quick">
                            <a href="/admin/home-section"><iconify-icon icon="solar:home-smile-line-duotone"></iconify-icon> Home</a>
                            <a href="/admin/about-section"><iconify-icon icon="solar:user-id-line-duotone"></iconify-icon> About</a>
                            <a href="/admin/skills-section"><iconify-icon icon="solar:code-square-line-duotone"></iconify-icon> Skills</a>
                            <a href="/admin/tools-section"><iconify-icon icon="solar:settings-minimalistic-line-duotone"></iconify-icon> Tools</a>
                            <a href="/admin/social-links"><iconify-icon icon="solar:share-circle-line-duotone"></iconify-icon> Socials</a>
                            <a href="/admin/profile"><iconify-icon icon="solar:user-circle-line-duotone"></iconify-icon> Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var chartEl = document.querySelector('#analytics-line-chart');
            if (!chartEl || typeof ApexCharts === 'undefined') {
                return;
            }

            new ApexCharts(chartEl, {
                chart: {
                    type: 'area',
                    height: 300,
                    fontFamily: 'Inter, sans-serif',
                    toolbar: { show: false },
                    zoom: { enabled: false },
                },
                series: [
                    { name: 'Visitors', data: @json($visitors ?? []) },
                    { name: 'Page Views', data: @json($pageViews ?? []) },
                ],
                colors: ['#4f46e5', '#22c55e'],
                stroke: { curve: 'smooth', width: 2.5 },
                fill: {
                    type: 'gradient',
                    gradient: { shadeIntensity: 1, opacityFrom: 0.22, opacityTo: 0, stops: [0, 95] },
                },
                dataLabels: { enabled: false },
                legend: { show: false },
                grid: { borderColor: '#eef0f3', strokeDashArray: 4, padding: { left: 6, right: 6 } },
                markers: { size: 0, hover: { size: 5 } },
                xaxis: {
                    categories: @json($labels ?? []),
                    labels: { style: { colors: '#8a93a3', fontSize: '12px' } },
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    tooltip: { enabled: false },
                },
                yaxis: {
                    min: 0,
                    forceNiceScale: true,
                    labels: {
                        style: { colors: '#8a93a3', fontSize: '12px' },
                        formatter: function(v) { return Math.round(v); },
                    },
                },
                tooltip: { theme: 'light', shared: true, intersect: false },
            }).render();
        });
    </script>
@endpush
