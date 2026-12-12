<?php

return [
    'api_url' => 'http://sync.erapor-smk.net/api/v8/dapodik/',
    'dashboard_url' => 'http://app.erapor-smk.net/api/',
    'rapor_pts' => env('APP_PTS', FALSE),
    'bentuk_pendidikan' => explode(',', env('APP_JENJANG', 15)),
];
