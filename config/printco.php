<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Operational policy: Require payment verified before processing
    |--------------------------------------------------------------------------
    | Set to true to enforce that orders must have 'terverifikasi' payment status
    | before they can transition to 'diproses'.
    */
    'require_payment_verified_before_process' => env('REQUIRE_PAYMENT_VERIFIED_BEFORE_PROCESS', true),

    /*
    |--------------------------------------------------------------------------
    | Payment Instructions Configuration
    |--------------------------------------------------------------------------
    */
    'bank_accounts' => [
        [
            'bank' => 'BCA',
            'account_number' => '8830 1928 33',
            'account_name' => 'PRINT CO PERCETAKAN',
        ],
        [
            'bank' => 'Bank Mandiri',
            'account_number' => '1370 0019 2833 4',
            'account_name' => 'PRINT CO PERCETAKAN',
        ],
    ],

    'qris' => [
        'merchant_name' => 'PRINT.CO OFFICIAL QRIS',
        'nmid' => 'ID1020039281928',
    ],

    /*
    |--------------------------------------------------------------------------
    | Upload restrictions
    |--------------------------------------------------------------------------
    */
    'max_file_size_mb' => 20,
    'max_file_size_kb' => 20 * 1024,

    'allowed_extensions' => ['pdf', 'docx', 'jpg', 'jpeg', 'png'],

    'allowed_mimes' => [
        'application/pdf',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/msword',
        'image/jpeg',
        'image/png',
    ],
];

