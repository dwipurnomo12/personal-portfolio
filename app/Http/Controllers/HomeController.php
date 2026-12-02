<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\ExperienceSection;
use App\Models\HomeSection;
use App\Models\ProjectSection;
use App\Models\SkillSection;
use App\Models\SocialLink;
use App\Models\ToolSection;
use App\Services\GoogleAnalyticsService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(GoogleAnalyticsService $analytics)
    {
        $analyticsData = collect();
        $analyticsError = null;

        try {
            $analyticsData = $analytics->visitorsAndPageViews(14);
        } catch (\Throwable $exception) {
            $analyticsError = $exception->getMessage();
        }

        // Build a continuous, oldest-to-newest 14-day series. GA only returns days that
        // had traffic (and not necessarily in order), so missing days are filled with 0.
        $byDate = $analyticsData->keyBy(function ($row) {
            $date = data_get($row, 'date');
            return $date ? \Carbon\Carbon::parse($date)->toDateString() : null;
        });

        $days = collect(range(13, 0))->map(fn ($back) => now()->subDays($back)->startOfDay());

        $labels    = $days->map(fn ($day) => $day->format('M d'))->values();
        $visitors  = $days->map(fn ($day) => (int) data_get($byDate->get($day->toDateString()), 'visitors', 0))->values();
        $pageViews = $days->map(fn ($day) => (int) data_get($byDate->get($day->toDateString()), 'pageViews', 0))->values();

        $home  = HomeSection::first();
        $about = AboutSection::first();

        $stats = [
            ['label' => 'Projects',     'value' => ProjectSection::count(),    'icon' => 'solar:folder-with-files-line-duotone', 'tone' => 'indigo', 'url' => '/admin/projects-section'],
            ['label' => 'Experiences',  'value' => ExperienceSection::count(), 'icon' => 'solar:case-round-line-duotone',        'tone' => 'sky',    'url' => '/admin/experience-section'],
            ['label' => 'Skills',       'value' => SkillSection::count(),      'icon' => 'solar:code-square-line-duotone',       'tone' => 'green',  'url' => '/admin/skills-section'],
            ['label' => 'Tools',        'value' => ToolSection::count(),       'icon' => 'solar:settings-minimalistic-line-duotone', 'tone' => 'amber', 'url' => '/admin/tools-section'],
            ['label' => 'Social Links', 'value' => SocialLink::where('is_active', true)->count(), 'icon' => 'solar:share-circle-line-duotone', 'tone' => 'rose', 'url' => '/admin/social-links'],
        ];

        // Simple content health checklist shown on the dashboard
        $checklist = [
            ['label' => 'Hero title & description', 'done' => (bool) ($home?->title && $home?->short_description), 'url' => '/admin/home-section'],
            ['label' => 'About description & photo', 'done' => (bool) ($about?->description && $about?->about_image), 'url' => '/admin/about-section'],
            ['label' => 'CV uploaded', 'done' => (bool) $about?->cv, 'url' => '/admin/about-section'],
            ['label' => 'At least 3 projects', 'done' => $stats[0]['value'] >= 3, 'url' => '/admin/projects-section'],
            ['label' => 'Work experience added', 'done' => $stats[1]['value'] > 0, 'url' => '/admin/experience-section'],
            ['label' => 'GitHub / LinkedIn linked', 'done' => SocialLink::where('is_active', true)->whereIn('platform', ['github', 'linkedin'])->exists(), 'url' => '/admin/social-links'],
        ];

        return view('admin.index', [
            'stats' => $stats,
            'checklist' => $checklist,
            'recentProjects' => ProjectSection::latest('updated_at')->take(5)->get(),
            'recentExperiences' => ExperienceSection::orderByDesc('is_current')->orderByDesc('start_date')->take(4)->get(),
            'totalVisitors' => $visitors->sum(),
            'totalPageViews' => $pageViews->sum(),
            'analyticsLive' => $analyticsError === null && $analyticsData->isNotEmpty(),
            'labels' => $labels,
            'visitors' => $visitors,
            'pageViews' => $pageViews,
            'analyticsError' => $analyticsError,
        ]);
    }
}
