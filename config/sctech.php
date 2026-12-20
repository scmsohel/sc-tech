<?php

/*
|--------------------------------------------------------------------------
| SC Tech site settings (menu, footer links, social links)
|--------------------------------------------------------------------------
| An item with 'route' links to a real page. An item with only 'href' => '#'
| is a placeholder until that page is built (Phase 2/3). Labels are translated
| with __() when shown, so keep them in English here.
*/

return [
    // Set TRUSTED_PROXIES=* (or a comma list of proxy IPs) in .env when the site is behind an HTTPS proxy.
    'trusted_proxies' => env('TRUSTED_PROXIES'),

    'tagline' => 'Innovate · Automate · Grow',

    'nav' => [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'Projects', 'route' => 'projects.index'],
        ['label' => 'Bots', 'route' => 'bots.index'],
        ['label' => 'Services', 'route' => 'services.index'],
        ['label' => 'Store', 'route' => 'store'],
        ['label' => 'Blog', 'route' => 'blog.index'],
        ['label' => 'Docs', 'route' => 'docs.index'],
        ['label' => 'Contact', 'route' => 'contact'],
    ],

    'footer' => [
        'quick' => [
            ['label' => 'Home', 'route' => 'home'],
            ['label' => 'Projects', 'route' => 'projects.index'],
            ['label' => 'Bots', 'route' => 'bots.index'],
            ['label' => 'Services', 'route' => 'services.index'],
        ],
        'resources' => [
            ['label' => 'Blog', 'route' => 'blog.index'],
            ['label' => 'Documentation', 'route' => 'docs.index'],
            ['label' => 'Store', 'route' => 'store'],
            ['label' => 'Contact', 'route' => 'contact'],
        ],
        // Privacy Policy / Terms pages are not built yet (they need the owner's real text).
        'legal' => [],
    ],

    // Real social links go here, e.g. ['label' => 'GitHub', 'href' => 'https://github.com/scmsohel'].
    // The footer shows the "Connect with us" column only when this list is not empty.
    'social' => [],
];
