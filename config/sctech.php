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
        ['label' => 'Projects', 'href' => '#'],
        ['label' => 'Bots', 'href' => '#'],
        ['label' => 'Services', 'href' => '#'],
        ['label' => 'Store', 'href' => '#'],
        ['label' => 'Blog', 'href' => '#'],
        ['label' => 'Docs', 'href' => '#'],
        ['label' => 'Contact', 'href' => '#'],
    ],

    'footer' => [
        'quick' => [
            ['label' => 'Home', 'route' => 'home'],
            ['label' => 'Projects', 'href' => '#'],
            ['label' => 'Bots', 'href' => '#'],
            ['label' => 'Services', 'href' => '#'],
        ],
        'resources' => [
            ['label' => 'Blog', 'href' => '#'],
            ['label' => 'Documentation', 'href' => '#'],
            ['label' => 'Store', 'href' => '#'],
            ['label' => 'Contact', 'href' => '#'],
        ],
        'legal' => [
            ['label' => 'Privacy Policy', 'href' => '#'],
            ['label' => 'Terms of Service', 'href' => '#'],
        ],
    ],

    // Real social links go here, e.g. ['label' => 'GitHub', 'href' => 'https://github.com/scmsohel'].
    // The footer shows the "Connect with us" column only when this list is not empty.
    'social' => [],
];
