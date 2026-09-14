<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'gemini' => [
    'key' => env('GEMINI_API_KEY'),
],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'chariow' => [
    'key' => env('CHARIOW_API_KEY'),
    'produits' => [
        'prd_b5efsx4d' => ['jours' => 7,  'montant' => 600,  'type' => 'hebdo'],
        'prd_1wnkv2n0' => ['jours' => 15, 'montant' => 900,  'type' => '15j'],
        'prd_pyxp1k18' => ['jours' => 30, 'montant' => 1650, 'type' => 'mensuel'],
        'prd_rijheqip' => ['jours' => 90, 'montant' => 4500, 'type' => '3mois'],
    ],
],


    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
