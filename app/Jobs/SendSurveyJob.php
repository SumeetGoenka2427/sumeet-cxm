<?php

// app/Jobs/SendSurveyJob.php
namespace App\Jobs;

use App\Services\CommunicationManager;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendSurveyJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected int $tenantId,
        protected string $channel,
        protected string $to,
        protected string $message
    ) {}

    public function handle(CommunicationManager $manager)
    {
        $provider = $manager->getProvider($this->tenantId, $this->channel);
        $provider->send($this->to, $this->message);
    }
}
