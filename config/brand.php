<?php

return [
    'name' => env('BRAND_NAME', 'Al-Safar'),
    'wa_number' => env('BRAND_WA_NUMBER', '62XXXXXXXXXX'),
    'email' => env('BRAND_EMAIL', ''),
    'rekening' => [
        'bank' => env('REKENING_BANK', ''),
        'nomor' => env('REKENING_NOMOR', ''),
        'atas_nama' => env('REKENING_ATAS_NAMA', ''),
    ],
];
