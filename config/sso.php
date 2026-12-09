<?php

return [
    'url' => env('SSO_URL', 'https://sso.yepelepe.web.id'),
    'client_id' => env('SSO_CLIENT_ID'),
    'client_secret' => env('SSO_CLIENT_SECRET'),
    'redirect_uri' => env('SSO_REDIRECT_URI', rtrim(env('APP_URL'), '/').'/sso/callback'),
];
