<?php

/*
|--------------------------------------------------------------------------
| Certificate trust section (English)
|--------------------------------------------------------------------------
| Only describes what the project really does today.
| Planned work lives under "roadmap".
*/

return [

    'badge' => 'Verification',

    'title' => 'Verification that shows its work',

    'subtitle' => 'Every certificate can be checked online by its ID. This is what the check does today, and what is still planned.',

    'status' => [
        'implemented' => 'Implemented',
        'planned' => 'Planned',
    ],

    'features' => [

        'unique_id' => [
            'title' => 'Unique certificate ID',
            'description' => 'Each certificate has its own ID. It is the only input the verification needs.',
        ],

        'lookup' => [
            'title' => 'Live database lookup',
            'description' => 'The check reads the certificate record when you ask, so the answer matches what is stored.',
        ],

        'status' => [
            'title' => 'Valid or revoked',
            'description' => 'The result says whether the certificate is valid or revoked, and names the student and the course.',
        ],

        'fingerprint' => [
            'title' => 'SHA-256 fingerprint',
            'description' => 'A SHA-256 fingerprint is computed when the certificate is requested.',
        ],

        'readonly' => [
            'title' => 'Read-only public API',
            'description' => 'Public endpoints only read data. Create, update and delete routes are not exposed.',
        ],

        'tested' => [
            'title' => 'Covered by tests',
            'description' => 'A missing ID, an unknown ID, a valid certificate and a revoked one each have an automated test.',
        ],

    ],

    'roadmap' => [
        'title' => 'Planned next',
        'items' => [
            'Store each fingerprint and compare it during verification.',
            'Bring back the management API behind Sanctum, for admins only.',
        ],
    ],

    'panel' => [
        'label' => 'Sample result',
        'title' => 'Certificate verification',
        'description' => 'This is how a result looks. The values below are a sample, not a real certificate.',
        'certificate_id' => 'Certificate ID',
        'issue_date' => 'Issue date',
        'sample_date' => '15 Jan 2026',
        'status' => 'Status',
        'status_value' => 'Valid',
        'fingerprint' => 'SHA-256 fingerprint',
        'verify' => 'Open verification',
    ],

];