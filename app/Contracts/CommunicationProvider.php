<?php

namespace App\Contracts;

interface CommunicationProvider
{
    public function setConfig(array $config): self;
    public function send(string $to, string $message, array $extra = []): bool;
}
