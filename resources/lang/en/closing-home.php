<?php

return [
    'faq' => [
        'title' => 'Questions a reviewer would ask',
        'lead' => 'Each answer comes with a link, so you can check it.',
        'real' => ['q' => 'Is this a real certification platform?', 'a' => 'No. It is a demo project built by Shaimaa Attia with Laravel.', 'proof' => 'Read the source code'],
        'how' => ['q' => 'How does certificate verification work?', 'a' => 'You enter a certificate ID. The server looks it up and returns the student, the course and whether it is valid or revoked.', 'proof' => 'Try the verification'],
        'hash' => ['q' => 'What does the SHA-256 fingerprint prove?', 'a' => 'Not tampering protection yet. It is calculated on each request and is not compared with a stored value. That comparison is planned.', 'proof' => 'See the code'],
        'api' => ['q' => 'Can anyone change data through the API?', 'a' => 'The public API routes only read. The routes that added, edited and deleted data without protection were removed.', 'proof' => 'See the API routes'],
        'tests' => ['q' => 'Is the verification tested?', 'a' => 'Yes. Feature tests cover a missing ID, an unknown ID, a valid certificate and a revoked one.', 'proof' => 'Open the tests'],
    ],
    ];
