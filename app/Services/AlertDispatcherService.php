<?php

namespace App\Services;

use App\Models\AlertChannel;
use App\Models\ManagedSystem;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class AlertDispatcherService
{
    /**
     * Dispatch an alert to all enabled channels that accept the given severity.
     */
    public function dispatch(
        string $severity,
        string $title,
        string $message,
        ?ManagedSystem $system = null,
        array $context = []
    ): int {
        $channels = AlertChannel::where('is_enabled', true)->get();
        $sent = 0;

        foreach ($channels as $channel) {
            if (!$channel->acceptsSeverity($severity)) {
                continue;
            }

            if ($this->sendToChannel($channel, $severity, $title, $message, $system, $context)) {
                $sent++;
            }
        }

        return $sent;
    }

    public function sendTest(AlertChannel $channel): array
    {
        $ok = $this->sendToChannel(
            $channel,
            'info',
            'Likha Hub Test Alert',
            'This is a test notification from AnMari Technologies Monitoring Hub (likhatechnologies.online).',
            null,
            ['test' => true, 'timestamp' => now()->toIso8601String()]
        );

        return [
            'ok' => $ok,
            'error' => $channel->fresh()?->last_error,
        ];
    }

    public function sendToChannel(
        AlertChannel $channel,
        string $severity,
        string $title,
        string $message,
        ?ManagedSystem $system = null,
        array $context = []
    ): bool {
        $config = $channel->config ?? [];
        $systemName = $system?->name ?? 'Likha Hub';
        $badge = match ($severity) {
            'critical' => '[CRITICAL]',
            'warning' => '[WARNING]',
            default => '[INFO]',
        };

        try {
            match ($channel->type) {
                'email' => $this->sendEmail($config, "{$badge} {$title}", $message, $systemName, $context),
                'telegram' => $this->sendTelegram($config, $badge, $title, $message, $systemName),
                'discord' => $this->sendDiscord($config, $severity, $title, $message, $systemName, $context),
                'webhook' => $this->sendWebhook($config, $severity, $title, $message, $system, $context),
                default => throw new \InvalidArgumentException("Unsupported channel type: {$channel->type}"),
            };

            $channel->update([
                'last_sent_at' => now(),
                'last_error' => null,
            ]);

            return true;
        } catch (\Throwable $e) {
            $channel->update([
                'last_error' => mb_substr($e->getMessage(), 0, 480),
            ]);

            return false;
        }
    }

    protected function sendEmail(array $config, string $subject, string $message, string $systemName, array $context): void
    {
        $to = trim((string) ($config['email'] ?? ''));
        if ($to === '') {
            throw new \RuntimeException('Email address is not configured.');
        }

        $body = "System: {$systemName}\n"
            . "Time: " . now()->toDateTimeString() . "\n\n"
            . "{$message}\n";

        if (!empty($context)) {
            $body .= "\nContext:\n" . json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }

        Mail::raw($body, function ($mail) use ($to, $subject) {
            $mail->to($to)->subject($subject);
        });
    }

    protected function sendTelegram(array $config, string $badge, string $title, string $message, string $systemName): void
    {
        $botToken = trim((string) ($config['bot_token'] ?? ''));
        $chatId = trim((string) ($config['chat_id'] ?? ''));
        if ($botToken === '' || $chatId === '') {
            throw new \RuntimeException('Telegram bot_token and chat_id are required.');
        }

        $text = "{$badge} *{$title}*\n"
            . "System: {$systemName}\n"
            . "Time: " . now()->format('Y-m-d H:i:s') . "\n\n"
            . $message;

        $response = Http::timeout(8)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'Markdown',
        ]);

        if (!$response->successful()) {
            throw new \RuntimeException('Telegram API error: ' . $response->status() . ' ' . $response->body());
        }
    }

    protected function sendDiscord(array $config, string $severity, string $title, string $message, string $systemName, array $context): void
    {
        $url = trim((string) ($config['webhook_url'] ?? ''));
        if ($url === '') {
            throw new \RuntimeException('Discord webhook_url is required.');
        }

        $color = match ($severity) {
            'critical' => 0xDC2626,
            'warning' => 0xD97706,
            default => 0x2563EB,
        };

        $response = Http::timeout(8)->post($url, [
            'embeds' => [[
                'title' => $title,
                'description' => $message,
                'color' => $color,
                'fields' => [
                    ['name' => 'System', 'value' => $systemName, 'inline' => true],
                    ['name' => 'Severity', 'value' => strtoupper($severity), 'inline' => true],
                ],
                'timestamp' => now()->toIso8601String(),
                'footer' => ['text' => 'AnMari Technologies Monitoring Hub'],
            ]],
        ]);

        if (!$response->successful()) {
            throw new \RuntimeException('Discord webhook error: HTTP ' . $response->status());
        }
    }

    protected function sendWebhook(array $config, string $severity, string $title, string $message, ?ManagedSystem $system, array $context): void
    {
        $url = trim((string) ($config['webhook_url'] ?? ''));
        if ($url === '') {
            throw new \RuntimeException('Webhook URL is required.');
        }

        $payload = [
            'severity' => $severity,
            'title' => $title,
            'message' => $message,
            'system' => $system ? ['id' => $system->id, 'name' => $system->name, 'slug' => $system->slug] : null,
            'context' => $context,
            'sent_at' => now()->toIso8601String(),
        ];

        $headers = ['Content-Type' => 'application/json'];
        $secret = trim((string) ($config['secret'] ?? ''));
        if ($secret !== '') {
            $headers['X-Likha-Signature'] = hash_hmac('sha256', json_encode($payload), $secret);
        }

        $response = Http::timeout(8)->withHeaders($headers)->post($url, $payload);
        if (!$response->successful()) {
            throw new \RuntimeException('Webhook returned HTTP ' . $response->status());
        }
    }
}
