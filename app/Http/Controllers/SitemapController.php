<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\HomeSection;
use App\Models\ProjectSection;
use App\Models\ExperienceSection;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    public function index()
    {
        $lastModified = collect([
            HomeSection::max('updated_at'),
            AboutSection::max('updated_at'),
            ProjectSection::max('updated_at'),
            ExperienceSection::max('updated_at'),
        ])->filter()->max() ?? now();

        $sitemap = Sitemap::create()
            ->add(
                Url::create(url('/'))
                    ->setLastModificationDate(\Carbon\Carbon::parse($lastModified))
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                    ->setPriority(1.0)
            );

        return $sitemap->toResponse(request());
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /login',
            'Disallow: /password',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines) . "\n", 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * llms.txt — a plain summary for AI assistants/crawlers (https://llmstxt.org).
     */
    public function llms()
    {
        $about = AboutSection::first();
        $projects = ProjectSection::orderBy('id', 'DESC')->get();
        $experiences = ExperienceSection::orderBy('id', 'DESC')->get();

        $clean = fn ($html) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $html))));

        $out = '# ' . config('seo.name') . "\n\n";
        $out .= '> ' . config('seo.description') . "\n\n";
        $out .= '- Website: ' . url('/') . "\n";
        $out .= '- Role: ' . config('seo.job_title') . "\n";
        $profiles = \App\Models\SocialLink::active()->get()->filter->isProfile()
            ->mapWithKeys(fn ($l) => [$l->url => $l->name]);
        foreach (config('seo.same_as') as $link) {
            $profiles->put($link, $profiles->get($link, 'Profile'));
        }
        foreach ($profiles as $link => $name) {
            $out .= '- ' . $name . ': ' . $link . "\n";
        }

        if ($about) {
            $out .= "\n## About\n\n" . $clean($about->description) . "\n";
        }

        if ($experiences->isNotEmpty()) {
            $out .= "\n## Experience\n\n";
            foreach ($experiences as $exp) {
                $end = $exp->is_current ? 'Present' : \Carbon\Carbon::parse($exp->end_date)->format('M Y');
                $out .= '- ' . $exp->job_title . ' at ' . $exp->company . ' ('
                    . \Carbon\Carbon::parse($exp->start_date)->format('M Y') . ' – ' . $end . ")\n";
            }
        }

        if ($projects->isNotEmpty()) {
            $out .= "\n## Projects\n\n";
            foreach ($projects as $project) {
                $out .= '- ' . $project->project_name . ($project->url_preview ? ': ' . $project->url_preview : '') . "\n";
            }
        }

        return response($out, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
