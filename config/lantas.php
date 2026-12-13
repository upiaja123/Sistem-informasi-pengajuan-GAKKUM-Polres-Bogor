<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Letter Numbering Configuration
    |--------------------------------------------------------------------------
    |
    | Initial sequence value before the first letter is issued.
    | Default 974 means the very first issued letter will be 975.
    |
    */
    'letter_sequence_start' => (int) env('LETTER_SEQUENCE_START', 974),

    /*
    |--------------------------------------------------------------------------
    | Security & Session Controls
    |--------------------------------------------------------------------------
    */
    'admin_idle_timeout_minutes' => (int) env('ADMIN_IDLE_TIMEOUT_MINUTES', 15),
    'max_login_attempts' => (int) env('MAX_LOGIN_ATTEMPTS', 5),
    'lockout_minutes' => (int) env('LOCKOUT_MINUTES', 15),

    /*
    |--------------------------------------------------------------------------
    | Document Retention & Malware Scanning
    |--------------------------------------------------------------------------
    */
    'retention_days' => (int) env('DOCUMENT_RETENTION_DAYS', 365),
    'malware_scanner' => env('MALWARE_SCANNER', 'basic'), // 'clamav' | 'basic'
    'clamav_socket' => env('CLAMAV_SOCKET', '/var/run/clamav/clamd.ctl'),
    'clamav_binary' => env('CLAMAV_BINARY', 'clamdscan'),

    /*
    |--------------------------------------------------------------------------
    | Deterministic HMAC Key for Encrypted Field Indexing (e.g., NIK)
    |--------------------------------------------------------------------------
    */
    'nik_hmac_key' => env('NIK_HMAC_KEY', env('APP_KEY')),

    /*
    |--------------------------------------------------------------------------
    | WhatsApp Gateway Configuration (Optional OTP / Verification Channel)
    |--------------------------------------------------------------------------
    */
    'whatsapp_driver' => env('WHATSAPP_DRIVER', 'log'), // 'log' | 'gateway'
    'whatsapp_endpoint' => env('WHATSAPP_ENDPOINT', 'https://api.fonnte.com/send'),
    'whatsapp_token' => env('WHATSAPP_API_TOKEN', ''),
];
