<?php

return [
    'badge'    => 'By the numbers',
    'title'    => 'Numbers you can check yourself',
    'subtitle' => 'Each figure comes from the repository or the live demo, and links to where it can be verified.',
    'new_tab'  => 'opens in a new tab',

    'items' => [
        'tests' => [
            'label' => 'Automated tests',
            'desc'  => 'Tests that pass with php artisan test, including the certificate verification endpoint: valid, revoked, missing and bad request.',
            'cta'   => 'Browse the tests',
        ],
        'api' => [
            'label' => 'Public API endpoints',
            'desc'  => 'Read-only: categories, courses and certificate verification. The create, update and delete routes were removed from the public API until they are protected with Sanctum and an admin role.',
            'cta'   => 'Read the routes file',
        ],
        'langs' => [
            'label' => 'Languages on one codebase',
            'desc'  => 'English (left to right) and Arabic (right to left), switched by a language prefix in the URL.',
            'cta'   => 'See it in Arabic',
        ],
    ],

    'note' => 'Left out on purpose: user counts, revenue and success rates. Certified is a demo project, so there are none to report.',
];