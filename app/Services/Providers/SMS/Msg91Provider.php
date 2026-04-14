<?php

namespace App\Services\Providers\Sms;

use App\Contracts\CommunicationProvider;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Msg91Provider implements CommunicationProvider
{
    protected array $config;

    public function setConfig(array $config): self
    {
        $this->config = $config;
        return $this;
    }

    /**
     * @param string $to
     * @param string $message (In MSG91 Flow, this can be the Template ID if not in config)
     * @param array $extra ['variables' => ['VAR1' => 'val'], 'template_id' => 'xxx']
     */
    public function send(string $to, string $message, array $extra = []): bool
    {
        try {
            // MSG91 Flow API URL
            $url = "https://control.msg91.com/api/v5/flow";

            // Resolve Template ID: Priority to $extra, then $message, then $config
            $templateId = $extra['template_id'] ?? $message;

            $payload = [
                'template_id'      => $templateId,
                'short_url'        => $this->config['short_url'] ?? "0",
                'realTimeResponse' => "1",
                'recipients' => [
                    array_merge(
                        ['mobiles' => $to],
                        $extra['variables'] ?? []
                    )
                ]
            ];

            $response = Http::withHeaders([
                'authkey'      => $this->config['authkey'],
                'accept'       => 'application/json',
                'content-type' => 'application/json',
            ])->post($url, $payload);

            if ($response->successful()) {
                $resData = $response->json();
                if (($resData['type'] ?? '') === 'success') {
                    return true;
                }
            }

            Log::error("MSG91 API Error", [
                'status' => $response->status(),
                'body'   => $response->json()
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error("MSG91 Provider Exception: " . $e->getMessage());
            return false;
        }
    }
}
