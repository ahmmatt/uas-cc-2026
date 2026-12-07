<?php

return [
    'nextcloud' => [
        'url' => env('NEXTCLOUD_URL', 'http://localhost:8080'),
        'sop_hr_url' => env('NEXTCLOUD_SOP_HR_URL', 'http://localhost:8080/apps/files'),
        'finance_url' => env('NEXTCLOUD_FINANCE_URL', 'http://localhost:8080/apps/files'),
    ],
];
