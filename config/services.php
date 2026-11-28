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

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID', ''),
        'client_secret' => env('GOOGLE_CLIENT_SECRET', ''),
        'redirect' => env('GOOGLE_REDIRECT_URI', env('APP_URL') . '/auth/google/callback'),
        'calendar_id' => env('GOOGLE_CALENDAR_ID', ''),
        'api_key' => env('GOOGLE_API_KEY', ''),
    ],

    'apple' => [
        'client_id' => env('APPLE_CLIENT_ID', ''),
        'team_id' => env('APPLE_TEAM_ID', ''),
        'key_id' => env('APPLE_KEY_ID', ''),
        'private_key' => env('APPLE_PRIVATE_KEY'),
        'private_key_path' => env('APPLE_PRIVATE_KEY_PATH'),
        'redirect' => env('APPLE_REDIRECT_URI', env('APP_URL') . '/auth/apple/callback'),
    ],

    'whatsapp' => [
        'business_phone_number_id' => env('WHATSAPP_BUSINESS_PHONE_NUMBER_ID', ''),
        'api_token' => env('WHATSAPP_API_TOKEN', ''),
        'api_url' => env('WHATSAPP_API_URL', 'https://graph.facebook.com/v18.0/'),
        'webhook_verify_token' => env('WHATSAPP_WEBHOOK_VERIFY_TOKEN', 'azaluminium_verify'),
        'default_country_code' => env('WHATSAPP_DEFAULT_COUNTRY_CODE', '20'),
    ],

    'facebook' => [
        'page_id' => env('FACEBOOK_PAGE_ID', ''),
        'access_token' => env('FACEBOOK_ACCESS_TOKEN', ''),
        'verify_token' => env('FACEBOOK_VERIFY_TOKEN', 'azaluminium_fb_verify'),
    ],

    'payment_gateway' => [
        'provider' => env('PAYMENT_GATEWAY_PROVIDER', ''),
        'url' => env('PAYMENT_GATEWAY_URL', ''),
        'callback' => env('PAYMENT_GATEWAY_CALLBACK_URL', env('APP_URL') . '/payment/callback'),
    ],

];
