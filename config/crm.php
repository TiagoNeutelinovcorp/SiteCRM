<?php

return [
    'openai_api_key' => env('OPENAI_API_KEY'),
    'openai_model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
    'business_timezone' => env('CRM_TIMEZONE', 'Europe/Lisbon'),
    'business_hours' => [
        'start' => 9,
        'end' => 18,
    ],
    'follow_up_interval_days' => 2,
];
