<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'whatsapp' => [
        'number' => env('WHATSAPP_NUMBER'),
    ],

    'contact' => [
        'phone' => env('CONTACT_PHONE'),
        'email' => env('CONTACT_EMAIL'),
        'address' => env('CONTACT_ADDRESS'),
        'hours' => array_values(array_filter(array_map('trim', explode('|', env('CONTACT_HOURS', ''))))),
        'instagram' => env('CONTACT_INSTAGRAM'),
        'facebook' => env('CONTACT_FACEBOOK'),
        'maps' => env('CONTACT_MAPS'),
    ],

    'lead_notification_email' => env('LEAD_NOTIFICATION_EMAIL', env('ADMIN_EMAIL', 'admin@costurart.com')),

    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
    ],

];
