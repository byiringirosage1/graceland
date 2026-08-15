<?php

declare(strict_types=1);

namespace App\Services;

class MailService
{
    public function send(string $to, string $subject, string $body, ?string $toName = null): bool
    {
        $from = config('mail.from.address');
        $fromName = config('mail.from.name');

        if (class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
            return $this->sendWithPhpMailer($to, $subject, $body, $toName, $from, $fromName);
        }

        return $this->sendWithMail($to, $subject, $body, $toName, $from, $fromName);
    }

    public function sendTemplate(string $to, string $slug, array $vars, ?string $toName = null): bool
    {
        try {
            $db = \Core\Database::getInstance();
            $tpl = $db->fetch("SELECT * FROM email_templates WHERE slug = ? AND is_active = 1", [$slug]);
            if (!$tpl) {
                return false;
            }
            $subject = $this->replaceVars($tpl['subject'], $vars);
            $body = $this->wrapHtml($this->replaceVars($tpl['body'], $vars));
            return $this->send($to, $subject, $body, $toName);
        } catch (\Throwable $e) {
            error_log('Mail template error: ' . $e->getMessage());
            return false;
        }
    }

    private function replaceVars(string $text, array $vars): string
    {
        foreach ($vars as $key => $value) {
            $text = str_replace('{{' . $key . '}}', (string) $value, $text);
        }
        return $text;
    }

    private function wrapHtml(string $content): string
    {
        return '<!DOCTYPE html><html><head><meta charset="utf-8"><style>
            body{font-family:Georgia,serif;background:#f5f5f0;color:#2c2c2c;margin:0;padding:20px}
            .card{max-width:600px;margin:0 auto;background:#fff;border-radius:12px;padding:40px;box-shadow:0 4px 20px rgba(0,0,0,.08)}
            .logo{color:#1a5c3a;font-size:24px;font-weight:700;margin-bottom:24px}
            a{color:#c9a227}
            .footer{margin-top:32px;font-size:12px;color:#888;text-align:center}
        </style></head><body><div class="card">
            <div class="logo">Graceland Tourism</div>
            ' . $content . '
            <div class="footer">Graceland Tourism · Kigali, Rwanda · info@gracelandtourism.com</div>
        </div></body></html>';
    }

    private function sendWithPhpMailer(string $to, string $subject, string $body, ?string $toName, string $from, string $fromName): bool
    {
        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = config('mail.host');
            $mail->SMTPAuth = true;
            $mail->Username = config('mail.username');
            $mail->Password = config('mail.password');
            $mail->SMTPSecure = config('mail.encryption');
            $mail->Port = config('mail.port');
            $mail->setFrom($from, $fromName);
            $mail->addAddress($to, $toName ?? '');
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->send();
            return true;
        } catch (\Throwable $e) {
            error_log('PHPMailer error: ' . $e->getMessage());
            return false;
        }
    }

    private function sendWithMail(string $to, string $subject, string $body, ?string $toName, string $from, string $fromName): bool
    {
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            "From: {$fromName} <{$from}>",
            'X-Mailer: Graceland Tourism',
        ];
        $logFile = storage_path('logs/mail.log');
        @file_put_contents($logFile, date('c') . " TO:{$to} SUBJECT:{$subject}\n", FILE_APPEND);
        return @mail($to, $subject, $body, implode("\r\n", $headers));
    }
}
