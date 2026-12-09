<?php
declare(strict_types=1);

/**
 * Email Notification Service (UTF-8 Bangla/English; uses PHPMailer if bundled or PHP mail() fallback)
 */
class MailService
{
    public static function send(string $toEmail, string $subject, string $htmlBody): bool
    {
        if (empty($toEmail) || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        require_once APP_PATH . '/Models/CmsContent.php';
        $config = require CONFIG_PATH . '/config.php';
        $mailCfg = $config['mail'] ?? [];
        $mailCfg['host'] = CmsContent::getSetting('smtp_host', '') ?: ($mailCfg['host'] ?? 'smtp.gmail.com');
        $mailCfg['port'] = CmsContent::getSetting('smtp_port', '') ?: ($mailCfg['port'] ?? 587);
        $mailCfg['username'] = CmsContent::getSetting('smtp_user', '') ?: ($mailCfg['username'] ?? '');
        $mailCfg['password'] = CmsContent::getSetting('smtp_pass', '') ?: ($mailCfg['password'] ?? '');
        $fromEmail = CmsContent::getSetting('smtp_from_email', '') ?: ($mailCfg['from_email'] ?? 'noreply@kabyankur.com');
        $fromName = CmsContent::getSetting('smtp_from_name', '') ?: ($mailCfg['from_name'] ?? 'Kabyankur Recitation Academy');

        $phpmailerPath = ROOT_PATH . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';
        if (file_exists($phpmailerPath) && !empty($mailCfg['username'])) {
            require_once $phpmailerPath;
            require_once ROOT_PATH . '/vendor/phpmailer/phpmailer/src/SMTP.php';
            require_once ROOT_PATH . '/vendor/phpmailer/phpmailer/src/Exception.php';

            try {
                $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                $mail->CharSet = 'UTF-8';
                $mail->isSMTP();
                $mail->Host = $mailCfg['host'] ?? 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = $mailCfg['username'];
                $mail->Password = $mailCfg['password'] ?? '';
                $mail->SMTPSecure = 'tls';
                $mail->Port = (int)($mailCfg['port'] ?? 587);
                $mail->setFrom($fromEmail, $fromName);
                $mail->addAddress($toEmail);
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body = $htmlBody;
                return $mail->send();
            } catch (Throwable $e) {
                error_log('MailService SMTP error: ' . $e->getMessage());
                return false;
            }
        }

        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . $fromName . ' <' . $fromEmail . '>',
        ];
        return @mail($toEmail, '=?UTF-8?B?' . base64_encode($subject) . '?=', $htmlBody, implode("\r\n", $headers));
    }
}
