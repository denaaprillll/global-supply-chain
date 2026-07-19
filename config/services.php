<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel'              => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | External Data APIs
    |--------------------------------------------------------------------------
    */

    // 1. Country master data — GitHub mledoze/countries dataset
    'countries_dataset' => [
        'url' => env(
            'COUNTRIES_DATASET_URL',
            'https://raw.githubusercontent.com/mledoze/countries/master/countries.json'
        ),
    ],

    // 2. Country enrichment — REST Countries API v3
    'restcountries' => [
        'url' => env('RESTCOUNTRIES_URL', 'https://restcountries.com/v3.1'),
    ],

    // 3. Exchange rates — ExchangeRate-API (free tier, no key required)
    'exchange_rate' => [
        'url' => env('EXCHANGE_RATE_URL', 'https://open.er-api.com/v6/latest'),
        'key' => env('EXCHANGE_RATE_API_KEY', ''),
    ],

    // 4. Weather — Open-Meteo (free, no key required)
    'open_meteo' => [
        'url' => env('OPEN_METEO_URL', 'https://api.open-meteo.com/v1/forecast'),
    ],

    // 5. Earthquakes — USGS Earthquake Hazards Program (free, no key required)
    'usgs' => [
        'url' => env('USGS_URL', 'https://earthquake.usgs.gov/fdsnws/event/1/query'),
    ],

    // 6. News — GNews API
    'gnews' => [
        'url' => env('GNEWS_URL', 'https://gnews.io/api/v4/search'),
        'key' => env('GNEWS_API_KEY', ''),
    ],
    'port' => [
        'key' => env('PORT_API_KEY'),
        'url' => env('PORT_API_URL'),
    ],

];
