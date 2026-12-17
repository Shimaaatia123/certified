<?php

/*
|--------------------------------------------------------------------------
| Certificate verification journey (English)
|--------------------------------------------------------------------------
| Six real steps, from issuing a certificate to the result on screen.
*/

return [

    'badge' => 'Verification journey',

    'title' => 'How a certificate gets verified',

    'description' => 'Six steps, from the moment a certificate is issued to the result on screen.',

    'steps' => [

        1 => [
            'title' => 'Certificate issued',
            'description' => 'A certificate record is created for one student and one course.',
        ],

        2 => [
            'title' => 'Unique ID assigned',
            'description' => 'The certificate gets its own ID. Anyone can use it later to check the certificate.',
        ],

        3 => [
            'title' => 'ID shared',
            'description' => 'The student shares the ID with whoever needs to confirm the certificate.',
        ],

        4 => [
            'title' => 'ID entered',
            'description' => 'The verifier types the ID into the form on this page. The form calls the public verification endpoint.',
        ],

        5 => [
            'title' => 'Record looked up',
            'description' => 'The server finds the certificate in the database and computes its SHA-256 fingerprint.',
        ],

        6 => [
            'title' => 'Result shown',
            'description' => 'The page shows whether the certificate is valid or revoked, with the student and the course.',
        ],

    ],

    'result_chip' => 'Valid or revoked',

    'play' => 'Play the journey',

    'replay' => 'Play again',

    'announce' => 'Step :n of :total: :title',

];