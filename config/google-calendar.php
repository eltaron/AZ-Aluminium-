<?php

return [
    'default_auth_profile' => env('GOOGLE_CALENDAR_AUTH_PROFILE', 'service_account'),

    'auth_profiles' => [
        'service_account' => [
            'credentials' => env('GOOGLE_CALENDAR_SERVICE_ACCOUNT_CREDENTIALS', storage_path('app/google-calendar/service-account.json')),
            'calendar_id' => env('GOOGLE_CALENDAR_ID', ''),
        ],
        'oauth' => [
            'credentials' => [
                'client_id' => env('GOOGLE_CALENDAR_CLIENT_ID', ''),
                'client_secret' => env('GOOGLE_CALENDAR_CLIENT_SECRET', ''),
                'redirect_uri' => env('GOOGLE_CALENDAR_REDIRECT_URI', ''),
            ],
            'calendar_id' => env('GOOGLE_CALENDAR_ID', ''),
        ],
    ],
];
