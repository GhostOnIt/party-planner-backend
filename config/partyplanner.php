<?php

return [
    'trust_railway_edge' => (bool) env('TRUST_RAILWAY_EDGE', false),

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    */

    'name' => env('APP_NAME', 'Party Planner'),

    /*
    |--------------------------------------------------------------------------
    | Currency Settings
    |--------------------------------------------------------------------------
    */

    'currency' => [
        'code' => env('CURRENCY_CODE', 'XAF'),
        'symbol' => env('CURRENCY_SYMBOL', 'FCFA'),
        'decimal_places' => 0,
        'thousand_separator' => ' ',
        'decimal_separator' => ',',
    ],

    /*
    |--------------------------------------------------------------------------
    | Subscription Plans
    |--------------------------------------------------------------------------
    */

    'plans' => [
        'starter' => [
            'name' => 'Starter',
            'description' => 'Idéal pour les petits événements',
            'base_price' => env('PLAN_STARTER_PRICE', 5000),
            'included_guests' => env('PLAN_STARTER_GUESTS', 50),
            'price_per_extra_guest' => env('PLAN_STARTER_EXTRA_GUEST_PRICE', 50),
            'max_collaborators' => env('PLAN_STARTER_MAX_COLLABORATORS', 2),
            'features' => [
                'guest_management' => true,
                'task_management' => true,
                'budget_tracking' => true,
                'digital_invitations' => true,
                'photo_gallery' => true,
                'pdf_export' => false,
                'priority_support' => false,
                'custom_themes' => false,
            ],
        ],
        'pro' => [
            'name' => 'Pro',
            'description' => 'Pour les événements professionnels',
            'base_price' => env('PLAN_PRO_PRICE', 15000),
            'included_guests' => env('PLAN_PRO_GUESTS', 200),
            'price_per_extra_guest' => env('PLAN_PRO_EXTRA_GUEST_PRICE', 30),
            'max_collaborators' => env('PLAN_PRO_MAX_COLLABORATORS', PHP_INT_MAX),
            'features' => [
                'guest_management' => true,
                'task_management' => true,
                'budget_tracking' => true,
                'digital_invitations' => true,
                'photo_gallery' => true,
                'pdf_export' => true,
                'priority_support' => true,
                'custom_themes' => true,
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Free Tier Limits
    |--------------------------------------------------------------------------
    */

    'free_tier' => [
        'max_guests' => env('FREE_TIER_MAX_GUESTS', 10),
        'max_collaborators' => env('FREE_TIER_MAX_COLLABORATORS', 1),
        'max_events' => env('FREE_TIER_MAX_EVENTS', 1),
        'max_photos' => env('FREE_TIER_MAX_PHOTOS', 5),
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Settings
    |--------------------------------------------------------------------------
    */

    'payments' => [
        'mtn_mobile_money' => [
            'enabled' => env('MTN_ENABLED', false),
            'simulate' => env('MTN_SIMULATE', false), // Set to true for local dev without real API
            'name' => 'MTN Mobile Money',
            'api_user' => env('MTN_API_USER'),                   // UUID — sandbox: auto-généré / prod: fourni par MTN
            'api_key' => env('MTN_API_KEY'),                     // Secret — sandbox: auto-généré / prod: fourni par MTN
            'subscription_key' => env('MTN_SUBSCRIPTION_KEY'),  // Primary Key (Ocp-Apim-Subscription-Key)
            'subscription_key_secondary' => env('MTN_SUBSCRIPTION_KEY_SECONDARY'), // Secondary Key (backup)
            'callback_url' => env('MTN_CALLBACK_URL'),           // HTTPS obligatoire en production
            'webhook_secret' => env('MTN_WEBHOOK_SECRET'),       // Secret HMAC pour valider les callbacks MTN
            'webhook_require_signature' => env('MTN_WEBHOOK_REQUIRE_SIGNATURE', false), // true = rejette callbacks sans X-Callback-Signature
            'environment' => env('MTN_ENVIRONMENT', 'sandbox'), // sandbox | mtncongo | mtncameroon | mtnuganda …
            'currency' => env('MTN_CURRENCY', 'XAF'), // EUR pour sandbox, XAF pour Congo/Cameroun en prod
            // HTTP client configuration for momo-api (Symfony HttpClient)
            'http' => [
                'timeout' => env('MTN_HTTP_TIMEOUT', 30),
                'verify_ssl' => env('MTN_HTTP_VERIFY_SSL', true), // Toujours true en production
            ],
        ],
        'airtel_money' => [
            'enabled' => env('AIRTEL_ENABLED', false),
            'name' => 'Airtel Money',
            'api_url' => env('AIRTEL_API_URL', 'https://openapi.airtel.africa'),
            'client_id' => env('AIRTEL_CLIENT_ID'),
            'client_secret' => env('AIRTEL_CLIENT_SECRET'),
            'callback_url' => env('AIRTEL_CALLBACK_URL'),
            'environment' => env('AIRTEL_ENVIRONMENT', 'sandbox'),
        ],
        'pawapay' => [
            'enabled' => env('PAWAPAY_ENABLED', false),
            'name' => 'pawaPay',
            'environment' => env('PAWAPAY_ENVIRONMENT', 'sandbox'),
            'simulate' => env('PAWAPAY_SIMULATE', false),
            'base_url' => env('PAWAPAY_BASE_URL', 'https://api.sandbox.pawapay.io'),
            'api_token' => env('PAWAPAY_API_TOKEN'),
            'currency' => env('PAWAPAY_CURRENCY', env('CURRENCY_CODE', 'XAF')),
            'test_amount' => env('PAWAPAY_TEST_AMOUNT'),
            'test_currency' => env('PAWAPAY_TEST_CURRENCY', 'XOF'),
            'timeout' => env('PAWAPAY_HTTP_TIMEOUT', 30),
            'default_country' => env('PAWAPAY_DEFAULT_COUNTRY', 'COG'),
            'default_provider' => env('PAWAPAY_DEFAULT_PROVIDER', 'AIRTEL_COG'),
            'countries' => [
                'COG' => [
                    'iso2' => 'CG',
                    'name' => 'Congo-Brazzaville',
                    'currency' => 'XAF',
                    'calling_code' => '242',
                    'national_phone_regex' => '/^0[456]\d{7}$/',
                    'providers' => [
                        'MTN_MOMO_COG' => ['name' => 'MTN Mobile Money', 'prefixes' => ['06']],
                        'AIRTEL_COG' => ['name' => 'Airtel Money', 'prefixes' => ['04', '05']],
                    ],
                ],
                'COD' => [
                    'iso2' => 'CD',
                    'name' => 'RDC',
                    'currency' => env('PAWAPAY_COD_CURRENCY', 'CDF'),
                    'calling_code' => '243',
                    'national_phone_regex' => '/^0?[89]\d{8}$/',
                    'providers' => [
                        'AIRTEL_COD' => ['name' => 'Airtel Money', 'prefixes' => ['97']],
                        'ORANGE_COD' => ['name' => 'Orange Money', 'prefixes' => ['89']],
                        'VODACOM_MPESA_COD' => ['name' => 'Vodacom M-Pesa', 'prefixes' => ['81']],
                    ],
                ],
                'CMR' => [
                    'iso2' => 'CM',
                    'name' => 'Cameroun',
                    'currency' => 'XAF',
                    'calling_code' => '237',
                    'national_phone_regex' => '/^6\d{8}$/',
                    'providers' => [
                        'MTN_MOMO_CMR' => ['name' => 'MTN Mobile Money', 'prefixes' => ['65']],
                    ],
                ],
                'GAB' => [
                    'iso2' => 'GA',
                    'name' => 'Gabon',
                    'currency' => 'XAF',
                    'calling_code' => '241',
                    'national_phone_regex' => '/^0?[67]\d{7}$/',
                    'providers' => [
                        'AIRTEL_GAB' => ['name' => 'Airtel Money', 'prefixes' => ['06', '07']],
                    ],
                ],
                'SEN' => [
                    'iso2' => 'SN',
                    'name' => 'Sénégal',
                    'currency' => 'XOF',
                    'calling_code' => '221',
                    'national_phone_regex' => '/^(7[015678]\d{7})$/',
                    'providers' => [
                        'ORANGE_SEN' => ['name' => 'Orange Money', 'prefixes' => ['71', '77', '78']],
                        'FREE_SEN' => ['name' => 'Free Money', 'prefixes' => ['76']],
                        'WAVE_SEN' => ['name' => 'Wave', 'prefixes' => ['70', '75']],
                    ],
                ],
                'CIV' => [
                    'iso2' => 'CI',
                    'name' => "Côte d'Ivoire",
                    'currency' => 'XOF',
                    'calling_code' => '225',
                    'national_phone_regex' => '/^0[157]\d{8}$/',
                    'providers' => [
                        'ORANGE_CIV' => ['name' => 'Orange Money', 'prefixes' => ['07']],
                        'MTN_MOMO_CIV' => ['name' => 'MTN Mobile Money', 'prefixes' => ['05']],
                        'WAVE_CIV' => ['name' => 'Wave', 'prefixes' => ['01']],
                    ],
                ],
            ],
            'callbacks' => [
                'deposits' => env('PAWAPAY_DEPOSITS_CALLBACK_URL', env('APP_URL') . '/api/webhooks/pawapay/deposits'),
                'payouts' => env('PAWAPAY_PAYOUTS_CALLBACK_URL', env('APP_URL') . '/api/webhooks/pawapay/payouts'),
                'refunds' => env('PAWAPAY_REFUNDS_CALLBACK_URL', env('APP_URL') . '/api/webhooks/pawapay/refunds'),
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | File Upload Settings
    |--------------------------------------------------------------------------
    */

    'uploads' => [
        'photos' => [
            'max_size' => env('PHOTO_MAX_SIZE', 10240), // in KB (10MB)
            'max_per_upload' => env('PHOTO_MAX_PER_UPLOAD', 20),
            'allowed_types' => ['jpeg', 'jpg', 'png', 'gif', 'webp'],
            'thumbnail_width' => 300,
            'thumbnail_height' => 200,
        ],
        'csv' => [
            'max_size' => env('CSV_MAX_SIZE', 2048), // in KB (2MB)
            'allowed_types' => ['csv', 'txt'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Notification Settings
    |--------------------------------------------------------------------------
    */

    'notifications' => [
        'channels' => ['email', 'database'],
        'reminders' => [
            'event_days_before' => [7, 3, 1], // Send reminders X days before event
            'task_days_before' => [3, 1], // Send reminders X days before task due date
            'rsvp_days_after' => [7, 14], // Send RSVP reminders X days after invitation sent
        ],
        'budget_alert_threshold' => env('BUDGET_ALERT_THRESHOLD', 90), // Alert when X% of budget is reached
    ],

    /*
    |--------------------------------------------------------------------------
    | Invitation Settings
    |--------------------------------------------------------------------------
    */

    'invitations' => [
        'token_length' => 32,
        'default_template' => 'classic',
        'templates' => [
            'classic' => [
                'name' => 'Classique',
                'description' => 'Design élégant et intemporel',
            ],
            'modern' => [
                'name' => 'Moderne',
                'description' => 'Design minimaliste et contemporain',
            ],
            'elegant' => [
                'name' => 'Élégant',
                'description' => 'Design sophistiqué avec dorures',
            ],
            'fun' => [
                'name' => 'Fun',
                'description' => 'Design coloré et festif',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Event Settings
    |--------------------------------------------------------------------------
    */

    'events' => [
        'max_title_length' => 255,
        'max_description_length' => 5000,
        'allow_past_dates' => false, // For editing existing events
        'default_status' => 'upcoming',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Settings
    |--------------------------------------------------------------------------
    |
    | Configure refresh token behaviour (lifetime & idle timeout).
    |
    */

    'auth' => [
        // Number of days a refresh token remains valid (absolute lifetime) when "remember me" is checked
        'refresh_token_ttl_days' => env('REFRESH_TOKEN_TTL_DAYS', 30),

        // Number of days a refresh token remains valid when "remember me" is NOT checked (short session)
        'refresh_token_ttl_days_short' => env('REFRESH_TOKEN_TTL_DAYS_SHORT', 1),

        // Number of minutes of inactivity after which the refresh token is considered idle-expired.
        // Set to null to disable idle timeout and rely only on absolute TTL.
        'refresh_token_idle_timeout_minutes' => env('REFRESH_TOKEN_IDLE_TIMEOUT_MINUTES', 60 * 24 * 7), // 7 days
    ],

    /*
    |--------------------------------------------------------------------------
    | Export Settings
    |--------------------------------------------------------------------------
    */

    'exports' => [
        'pdf' => [
            'paper_size' => 'a4',
            'orientation' => 'portrait',
        ],
        'guests' => [
            'formats' => ['csv', 'xlsx', 'pdf'],
        ],
        'budget' => [
            'formats' => ['pdf', 'xlsx'],
        ],
    ],

];
