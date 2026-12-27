<?php

// HiTechCloud eKYC API: configuration of hitechcloud/ekyc-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-ekyc-config

return [
    // API base URL; empty uses the SDK default (https://ekyc-api.hitechcloud.vn/v1).
    'base_url' => env('HITECHCLOUD_EKYC_URL'),

    // API key.
    'key' => env('HITECHCLOUD_EKYC_KEY'),

    // API secret used to sign requests (HMAC-SHA256).
    'secret' => env('HITECHCLOUD_EKYC_SECRET'),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_EKYC_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_EKYC_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_EKYC_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];
