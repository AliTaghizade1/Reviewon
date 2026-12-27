<?php
// mail/send.php — tries SMTP first (any recipient), then Resend

require_once __DIR__ . '/../config/mail.php';

require_once __DIR__ . '/send_resend.php';
require_once __DIR__ . '/send_smtp.php';

function app_send_email(string $to, string $subject, string $html): array
{
    $resend = resend_send_email($to, $subject, $html);

    if ($resend['success']) {
        return $resend;
    }

    if (smtp_is_configured()) {
        $smtp = smtp_send_email($to, $subject, $html);
        if ($smtp['success']) {
            return $smtp;
        }

        error_log('app_send_email: SMTP fallback failed: ' . ($smtp['message'] ?? 'unknown'));
    }

    $message = resend_user_message($resend);
    if (!smtp_is_configured()) {
        $message .= ' Configure a verified sender and API key, or set SMTP credentials.';
    }

    return ['success' => false, 'message' => $message];
}

function resend_user_message(array $result): string
{
    if (!empty($result['raw']['message']) && is_string($result['raw']['message'])) {
        return $result['raw']['message'];
    }
    return $result['message'] ?? 'Could not send the email.';
}
