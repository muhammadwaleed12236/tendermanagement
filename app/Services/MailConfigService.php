<?php

namespace App\Services;

use App\Models\ErpSystemSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\MessageConverter;

class MailConfigService
{
    public const CATEGORY = 'mail_settings';

    private static bool $phpmailExtended = false;

    /**
     * Retrieve normalized mail settings stored in DB.
     *
     * @return array<string, mixed>
     */
    public static function getStoredSettings(): array
    {
        $defaults = [
            'driver' => 'auto',
            'host' => '',
            'port' => '587',
            'encryption' => 'tls',
            'username' => '',
            'has_password' => false,
            'password' => '',
            'from_address' => '',
            'from_name' => 'Al-Madina Enterprises | ERP',
            'allow_self_signed' => false,
        ];

        try {
            if (!Schema::hasTable('erp_system_settings')) {
                return $defaults;
            }

            $rows = ErpSystemSetting::where('category', self::CATEGORY)
                ->pluck('setting_value', 'setting_key')
                ->toArray();

            if (empty($rows)) {
                return $defaults;
            }

            $decryptedPassword = '';
            $rawPassword = (string) ($rows['password_enc'] ?? '');
            if ($rawPassword !== '') {
                try {
                    $decryptedPassword = Crypt::decryptString($rawPassword);
                } catch (\Throwable) {
                    $decryptedPassword = '';
                }
            }

            return [
                'driver' => in_array(($rows['driver'] ?? 'auto'), ['auto', 'smtp', 'phpmail', 'sendmail', 'log'], true)
                    ? (string) $rows['driver']
                    : 'auto',
                'host' => trim((string) ($rows['host'] ?? '')),
                'port' => trim((string) ($rows['port'] ?? '587')) ?: '587',
                'encryption' => in_array(($rows['encryption'] ?? 'tls'), ['tls', 'ssl', 'none'], true)
                    ? (string) $rows['encryption']
                    : 'tls',
                'username' => trim((string) ($rows['username'] ?? '')),
                'has_password' => $rawPassword !== '',
                'password' => $decryptedPassword,
                'from_address' => trim((string) ($rows['from_address'] ?? '')),
                'from_name' => trim((string) ($rows['from_name'] ?? '')) ?: 'Al-Madina Enterprises | ERP',
                'allow_self_signed' => ($rows['allow_self_signed'] ?? '0') === '1',
            ];
        } catch (\Throwable) {
            return $defaults;
        }
    }

    /**
     * Persist email/SMTP configuration into erp_system_settings.
     *
     * @param  array<string, mixed>  $data
     */
    public static function saveSettings(array $data, ?int $userId = null): void
    {
        $existing = self::getStoredSettings();

        $pairs = [
            'driver' => (string) ($data['driver'] ?? 'auto'),
            'host' => trim((string) ($data['host'] ?? '')),
            'port' => trim((string) ($data['port'] ?? '587')) ?: '587',
            'encryption' => (string) ($data['encryption'] ?? 'tls'),
            'username' => trim((string) ($data['username'] ?? '')),
            'from_address' => trim((string) ($data['from_address'] ?? '')),
            'from_name' => trim((string) ($data['from_name'] ?? '')) ?: 'Al-Madina Enterprises | ERP',
            'allow_self_signed' => !empty($data['allow_self_signed']) ? '1' : '0',
        ];

        $newPassword = (string) ($data['password'] ?? '');
        if ($newPassword !== '') {
            $pairs['password_enc'] = Crypt::encryptString($newPassword);
        } elseif (!empty($data['clear_password'])) {
            $pairs['password_enc'] = '';
        } elseif (!$existing['has_password']) {
            $pairs['password_enc'] = '';
        }

        foreach ($pairs as $key => $val) {
            ErpSystemSetting::updateOrCreate(
                [
                    'category' => self::CATEGORY,
                    'scope_type' => 'global',
                    'module_id' => 'global',
                    'setting_key' => $key,
                ],
                [
                    'sub_pages_scope' => true,
                    'setting_value' => (string) $val,
                    'updated_by' => $userId,
                ]
            );
        }

        self::applyRuntimeConfig();
    }

