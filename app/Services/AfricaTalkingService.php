<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Africa's Talking SMS gateway with a safe "log" driver for local/sandbox work.
 * Also provides GSM/Unicode segmentation and pre-send cost estimation.
 */
class AfricaTalkingService
{
    public function driver(): string
    {
        return config('sms.driver', 'log');
    }

    public function configured(): bool
    {
        return $this->driver() === 'africastalking' && filled(config('sms.api_key'));
    }

    /**
     * Number of SMS segments for a message.
     */
    public function segments(string $message): int
    {
        $length = mb_strlen($message);
        if ($length === 0) {
            return 0;
        }

        $unicode = ! $this->isGsm($message);

        if ($unicode) {
            return $length <= 70 ? 1 : (int) ceil($length / 67);
        }

        return $length <= 160 ? 1 : (int) ceil($length / 153);
    }

    /**
     * Estimate total cost for a message going to $recipientCount numbers.
     *
     * @return array{recipients:int, segments_per_message:int, total_segments:int, cost:float, currency:string, unicode:bool}
     */
    public function estimate(int $recipientCount, string $message): array
    {
        $segments = $this->segments($message);
        $rate = (float) config('sms.cost_per_segment', 0.80);

        return [
            'recipients' => $recipientCount,
            'segments_per_message' => $segments,
            'total_segments' => max(0, $recipientCount * $segments),
            'cost' => round($recipientCount * $segments * $rate, 2),
            'currency' => config('sms.currency', 'KES'),
            'unicode' => ! $this->isGsm($message),
        ];
    }

    /**
     * Send to a single recipient. Returns a normalised result.
     *
     * @return array{ok:bool, status:string, message_id:?string, cost:?float, raw:mixed, error:?string}
     */
    public function sendOne(string $to, string $message): array
    {
        $to = $this->normalizePhone($to);

        if (! $to) {
            return ['ok' => false, 'status' => 'failed', 'message_id' => null, 'cost' => null, 'raw' => null, 'error' => 'Invalid phone number'];
        }

        // Default local driver: never touches the network.
        if (! $this->configured()) {
            return [
                'ok' => true,
                'status' => 'SimulatedSuccess',
                'message_id' => 'SIM-' . strtoupper(Str::random(12)),
                'cost' => $this->estimate(1, $message)['cost'],
                'raw' => ['driver' => 'log', 'to' => $to, 'message' => $message],
                'error' => null,
            ];
        }

        try {
            $url = config('sms.username') === 'sandbox'
                ? config('sms.sandbox_messaging_url')
                : config('sms.messaging_url');

            $response = Http::withHeaders([
                'apiKey' => config('sms.api_key'),
                'Accept' => 'application/json',
            ])->asForm()->timeout(20)->post($url, [
                'username' => config('sms.username'),
                'to' => $to,
                'message' => $message,
                'from' => config('sms.sender_id') ?: null,
            ]);

            $data = $response->json();
            $recipient = $data['SMSMessageData']['Recipients'][0] ?? null;

            if ($response->successful() && $recipient && ($recipient['status'] ?? '') === 'Success') {
                return [
                    'ok' => true,
                    'status' => $recipient['status'],
                    'message_id' => $recipient['messageId'] ?? null,
                    'cost' => isset($recipient['cost']) ? (float) preg_replace('/[^0-9.]/', '', $recipient['cost']) : null,
                    'raw' => $data,
                    'error' => null,
                ];
            }

            return [
                'ok' => false,
                'status' => $recipient['status'] ?? 'Failed',
                'message_id' => $recipient['messageId'] ?? null,
                'cost' => null,
                'raw' => $data,
                'error' => $data['SMSMessageData']['Message'] ?? $response->body(),
            ];
        } catch (\Throwable $e) {
            return ['ok' => false, 'status' => 'Error', 'message_id' => null, 'cost' => null, 'raw' => null, 'error' => $e->getMessage()];
        }
    }

    public function normalizePhone(?string $phone): ?string
    {
        $p = preg_replace('/\D/', '', (string) $phone);
        if (! $p) {
            return null;
        }
        if (str_starts_with($p, '0')) {
            $p = '254' . substr($p, 1);
        } elseif (str_starts_with($p, '7') || str_starts_with($p, '1')) {
            $p = '254' . $p;
        }

        return $p;
    }

    private function isGsm(string $message): bool
    {
        // GSM 03.38 basic Latin + common punctuation used in Kenyan SMS.
        return (bool) preg_match('/^[\x{0020}-\x{007E}\x{00A0}\x{00A1}\x{00A3}-\x{00A5}\x{00BF}\x{00C4}\x{00C5}\x{00C6}\x{00C9}\x{00D1}\x{00D6}\x{00DC}\x{00DF}\x{00E0}-\x{00FF}\x{20AC}]*$/u', $message);
    }
}
