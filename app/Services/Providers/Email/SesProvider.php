<?php

namespace App\Services\Providers\Email;

use App\Contracts\CommunicationProvider;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SesProvider implements CommunicationProvider
{
    protected array $config;

    public function setConfig(array $config): self
    {
        $this->config = $config;

        config([
            'mail.default' => 'ses',

            'services.ses' => [
                'key' => $config['access_key'] ?? null,
                'secret' => $config['secret_key'] ?? null,
                'region' => $config['region'] ?? 'ap-south-1',
            ],

            'mail.from.address' => $config['from_email'] ?? 'no-reply@example.com',
            'mail.from.name' => $config['from_name'] ?? 'System',
        ]);

        return $this;
    }

    public function send(string $to, string $message, array $extra = []): bool
    {
        try {

            if (!empty($extra['variables'])) {
                $message = $this->parseTemplate($message, $extra['variables']);
            }

            $subject = $extra['subject'] ?? 'Notification';

            Mail::html($message, function ($mail) use ($to, $subject) {
                $mail->to($to)
                    ->subject($subject);
            });

            return true;
        } catch (\Throwable $e) {
            Log::error("SES Send Failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Replace {{key}} variables
     */
    protected function parseTemplate(string $template, array $variables): string
    {
        foreach ($variables as $key => $value) {
            $template = str_replace('{{' . $key . '}}', $value, $template);
        }
        return $template;
    }
}
