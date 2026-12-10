<?php

$environmentValue = static function (string $name): string {
    $value = getenv($name);
    if ($value === false || $value === '') {
        $value = $_SERVER[$name] ?? '';
    }
    return is_string($value) ? trim($value) : '';
};

return [
    'name' => 'LaptopPro',
    'base_path' => '/nexora',
    'base_url' => 'http://localhost',
    'timezone' => 'America/Argentina/Buenos_Aires',
    'google_oauth_client_id' => $environmentValue('GOOGLE_OAUTH_CLIENT_ID'),
    'google_oauth_client_secret' => $environmentValue('GOOGLE_OAUTH_CLIENT_SECRET'),
    'google_oauth_redirect_uri' => $environmentValue('GOOGLE_OAUTH_REDIRECT_URI'),
];
