<?php

namespace App\Services\Providers\Sms;

use App\Contracts\CommunicationProvider;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TwilioProvider implements CommunicationProvider
{
    protected array $config;

    public function setConfig(array $config): self
    {
        $this->config = $config;
        return $this;
    }

    public function send(string $to, string $message, array $extra = []): bool
    {
        try {
            // 1. Parse Template (e.g., replacing {#link#})
            if (!empty($extra['variables'])) {
                $message = $this->parseTemplate($message, $extra['variables']);
            }

            $sid = $this->config['sid'];
            $token = $this->config['token'];
            $from = $this->config['from_number'];

            // 2. Twilio API Call
            $response = Http::withBasicAuth($sid, $token)
                ->asForm()
                ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                    'To'   => $to,
                    'From' => $from,
                    'Body' => $message,
                ]);

            if ($response->successful()) {
                return true;
            }

            Log::error("Twilio API Error", [
                'status' => $response->status(),
                'body'   => $response->json()
            ]);

            return false;

        } catch (\Exception $e) {
            Log::error("Twilio Provider Exception: " . $e->getMessage());
            return false;
        }
    }

    protected function parseTemplate(string $template, array $variables): string
    {
        foreach ($variables as $key => $value) {
            $template = str_replace('{#' . $key . '#}', $value, $template);
        }
        return $template;
    }
}
