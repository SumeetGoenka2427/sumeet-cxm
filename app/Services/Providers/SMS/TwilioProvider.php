<?php

namespace App\Services\Providers\Sms;

use App\Contracts\CommunicationProvider;
use Twilio\Rest\Client;

class TwilioProvider implements CommunicationProvider
{
    protected $config;

    public function setConfig(array $config): self
    {
        $this->config = $config;
        return $this;
    }

    public function send(string $to, string $message, array $extra = []): bool
    {
        $client = new Client($this->config['sid'], $this->config['token']);
        $client->messages->create($to, [
            'from' => $this->config['from'],
            'body' => $message
        ]);
        return true;
    }
}
