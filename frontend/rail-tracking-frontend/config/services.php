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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'rail_gps' => [
        // Example: https://gps.internal/api/trains/{trainNumber}/location
        'location_url' => env('RAIL_GPS_LOCATION_URL'),
        'token' => env('RAIL_GPS_TOKEN'),
        'api_key' => env('RAIL_GPS_API_KEY'),
        'api_key_header' => env('RAIL_GPS_API_KEY_HEADER', 'X-API-Key'),
        'demo' => env('RAIL_GPS_DEMO', false),
    ],

];
