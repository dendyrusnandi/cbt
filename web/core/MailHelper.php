<?php

class MailHelper
{
    public static function send($to, string $subject, string $htmlBody): bool
    {
        if (!config('mail.enabled', false)) {
            return false;
        }
        $recipients = is_array($to) ? implode(', ', array_filter($to)) : (string) $to;
        if ($recipients === '') {
            return false;
        }
        $from = config('mail.from_address', 'noreply@localhost');
        $fromName = config('mail.from_name', 'CBT Project');
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: {$fromName} <{$from}>\r\n";
        try {
            return @mail($recipients, $subject, $htmlBody, $headers);
        } catch (Throwable $e) {
            return false;
        }
    }
}
