<?php

namespace App\Services\Providers\Sms;

use App\Contracts\CommunicationProvider;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsMeNowProvider implements CommunicationProvider
{
    protected array $config;

    public function setConfig(array $config): self
    {
        $this->config = $config;
        return $this;
    }

    /**
     * Send SMS with Template Support
     */
    public function send(string $to, string $message, array $extra = []): bool
    {
        try {
            // 1. Handle Template Placeholders if variables exist
            if (!empty($extra['variables'])) {
                $message = $this->parseTemplate($message, $extra['variables']);
            }

            $url = "http://sms.smsmenow.in/sendsms.jsp";

            // 2. Prepare API parameters
            $queryParams = [
                'user'       => $this->config['user'],
                'password'   => $this->config['api_key'],
                'senderid'   => $this->config['sender_id'],
                'responsein' => 'json',
                'mobiles'    => $to,
                'sms'        => $message,
            ];

            // 3. Fire Request
            $response = Http::get($url, $queryParams);

            if ($response->failed()) {
                Log::error("SmsMeNow Connection Failed", ['body' => $response->body()]);
                return false;
            }

            $res = $response->json();
            Log::info($res);

            // 4. Validate Vendor Response Structure
            if (isset($res['smslist']['sms']['status']) && $res['smslist']['sms']['status'] === 'success') {
                return true;
            }

            Log::warning("SmsMeNow API Error", ['response' => $res]);
            return false;

        } catch (\Exception $e) {
            Log::error("SmsMeNow Exception: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Replaces {#key#} with value
     */
    protected function parseTemplate(string $template, array $variables): string
    {
        foreach ($variables as $key => $value) {
            $template = str_replace('{#' . $key . '#}', $value, $template);
        }
        return $template;
    }
}
