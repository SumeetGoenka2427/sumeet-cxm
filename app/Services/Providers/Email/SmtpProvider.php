<?php

namespace App\Services\Providers\Email;

use App\Contracts\CommunicationProvider;
use Illuminate\Support\Facades\Mail;

class SmtpProvider implements CommunicationProvider
{
    protected array $config;

    public function setConfig(array $config): self
    {
        $this->config = $config;
        return $this;
    }

    public function send(string $to, string $message, array $extra = []): bool
    {
        // Define the dynamic configuration for this specific send
        $smtpConfig = [
            'transport' => 'smtp',
            'host' => $this->config['host'],
            'port' => $this->config['port'],
            'encryption' => $this->config['encryption'] ?? 'tls',
            'username' => $this->config['username'],
            'password' => $this->config['password'],
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN'),
        ];

        // Use the Mail::build method to create an on-the-fly mailer
        Mail::build($smtpConfig)->raw($message, function ($mail) use ($to, $extra) {
            $mail->to($to)
                ->from($this->config['from_address'], $this->config['from_name'])
                ->subject($extra['subject'] ?? 'New Survey');
        });

        return true;
    }
}
