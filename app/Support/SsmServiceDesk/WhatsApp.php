<?php

namespace App\Support\SsmServiceDesk;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * SSM Service Desk WhatsApp messages, sent the way MESH's Online Notification Service (MNS) sends them: to the ONS
 * gateway's sendTemplate with the approved "ons_utility" template (department, title, two paragraphs).
 * Settings: config('ssm_service_desk.whatsapp'). Same approach as App\Support\TPAWSE\TPAWSEWhatsApp.
 */
final class WhatsApp
{
    public const SENT = 'sent';
    public const LOGGED = 'logged';   // not the live server: written to the log instead of sent
    public const FAILED = 'failed';
    public const NOT_SET_UP = 'not_set_up';

    /** WhatsApp template parameters can't hold more than this (and no line breaks) */
    public const MAX_PARAGRAPH = 400;

    /** The ONS gateway details are set on the server */
    public static function configured(): bool
    {
        $c = config('ssm_service_desk.whatsapp');

        return filled($c['gateway'] ?? null) && filled($c['instance'] ?? null) && filled($c['token'] ?? null) && filled($c['namespace'] ?? null);
    }

    public static function live(): bool
    {
        return (bool) config('ssm_service_desk.whatsapp.live');
    }

    /** A Brunei mobile number as ONS wants it: 673 and the 7 digits, no plus sign. Null if it isn't one. */
    public static function phone(?string $raw): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $raw);
        if (strlen($digits) === 7) {
            return '673' . $digits;
        }

        return strlen($digits) === 10 && str_starts_with($digits, '673') ? $digits : null;
    }

    /** Send one message. Returns SENT, LOGGED (off the live server), FAILED or NOT_SET_UP. */
    public static function send(string $phone, string $title, string $paragraph1, string $paragraph2): string
    {
        $c = config('ssm_service_desk.whatsapp');
        $parts = array_map([self::class, 'clean'], [$c['department'], $title, $paragraph1, $paragraph2]);

        if (!self::live()) {
            Log::info('SSM Service Desk WhatsApp (not sent: not the live server)', ['phone' => $phone, 'parts' => $parts]);

            return self::LOGGED;
        }
        if (!self::configured()) {
            return self::NOT_SET_UP;
        }

        try {
            $response = Http::timeout(15)->asJson()->post(rtrim($c['gateway'], '/') . '/' . $c['instance'] . '/sendTemplate?token=' . urlencode($c['token']), [
                'phone' => $phone,
                'template' => $c['template'],
                'namespace' => $c['namespace'],
                'language' => ['code' => $c['language'], 'policy' => 'deterministic'],
                'params' => [['type' => 'body', 'parameters' => array_map(function ($text) { return ['type' => 'text', 'text' => $text]; }, $parts)]],
            ]);
            // Never the token: only the number and how ONS answered
            Log::info('SSM Service Desk WhatsApp sent', ['phone' => $phone, 'status' => $response->status()]);

            return $response->successful() ? self::SENT : self::FAILED;
        } catch (\Throwable $e) {
            Log::error('SSM Service Desk WhatsApp failed', ['phone' => $phone, 'error' => $e->getMessage()]);

            return self::FAILED;
        }
    }

    /** WhatsApp refuses template parameters with line breaks, tabs or long runs of spaces; and caps their length */
    private static function clean(string $text): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text));

        return mb_strlen($text) > self::MAX_PARAGRAPH ? mb_substr($text, 0, self::MAX_PARAGRAPH - 1) . '…' : $text;
    }
}
