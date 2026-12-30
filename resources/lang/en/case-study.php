<?php

return [
    'badge' => 'Project case study',
    'title' => 'Certified: certificates anyone can check',
    'lead' => 'A bilingual Laravel platform for courses and certificates. It is a demo portfolio project, so everything here can be verified in the code or on the live site.',
    'try' => 'Try the verification', 'code' => 'Read the code',
    'facts' => [['13', 'Eloquent models'], ['32', 'passing tests'], ['3', 'public read-only API routes'], ['EN · AR', 'with full RTL']],
    'nav' => ['cs-idea' => 'Idea', 'cs-flow' => 'Verification', 'cs-inside' => 'Backend', 'cs-story' => 'Progress', 'cs-contact' => 'Contact'],
    'idea' => ['title' => 'The idea', 'cards' => [
        ['fa-circle-question', 'The problem', 'A certificate is easy to claim and hard to check. Someone reading a CV has no quick way to confirm it.'],
        ['fa-lightbulb', 'The answer', 'Every certificate gets a unique code. A public page looks it up and shows the student, the course and whether it is valid or revoked.'],
        ['fa-user-check', 'Who it helps', 'A student shares one code, and an employer checks it in seconds without creating an account.'],
    ]],
    'flow' => ['title' => 'How a verification works', 'lead' => 'One request, from the browser to the database and back.', 'steps' => [
        ['Request', 'The page sends the certificate code to the API.'],
        ['Controller', 'CertificateController checks that the code was sent.'],
        ['Database', 'Eloquent loads the certificate with its student and course.'],
        ['Response', 'JSON returns the status and a SHA-256 fingerprint computed on request.'],
    ]],
    'live' => ['title' => 'Send a real request', 'hint' => 'This calls the live API of this site and shows its answer.', 'label' => 'Certificate code', 'send' => 'Send', 'missing' => 'No code', 'unknown' => 'Unknown code', 'wait' => 'Waiting for the server…', 'fail' => 'The request did not reach the server.'],
    'inside' => ['title' => 'Inside the backend', 'relations' => 'How the main tables relate', 'link' => 'View the code', 'cards' => [
        ['fa-user-shield', 'Admin dashboard', 'Management screens for courses, users, certificates and more, open to the admin role only.', 'blob/master/app/Http/Middleware/CheckBoundary.php'],
        ['fa-plug', 'Verification API', 'Read-only public endpoints with clear 200, 400 and 404 answers.', 'blob/master/routes/api.php'],
        ['fa-database', 'Data model', 'Courses, lessons, exams, results, enrollments and certificates, related through Eloquent.', 'tree/master/app/Models'],
        ['fa-language', 'Two languages', 'Language prefix in the URL, translation files and right-to-left layouts for Arabic.', 'tree/master/resources/lang'],
        ['fa-envelope', 'Contact form', 'Validated, rate limited, protected by a honeypot, saved first and then emailed.', 'blob/master/app/Http/Controllers/ContactMessageController.php'],
        ['fa-vial', 'Tests', 'Authentication, profile and certificate verification are covered by automated tests.', 'tree/master/tests/Feature'],
    ]],
    'story' => ['title' => 'Built, then reviewed and improved', 'columns' => [
        ['fa-cubes', 'The first version', ['Public website and admin area', 'CRUD for the platform content', 'Authentication and roles', 'REST-style API tested with Postman']],
        ['fa-screwdriver-wrench', 'Found and fixed', [['Removed unprotected write routes from the public API', '6c98a9a'], ['Deletes moved from GET to DELETE with CSRF', 'a87464b'], ['Uploaded images now survive a redeploy', 'ca423ae'], ['Removed claims and numbers with no data behind them', 'd53709b']]],
        ['fa-route', 'Next on the roadmap', ['Store each fingerprint and compare it on verification', 'Bring the management API back behind Sanctum', 'Add tests for the admin area and contact form']],
    ]],
    'author' => ['by' => 'Designed and built by', 'name' => 'Shaimaa Attia', 'text' => 'I work with PHP and Laravel. Ask me about any decision in this project.', 'facts' => [['fa-graduation-cap', '170-hour Full-Stack diploma'], ['fa-location-dot', 'Qalyubia, Egypt'], ['fa-briefcase', 'Open to remote, or on-site in Greater Cairo']], 'contact' => 'Send a message'],
];
