<?php

return [
    // Domain erapor-smk.net sudah mati (NXDOMAIN); isi lewat .env bila ada server pengganti.
    'api_url' => env('ERAPOR_API_URL'),
    'dashboard_url' => env('ERAPOR_DASHBOARD_URL'),
    'register_url' => env('ERAPOR_REGISTER_URL'),
    'version_url' => env('ERAPOR_VERSION_URL'),
    'rapor_pts' => env('APP_PTS', FALSE),
    'bentuk_pendidikan' => explode(',', env('APP_JENJANG', 15)),
];
