<?php

return [
    // Site Information
    'site_name' => env('IAP_SITE_NAME', 'Notez Wiz'),
    'admin_email' => env('IAP_ADMIN_EMAIL', 'admin@example.com'),

    // SMTP Configuration
    'mail_type' => env('IAP_MAIL_TYPE', 'smtp'),
    'smtp_host' => env('MAIL_HOST', 'smtp.gmail.com'),
    'smtp_user' => env('MAIL_USERNAME', ''),
    'smtp_pass' => env('MAIL_PASSWORD', ''),
    'smtp_port' => env('MAIL_PORT', 465),
    'smtp_secure' => env('IAP_SMTP_SECURE', 'ssl'),
];
?>
