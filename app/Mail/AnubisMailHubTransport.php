<?php

namespace App\Mail;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\MessageConverter;

class AnubisMailHubTransport extends AbstractTransport
{
    public function __construct(
        private string $endpoint,
        private string $apiKey,
        private string $appId = 'healthbooker'
    ) {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        if (trim($this->apiKey) === '') {
            throw new TransportException('MAIL_HUB_API_KEY is not configured.');
        }

        $email = MessageConverter::toEmail($message->getOriginalMessage());
        $subject = (string) ($email->getSubject() ?? '');
        $html = $email->getHtmlBody();
        $text = $email->getTextBody();

        $url = rtrim($this->endpoint, '/') . '/v1/send';

        foreach ($email->getTo() as $address) {
            $payload = [
                'app' => $this->appId,
                'template' => 'raw',
                'to' => $address->getAddress(),
                'data' => array_filter([
                    'subject' => $subject,
                    'html' => is_string($html) ? $html : null,
                    'text' => is_string($text) ? $text : null,
                ], static fn ($value) => $value !== null && $value !== ''),
            ];

            $response = Http::timeout(10)
                ->withHeaders(['X-API-Key' => $this->apiKey])
                ->post($url, $payload);

            if (! $response->successful() || ! $response->json('ok')) {
                $error = $response->json('error') ?? $response->body();
                throw new TransportException(
                    sprintf('Anubis Mail Hub error (%d): %s', $response->status(), (string) $error)
                );
            }
        }
    }

    public function __toString(): string
    {
        return 'anubis_mail_hub';
    }
}
