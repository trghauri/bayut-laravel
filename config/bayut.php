<?php
return [
    'base_url' => env('BAYUT_BASE_URL', 'https://api.bayut.com/v1'),
    'token' => env('BAYUT_API_TOKEN'),
    'retries' => env('BAYUT_RETRIES', 3),
    'retry_delay_ms' => env('BAYUT_RETRY_DELAY_MS', 500),
];
