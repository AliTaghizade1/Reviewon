<?php
// Local overrides are ignored by Git; environment variables work for deployed environments.
$mailLocal = __DIR__ . '/mail.local.php';
if (is_readable($mailLocal)) {
    require $mailLocal;
}

if (!defined('RESEND_API_KEY')) {
    define('RESEND_API_KEY', getenv('REVIEWON_RESEND_API_KEY') ?: '');
}
if (!defined('RESEND_FROM_EMAIL')) {
    define('RESEND_FROM_EMAIL', getenv('REVIEWON_RESEND_FROM_EMAIL') ?: '');
}
if (!defined('RESEND_FROM_NAME')) {
    define('RESEND_FROM_NAME', getenv('REVIEWON_RESEND_FROM_NAME') ?: 'Reviewon');
}

foreach ([
    'SMTP_HOST' => 'REVIEWON_SMTP_HOST',
    'SMTP_USER' => 'REVIEWON_SMTP_USER',
    'SMTP_PASS' => 'REVIEWON_SMTP_PASSWORD',
    'SMTP_FROM_EMAIL' => 'REVIEWON_SMTP_FROM_EMAIL',
    'SMTP_FROM_NAME' => 'REVIEWON_SMTP_FROM_NAME',
] as $constant => $environmentVariable) {
    if (!defined($constant)) {
        define($constant, getenv($environmentVariable) ?: '');
    }
}

if (!defined('SMTP_PORT')) {
    define('SMTP_PORT', (int)(getenv('REVIEWON_SMTP_PORT') ?: 587));
}
