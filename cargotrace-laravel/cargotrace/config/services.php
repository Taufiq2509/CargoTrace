<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    | This file is the default Laravel config/services.php with one addition
    | at the bottom (openweather) for WeatherService's external API integration.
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

    // CargoTrace addition: external weather API (see App\Services\WeatherService).
    'openweather' => [
        'key' => env('OPENWEATHER_API_KEY'),
    ],

    // CargoTrace addition: external GNews API (https://gnews.io) for global & national maritime intelligence.
    'gnews' => [
        'key' => env('GNEWS_API_KEY'),
        'endpoint' => env('GNEWS_ENDPOINT', 'https://gnews.io/api/v4'),
    ],

];
