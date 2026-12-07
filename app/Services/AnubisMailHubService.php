<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AnubisMailHubService
{
    private string $endpoint;
    private string $apiKey;
    private string $appId;

    public function __construct()
    {
        $config = config('mail.mailers.anubis_mail_hub', []);
        $this->endpoint = rtrim((string) ($config['endpoint'] ?? env('MAIL_HUB_URL', 'https://mail-api.anubis.id.vn')), '/');
        $this->apiKey = trim((string) ($config['api_key'] ?? env('MAIL_HUB_API_KEY', '')));
        $this->appId = trim((string) ($config['app'] ?? env('MAIL_HUB_APP', 'healthbooker')));
    }

    public function sendOtpReset(string $to, string $otp, string $lang = 'vi', int $expiresMinutes = 10): array
    {
        return $this->send('otp_reset', $to, $lang, [
            'otp' => $otp,
            'expiresMinutes' => $expiresMinutes,
        ]);
    }

    public function sendNotification(
        string $to,
        string $title,
        string $message,
        ?string $ctaUrl = null,
        ?string $ctaLabel = null,
        string $lang = 'vi'
    ): array {
        $data = array_filter([
            'title' => $title,
            'message' => $message,
            'ctaUrl' => $ctaUrl,
            'ctaLabel' => $ctaLabel,
        ], static fn ($value) => $value !== null && $value !== '');

        return $this->send('notification', $to, $lang, $data);
    }

    private function send(string $template, string $to, string $lang, array $data): array
    {
        if ($this->apiKey === '') {
            throw new \RuntimeException('MAIL_HUB_API_KEY is not configured.');
        }

        $response = Http::timeout(10)
            ->withHeaders(['X-API-Key' => $this->apiKey])
            ->post($this->endpoint . '/v1/send', [
                'app' => $this->appId,
                'template' => $template,
                'to' => strtolower(trim($to)),
                'lang' => $lang === 'en' ? 'en' : 'vi',
                'data' => $data,
            ]);

        if (!$response->successful() || !$response->json('ok')) {
            $error = $response->json('error') ?? $response->body();
            throw new \RuntimeException(
                sprintf('Anubis Mail Hub error (%d): %s', $response->status(), (string) $error)
            );
        }

        return (array) $response->json();
    }
}
