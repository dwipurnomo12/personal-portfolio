<?php

/*
|--------------------------------------------------------------------------
| Supported social platforms
|--------------------------------------------------------------------------
| key => [label, Font Awesome icon class, URL placeholder for the admin form]
| "same_as" = whether the link is an official profile for SEO (JSON-LD sameAs).
*/

return [
    'github'         => ['label' => 'GitHub',         'icon' => 'fa-brands fa-github',          'placeholder' => 'https://github.com/username',             'same_as' => true],
    'linkedin'       => ['label' => 'LinkedIn',       'icon' => 'fa-brands fa-linkedin-in',     'placeholder' => 'https://www.linkedin.com/in/username',    'same_as' => true],
    'instagram'      => ['label' => 'Instagram',      'icon' => 'fa-brands fa-instagram',       'placeholder' => 'https://instagram.com/username',          'same_as' => true],
    'x'              => ['label' => 'X (Twitter)',    'icon' => 'fa-brands fa-x-twitter',       'placeholder' => 'https://x.com/username',                  'same_as' => true],
    'facebook'       => ['label' => 'Facebook',       'icon' => 'fa-brands fa-facebook-f',      'placeholder' => 'https://facebook.com/username',           'same_as' => true],
    'youtube'        => ['label' => 'YouTube',        'icon' => 'fa-brands fa-youtube',         'placeholder' => 'https://youtube.com/@username',           'same_as' => true],
    'tiktok'         => ['label' => 'TikTok',         'icon' => 'fa-brands fa-tiktok',          'placeholder' => 'https://tiktok.com/@username',            'same_as' => true],
    'gitlab'         => ['label' => 'GitLab',         'icon' => 'fa-brands fa-gitlab',          'placeholder' => 'https://gitlab.com/username',             'same_as' => true],
    'stackoverflow'  => ['label' => 'Stack Overflow', 'icon' => 'fa-brands fa-stack-overflow',  'placeholder' => 'https://stackoverflow.com/users/...',     'same_as' => true],
    'medium'         => ['label' => 'Medium',         'icon' => 'fa-brands fa-medium',          'placeholder' => 'https://medium.com/@username',            'same_as' => true],
    'devto'          => ['label' => 'DEV',            'icon' => 'fa-brands fa-dev',             'placeholder' => 'https://dev.to/username',                 'same_as' => true],
    'dribbble'       => ['label' => 'Dribbble',       'icon' => 'fa-brands fa-dribbble',        'placeholder' => 'https://dribbble.com/username',           'same_as' => true],
    'behance'        => ['label' => 'Behance',        'icon' => 'fa-brands fa-behance',         'placeholder' => 'https://behance.net/username',            'same_as' => true],
    'whatsapp'       => ['label' => 'WhatsApp',       'icon' => 'fa-brands fa-whatsapp',        'placeholder' => 'https://wa.me/628xxxxxxxxxx',             'same_as' => false],
    'telegram'       => ['label' => 'Telegram',       'icon' => 'fa-brands fa-telegram',        'placeholder' => 'https://t.me/username',                   'same_as' => false],
    'email'          => ['label' => 'Email',          'icon' => 'fa-solid fa-envelope',         'placeholder' => 'you@example.com',                         'same_as' => false],
    'website'        => ['label' => 'Website',        'icon' => 'fa-solid fa-globe',            'placeholder' => 'https://example.com',                     'same_as' => true],
];
