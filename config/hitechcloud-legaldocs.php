<?php

// HiTechCloud Legal Docs: configuration of hitechcloud/legaldocs-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-legaldocs-config

return [
    // API base URL; empty uses the SDK default (https://legaldocs-public.hitechcloud.vn/v1/open).
    'base_url' => env('HITECHCLOUD_LEGALDOCS_URL'),

    // API key (sent as a bearer token).
    'key' => env('HITECHCLOUD_LEGALDOCS_KEY'),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_LEGALDOCS_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_LEGALDOCS_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_LEGALDOCS_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];
