<?php

return [
    'endpoint' => env('OMS_API_URL', 'https://example.com/api/orders'),
    'token' => env('OMS_API_TOKEN'),
    'timeout' => env('OMS_TIMEOUT', 10),
];
