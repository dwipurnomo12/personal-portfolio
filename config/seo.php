<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identity used for meta tags and structured data (JSON-LD)
    |--------------------------------------------------------------------------
    | Keep the name EXACTLY the same here, on social profiles, and on the CV,
    | so Google / Gemini can link them all to one person (entity).
    */
    'name'        => env('SEO_NAME', 'Dwi Purnomo'),
    'job_title'   => env('SEO_JOB_TITLE', 'Web Developer'),
    'title'       => env('SEO_TITLE', 'Dwi Purnomo — Web Developer | Personal Portfolio'),
    'description' => env(
        'SEO_DESCRIPTION',
        'Dwi Purnomo is a web developer from Indonesia specialising in Laravel and modern web applications. '
        . 'Explore projects, work experience, skills, and contact details.'
    ),
    'locale'      => env('SEO_LOCALE', 'en_US'),
    'country'     => env('SEO_COUNTRY', 'ID'),
    'alumni_of'   => env('SEO_ALUMNI_OF', 'Muhammadiyah University of Purworejo'),
    'knows_about' => ['PHP', 'Laravel', 'JavaScript', 'MySQL', 'Web Development', 'REST API'],

    // Path relative to /public — use a JPG/PNG (ideally 1200x630) for social previews.
    'image'       => env('SEO_IMAGE', '/assets/images/og-image.png'),

    // Official profile URLs (comma separated in .env). These become "sameAs" in JSON-LD.
    'same_as'     => array_values(array_filter(array_map('trim', explode(',', env(
        'SEO_SAME_AS',
        'https://github.com/dwipurnomo12'
    ))))),

    'twitter'     => env('SEO_TWITTER', ''), // e.g. @username
];
