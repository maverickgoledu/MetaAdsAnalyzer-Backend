<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Meta Ads Analyzer Configuration
    |--------------------------------------------------------------------------
    |
    | Configuración específica para el analizador de anuncios de Meta
    |
    */

    'file_upload' => [
        'max_size' => env('META_ADS_MAX_FILE_SIZE', 10240), // 10MB en KB
        'allowed_extensions' => ['csv', 'xlsx', 'xls'],
        'storage_path' => env('META_ADS_STORAGE_PATH', 'uploads/meta_ads'),
    ],

    'analysis' => [
        'batch_size' => env('META_ADS_BATCH_SIZE', 1000),
        'timeout' => env('META_ADS_ANALYSIS_TIMEOUT', 300), // 5 minutos
        'cache_results' => env('META_ADS_CACHE_RESULTS', true),
        'cache_ttl' => env('META_ADS_CACHE_TTL', 3600), // 1 hora
    ],

    'dashboard' => [
        'refresh_interval' => env('DASHBOARD_REFRESH_INTERVAL', 30), // segundos
        'charts' => [
            'default_period' => env('DASHBOARD_DEFAULT_PERIOD', '30d'),
            'max_data_points' => env('DASHBOARD_MAX_DATA_POINTS', 100),
        ],
    ],

    'notifications' => [
        'enabled' => env('META_ADS_NOTIFICATIONS_ENABLED', true),
        'channels' => [
            'email' => env('META_ADS_EMAIL_NOTIFICATIONS', true),
            'database' => env('META_ADS_DB_NOTIFICATIONS', true),
        ],
    ],

    'api' => [
        'rate_limit' => env('META_ADS_API_RATE_LIMIT', 60), // requests per minute
        'pagination' => [
            'default_per_page' => env('API_DEFAULT_PER_PAGE', 15),
            'max_per_page' => env('API_MAX_PER_PAGE', 100),
        ],
    ],

    'security' => [
        'password_min_length' => env('PASSWORD_MIN_LENGTH', 8),
        'session_timeout' => env('SESSION_TIMEOUT', 120), // minutos
        'max_login_attempts' => env('MAX_LOGIN_ATTEMPTS', 5),
        'lockout_duration' => env('LOCKOUT_DURATION', 15), // minutos
    ],
];