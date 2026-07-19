<?php
// Minimal wrapper. Uses PHP mail() if SMTP is not configured.
// Swap to PHPMailer later without changing call sites.
function send_mail(string $to, string $subject, string $htmlBody): bool {
    $from  = cfg('mail.from_email') ?: 'no-reply@localhost';
    $name  = cfg('mail.from_name') ?: 'Admin';
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: {$name} <{$from}>\r\n";
    return @mail($to, $subject, $htmlBody, $headers);
}
