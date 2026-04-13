<?php

return [
    'rapid_api_key' => env('TRAPI_RAPIDAPI_KEY'),
    'rapid_api_host' => env('TRAPI_RAPIDAPI_HOST', 'turkey-business-calendar-api.p.rapidapi.com'),
    'proxy_secret' => env('TRAPI_PROXY_SECRET'),
    'base_url' => env('TRAPI_BASE_URL'),
    'timeout' => env('TRAPI_TIMEOUT', 30),
];
