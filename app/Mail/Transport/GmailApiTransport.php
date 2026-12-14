<?php

namespace App\Mail\Transport;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mailer\Exception\TransportException;

class GmailApiTransport extends AbstractTransport
{
    public function __construct(
        private readonly array $config
    ) {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $accessToken = $this->getAccessToken();

        $raw = rtrim(
            strtr(
                base64_encode($message->toString()),
                '+/',
                '-_'
            ),
            '='
        );

        try {
            $response = Http::withToken($accessToken)
                ->acceptJson()
                ->timeout(20)
                ->post(
                    'https://gmail.googleapis.com/gmail/v1/users/me/messages/send',
                    ['raw' => $raw]
                );
        } catch (\Throwable $exception) {
            throw new TransportException(
                'Gmail API connection failed.'
            );
        }

        if (
            !$response->successful() ||
            !$response->json('id')
        ) {
            throw new TransportException(
                'Gmail API delivery failed. HTTP status: '
                . $response->status()
            );
        }
    }

    private function getAccessToken(): string
    {
        foreach (
            ['client_id', 'client_secret', 'refresh_token']
            as $key
        ) {
            if (empty($this->config[$key])) {
                throw new TransportException(
                    'Gmail API credentials are incomplete.'
                );
            }
        }

        try {
            $response = Http::asForm()
                ->acceptJson()
                ->timeout(20)
                ->post(
                    'https://oauth2.googleapis.com/token',
                    [
                        'client_id' =>
                            $this->config['client_id'],

                        'client_secret' =>
                            $this->config['client_secret'],

                        'refresh_token' =>
                            $this->config['refresh_token'],

                        'grant_type' => 'refresh_token',
                    ]
                );
        } catch (\Throwable $exception) {
            throw new TransportException(
                'Google OAuth connection failed.'
            );
        }

        $accessToken = $response->json('access_token');

        if (
            !$response->successful() ||
            !is_string($accessToken) ||
            $accessToken === ''
        ) {
            throw new TransportException(
                'Google OAuth token refresh failed. HTTP status: '
                . $response->status()
            );
        }

        return $accessToken;
    }

    public function __toString(): string
    {
        return 'gmail-api';
    }
}