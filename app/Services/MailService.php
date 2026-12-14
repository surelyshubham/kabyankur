<?php
declare(strict_types=1);

/**
 * Email Notification Service (UTF-8 Bangla/English)
 * Supports PHPMailer (if bundled), Pure-PHP SMTP (Brevo / cPanel), and mail() fallback.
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
        $host = CmsContent::getSetting('smtp_host', '') ?: (string)($mailCfg['host'] ?? '');
        $port = (int)(CmsContent::getSetting('smtp_port', '') ?: ($mailCfg['port'] ?? 587));
        $user = CmsContent::getSetting('smtp_user', '') ?: (string)($mailCfg['username'] ?? '');
        $pass = CmsContent::getSetting('smtp_pass', '') ?: (string)($mailCfg['password'] ?? '');
        $fromEmail = CmsContent::getSetting('smtp_from_email', '') ?: (string)($mailCfg['from_email'] ?? 'noreply@kabyankur.com');
        $fromName = CmsContent::getSetting('smtp_from_name', '') ?: (string)($mailCfg['from_name'] ?? 'Kabyankur Recitation Academy');

        $phpmailerPath = ROOT_PATH . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';
        if (file_exists($phpmailerPath) && $user !== '' && $host !== '') {
            require_once $phpmailerPath;
            require_once ROOT_PATH . '/vendor/phpmailer/phpmailer/src/SMTP.php';
            require_once ROOT_PATH . '/vendor/phpmailer/phpmailer/src/Exception.php';
            try {
                $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                $mail->CharSet = 'UTF-8';
                $mail->isSMTP();
                $mail->Host = $host;
                $mail->SMTPAuth = true;
                $mail->Username = $user;
                $mail->Password = $pass;
                $mail->SMTPSecure = $port === 465 ? 'ssl' : 'tls';
                $mail->Port = $port;
                $mail->setFrom($fromEmail, $fromName);
                $mail->addAddress($toEmail);
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body = $htmlBody;
                return $mail->send();
            } catch (Throwable $e) {
                return false;
            }
        }

        // Pure-PHP SMTP Socket Client (works on shared hosting without Composer)
        if ($host !== '' && $user !== '' && $pass !== '') {
            if (self::sendViaPureSmtp($host, $port, $user, $pass, $fromEmail, $fromName, $toEmail, $subject, $htmlBody)) {
                return true;
            }
        }

        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: =?UTF-8?B?' . base64_encode($fromName) . '?= <' . $fromEmail . '>',
        ];
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        return @mail($toEmail, $encodedSubject, $htmlBody, implode("\r\n", $headers));
    }

    private static function sendViaPureSmtp(
        string $host,
        int $port,
        string $user,
        string $pass,
        string $fromEmail,
        string $fromName,
        string $toEmail,
        string $subject,
        string $htmlBody
    ): bool {
        try {
            $remote = ($port === 465 ? 'ssl://' : 'tcp://') . $host . ':' . $port;
            $ctx = stream_context_create(['ssl' => ['verify_peer' => false, 'verify_peer_name' => false]]);
            $fp = @stream_socket_client($remote, $errno, $errstr, 12, STREAM_CLIENT_CONNECT, $ctx);
            if (!$fp) {
                return false;
            }
            stream_set_timeout($fp, 12);

            $read = static function () use ($fp): string {
                $data = '';
                while ($line = fgets($fp, 515)) {
                    $data .= $line;
                    if (isset($line[3]) && $line[3] === ' ') {
                        break;
                    }
                }
                return $data;
            };
            $cmd = static function (string $c, string $expect) use ($fp, $read): bool {
                fwrite($fp, $c . "\r\n");
                $res = $read();
                return str_starts_with($res, $expect);
            };

            if (!str_starts_with($read(), '220')) { fclose($fp); return false; }
            if (!$cmd('EHLO ' . ($_SERVER['HTTP_HOST'] ?? 'localhost'), '250')) { fclose($fp); return false; }

            if ($port === 587) {
                if (!$cmd('STARTTLS', '220')) { fclose($fp); return false; }
                if (!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) { fclose($fp); return false; }
                if (!$cmd('EHLO ' . ($_SERVER['HTTP_HOST'] ?? 'localhost'), '250')) { fclose($fp); return false; }
            }

            if (!$cmd('AUTH LOGIN', '334')) { fclose($fp); return false; }
            if (!$cmd(base64_encode($user), '334')) { fclose($fp); return false; }
            if (!$cmd(base64_encode($pass), '235')) { fclose($fp); return false; }
            if (!$cmd('MAIL FROM:<' . $fromEmail . '>', '250')) { fclose($fp); return false; }
            if (!$cmd('RCPT TO:<' . $toEmail . '>', '250')) { fclose($fp); return false; }
            if (!$cmd('DATA', '354')) { fclose($fp); return false; }

            $msg = "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <{$fromEmail}>\r\n"
                 . "To: <{$toEmail}>\r\n"
                 . "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n"
                 . "MIME-Version: 1.0\r\n"
                 . "Content-Type: text/html; charset=UTF-8\r\n"
                 . "Content-Transfer-Encoding: base64\r\n\r\n"
                 . chunk_split(base64_encode($htmlBody)) . "\r\n.";

            $ok = $cmd($msg, '250');
            @fwrite($fp, "QUIT\r\n");
            fclose($fp);
            return $ok;
        } catch (Throwable $e) {
            return false;
        }
    }
}
