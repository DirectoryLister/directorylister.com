<?php

declare(strict_types=1);

use function DI\env;

return [

    'debug' => env('APP_DEBUG', false),

    'environment' => env('APP_ENV', 'production'),

    'date_format' => env('DATE_FORMAT', 'Y-m-d H:i:s'),

    'timezone' => env('TIMEZONE', date_default_timezone_get()),

    'github_base_uri' => env('GITHUB_BASE_URI', 'https://api.github.com/'),
    'github_token' => env('GITHUB_TOKEN', ''),

];
