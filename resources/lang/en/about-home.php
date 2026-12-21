<?php

return [
    'badge' => 'About the project',
    'title_1' => 'A certificate platform',
    'title_2' => 'built to be checked.',
    'lead' => 'Certified is a Laravel portfolio project. Every certificate gets a unique ID that anyone can verify on a public page. It is a demo, so what you see here is what was built and what is still planned.',

    'story_1_title' => 'The problem',
    'story_1_text' => 'A certificate is easy to claim and hard to check. A public verification page lets anyone confirm it without an account.',
    'story_2_title' => 'The goal',
    'story_2_text' => 'Build the whole flow in Laravel: courses, certificates, a verification page and a small API, in English and Arabic.',
    'story_3_title' => 'The approach',
    'story_3_text' => 'Server-rendered Blade pages, a MySQL database, feature tests for the verification endpoint, and a Docker deployment.',

    'done_title' => 'Built and verified',
    'done_1' => 'Public verification page: a certificate ID returns valid, revoked or not found.',
    'done_2' => 'Feature tests for missing, unknown, valid and revoked certificate IDs.',
    'done_3' => 'Only three read-only API routes are public. The create, update and delete routes were removed.',
    'done_4' => 'Deletes use the DELETE method with CSRF protection.',
    'done_5' => 'Course images are stored on a persistent volume, so they survive a redeploy.',
    'done_6' => 'Full English and Arabic interface with right-to-left layouts.',

    'next_title' => 'On the roadmap',
    'next_1' => 'Store each certificate fingerprint and compare it at verification time. Today the SHA-256 fingerprint is calculated on request.',
    'next_2' => 'Bring the management API back, protected with Sanctum and an admin role.',
    'note' => 'Statistics, reviews and company names on this site are sample data.',

    'cta_verify' => 'Verify a certificate',
    'cta_courses' => 'Browse courses',
    'cta_source' => 'View the source',
];