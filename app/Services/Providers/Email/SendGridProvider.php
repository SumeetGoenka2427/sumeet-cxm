<?php

namespace App\Services\Providers\Email;

use App\Contracts\CommunicationProvider;
use Illuminate\Support\Facades\Http;

class SendGridProvider implements CommunicationProvider
{
    protected $apiKey;

    public function setConfig(array $config): self
    {
        $this->apiKey = $config['api_key'];
        return $this;
    }

    public function send(string $to, string $message, array $extra = []): bool
    {
        $response = Http::withToken($this->apiKey)
            ->post('https://api.sendgrid.com/v3/mail/send', [
                // SendGrid specific JSON structure
            ]);

        return $response->successful();
    }
}
