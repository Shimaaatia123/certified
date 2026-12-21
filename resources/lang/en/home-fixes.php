<?php

return [
    'badge' => 'Found and fixed',
    'title_1' => 'Real problems from this project,',
    'title_2' => 'and how they were fixed.',
    'lead' => 'Not testimonials: Certified is a demo, so there are no real customers to quote. This is what was actually found while building it, with the commit behind each fix.',

    'carousel_label' => 'Problems found and fixed',
    'prev' => 'Previous fix',
    'next' => 'Next fix',
    'pause' => 'Pause automatic rotation',
    'go_to' => 'Show fix :n',

    'found' => 'Found',
    'cause' => 'Cause',
    'fixed' => 'Fixed',
    'cta_commit' => 'View the commit',
    'cta_history' => 'See the commit history',
    'history_chip' => 'Commit history',

    'api_tag' => 'Security',
    'api_title' => 'Write routes on the public API had no protection',
    'api_found' => 'The public API exposed create, update and delete routes with no authentication.',
    'api_cause' => 'The routes in routes/api.php had no auth middleware.',
    'api_fixed' => 'Only three read-only routes stay public. On the live site a removed route such as /api/users/all now returns 404.',

    'https_tag' => 'Deployment',
    'https_title' => 'Verification failed on the live site',
    'https_found' => 'The deployed verification page showed "Failed to fetch".',
    'https_cause' => 'Mixed content: the page loaded over HTTPS but requested the API over HTTP, so the browser blocked it.',
    'https_fixed' => 'The request now uses a relative URL, so it always follows the protocol of the page.',

    'storage_tag' => 'Storage',
    'storage_title' => 'Adding a course returned a 500 error',
    'storage_found' => 'Creating a course on the live site failed with a server error.',
    'storage_cause' => 'The log showed UnableToCreateDirectory: the container could not create the upload folder.',
    'storage_fixed' => 'The public disk now points to a persistent volume, so course images are saved and survive a redeploy.',

    'honest_tag' => 'Honest content',
    'honest_title' => 'A fingerprint label that promised too much',
    'honest_found' => 'The pages said "Hash verified", and a sample card showed fixed values.',
    'honest_cause' => 'The SHA-256 fingerprint is calculated on request and not compared with a stored value, and the sample card was hard-coded.',
    'honest_fixed' => 'It is now labelled as a SHA-256 fingerprint and the card says it is a sample. Storing and comparing the fingerprint is on the roadmap.',
];