    /**
     * Register custom PHP native mail() Symfony transport for shared hosting where sendmail binary path triggers open_basedir.
     */
    public static function registerPhpmailDriver(): void
    {
        if (self::$phpmailExtended) {
            return;
        }
        self::$phpmailExtended = true;

        Mail::extend('phpmail', function (array $config = []) {
            return new class extends AbstractTransport {
                protected function doSend(SentMessage $message): void
                {
                    if (!function_exists('mail')) {
                        throw new \RuntimeException('PHP mail() function is disabled on this server.');
                    }

                    $email = MessageConverter::toEmail($message->getOriginalMessage());
                    $toList = array_map(fn ($addr) => $addr->toString(), $email->getTo());
                    if (empty($toList)) {
                        throw new \RuntimeException('No recipient address specified.');
                    }

                    $to = implode(', ', $toList);
                    $subject = (string) ($email->getSubject() ?? '');
                    $fromAddresses = $email->getFrom();
                    $fromEmail = !empty($fromAddresses)
                        ? $fromAddresses[0]->getAddress()
                        : (string) Config::get('mail.from.address', 'noreply@localhost');
                    $fromHeader = !empty($fromAddresses)
                        ? $fromAddresses[0]->toString()
                        : $fromEmail;

                    $html = $email->getHtmlBody();
                    $text = $email->getTextBody();

                    $headers = [
                        'MIME-Version: 1.0',
                        'From: ' . $fromHeader,
                        'Reply-To: ' . $fromHeader,
                        'X-Mailer: Al-Madina-ERP-Mailer',
                    ];

                    if (is_string($html) && $html !== '') {
                        if (is_string($text) && $text !== '') {
                            $boundary = 'erp_alt_' . bin2hex(random_bytes(8));
                            $headers[] = 'Content-Type: multipart/alternative; boundary="' . $boundary . '"';
                            $body = "--{$boundary}\r\n"
                                . "Content-Type: text/plain; charset=UTF-8\r\n"
                                . "Content-Transfer-Encoding: base64\r\n\r\n"
                                . chunk_split(base64_encode($text)) . "\r\n"
                                . "--{$boundary}\r\n"
                                . "Content-Type: text/html; charset=UTF-8\r\n"
                                . "Content-Transfer-Encoding: base64\r\n\r\n"
                                . chunk_split(base64_encode($html)) . "\r\n"
                                . "--{$boundary}--\r\n";
                        } else {
                            $headers[] = 'Content-Type: text/html; charset=UTF-8';
                            $body = $html;
                        }
                    } else {
                        $headers[] = 'Content-Type: text/plain; charset=UTF-8';
                        $body = (string) $text;
                    }

                    $safeEnvelope = filter_var($fromEmail, FILTER_VALIDATE_EMAIL)
                        ? '-f' . escapeshellarg($fromEmail)
                        : '';

                    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
                    $headerStr = implode("\r\n", $headers);

                    $ok = $safeEnvelope !== ''
                        ? @mail($to, $encodedSubject, $body, $headerStr, $safeEnvelope)
                        : @mail($to, $encodedSubject, $body, $headerStr);

                    if (!$ok) {
                        $lastErr = error_get_last()['message'] ?? 'Local MTA / PHP mail() refused the message.';
                        throw new \RuntimeException('PHP mail() delivery failed: ' . $lastErr);
                    }
                }

                public function __toString(): string
                {
                    return 'phpmail://native';
                }
            };
        });
    }

    /**
     * Apply runtime mail configuration from DB + smart production defaults.
     *
     * @param  array<string, mixed>|null  $override
     */
    public static function applyRuntimeConfig(?array $override = null): void
    {
        self::registerPhpmailDriver();

        Config::set('mail.mailers.phpmail', ['transport' => 'phpmail']);

        $stored = $override !== null ? array_merge(self::getStoredSettings(), $override) : self::getStoredSettings();
        $envDefault = (string) Config::get('mail.default', 'log');
        $envHost = (string) Config::get('mail.mailers.smtp.host', '127.0.0.1');
        $envUser = (string) Config::get('mail.mailers.smtp.username', '');

        $driver = (string) ($stored['driver'] ?? 'auto');

        // Preserve testing mock drivers during automated unit/feature tests unless explicitly testing a config override.
        if ($override === null && app()->runningUnitTests() && in_array($envDefault, ['array', 'log'], true)) {
            $driver = $envDefault;
        }

        $effectiveMailer = $envDefault;

        if ($driver === 'smtp' && !empty($stored['host'])) {
            $effectiveMailer = 'smtp';
            $port = (int) ($stored['port'] ?: 587);
            $enc = (string) ($stored['encryption'] ?? 'tls');
            $scheme = ($enc === 'ssl' || $port === 465) ? 'smtps' : 'smtp';

            $smtpCfg = [
                'transport' => 'smtp',
                'scheme' => $scheme,
                'url' => null,
                'host' => $stored['host'],
                'port' => $port,
                'username' => $stored['username'] !== '' ? $stored['username'] : null,
                'password' => $stored['password'] !== '' ? $stored['password'] : null,
                'timeout' => 15,
                'local_domain' => parse_url((string) Config::get('app.url', 'http://localhost'), PHP_URL_HOST) ?: 'localhost',
            ];
            if (!empty($stored['allow_self_signed']) || $enc === 'none') {
                $smtpCfg['verify_peer'] = 0;
            }
            Config::set('mail.mailers.smtp', $smtpCfg);
        } elseif ($driver === 'phpmail') {
            $effectiveMailer = 'phpmail';
        } elseif ($driver === 'sendmail') {
            $effectiveMailer = 'sendmail';
        } elseif ($driver === 'log') {
            $effectiveMailer = 'log';
        } elseif ($driver === 'array') {
            $effectiveMailer = 'array';
        } else {
            // AUTO mode:
            // 1. Respect configured non-local SMTP if provided via DB or .env.
            if (!empty($stored['host']) && !empty($stored['username'])) {
                $effectiveMailer = 'smtp';
                $port = (int) ($stored['port'] ?: 587);
                $enc = (string) ($stored['encryption'] ?? 'tls');
                Config::set('mail.mailers.smtp', array_merge(Config::get('mail.mailers.smtp', []), [
                    'transport' => 'smtp',
                    'scheme' => ($enc === 'ssl' || $port === 465) ? 'smtps' : 'smtp',
                    'host' => $stored['host'],
                    'port' => $port,
                    'username' => $stored['username'],
                    'password' => $stored['password'] !== '' ? $stored['password'] : null,
                    'timeout' => 15,
                    'verify_peer' => !empty($stored['allow_self_signed']) ? 0 : 1,
                ]));
            } elseif ($envDefault === 'smtp' && $envHost !== '' && (!in_array($envHost, ['127.0.0.1', 'localhost'], true) || $envUser !== '')) {
                $effectiveMailer = 'smtp';
            } elseif (in_array($envDefault, ['ses', 'postmark', 'resend', 'sendmail', 'array'], true)) {
                $effectiveMailer = $envDefault;
            } elseif (PHP_OS_FAMILY !== 'Windows' && function_exists('mail') && !app()->runningUnitTests()) {
                // Production Linux/cPanel fallback when .env still defaults to MAIL_MAILER=log
                $effectiveMailer = 'phpmail';
            } else {
                $effectiveMailer = 'log';
            }
        }

        Config::set('mail.default', $effectiveMailer);

        // Ensure a real, SPF-friendly From Address & Name rather than "hello@example.com" / "Laravel"
        $fromAddress = trim((string) ($stored['from_address'] ?? ''));
        if ($fromAddress === '') {
            $envFrom = trim((string) Config::get('mail.from.address', ''));
            if ($envFrom !== '' && strcasecmp($envFrom, 'hello@example.com') !== 0) {
                $fromAddress = $envFrom;
            } elseif (!empty($stored['username']) && filter_var($stored['username'], FILTER_VALIDATE_EMAIL)) {
                $fromAddress = (string) $stored['username'];
            } else {
                $host = self::resolveHttpHost();
                $fromAddress = ($host !== '' && !in_array($host, ['localhost', '127.0.0.1'], true))
                    ? 'noreply@' . preg_replace('/^www\./i', '', $host)
                    : 'noreply@almadina-erp.local';
            }
        }

        $fromName = trim((string) ($stored['from_name'] ?? ''));
        if ($fromName === '' || $fromName === 'Laravel') {
            $envName = trim((string) Config::get('mail.from.name', ''));
            $fromName = ($envName !== '' && $envName !== 'Laravel') ? $envName : 'Al-Madina Enterprises | ERP';
        }

        Config::set('mail.from.address', $fromAddress);
        Config::set('mail.from.name', $fromName);

        try {
            if (app()->bound('mail.manager')) {
                Mail::purge('smtp');
                Mail::purge('phpmail');
                Mail::purge('sendmail');
                Mail::purge($effectiveMailer);
            }
        } catch (\Throwable $e) {
            Log::debug('Mail purge skipped: ' . $e->getMessage());
        }
    }

    public static function effectiveMailer(): string
    {
        return (string) Config::get('mail.default', 'log');
    }

    /**
     * Build an absolute password reset URL using the live HTTP origin when available
     * so APP_URL=http://localhost in .env never breaks production reset links.
     */
    public static function resolveResetUrl(string $token, string $email): string
    {
        $relative = route('password.reset', [
            'token' => $token,
            'email' => $email,
        ], false);

        if (!app()->runningInConsole() && request()) {
            $origin = rtrim((string) request()->getSchemeAndHttpHost(), '/');
            if ($origin !== '') {
                return $origin . $relative;
            }
        }

        return url($relative);
    }

    private static function resolveHttpHost(): string
    {
        if (!app()->runningInConsole() && request()) {
            return trim((string) request()->getHost());
        }

        return (string) (parse_url((string) Config::get('app.url', ''), PHP_URL_HOST) ?? '');
    }
}
