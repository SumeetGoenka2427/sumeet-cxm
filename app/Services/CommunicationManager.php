<?php

namespace App\Services;

use App\Models\TenantVendorConfig;
use App\Contracts\CommunicationProvider;
use Exception;

class CommunicationManager
{
    public function getProvider(int $tenantId, string $channel): CommunicationProvider
    {
        // 1. Fetch encrypted config from DB
        $configEntry = TenantVendorConfig::where('tenant_id', $tenantId)
            ->where('channel', $channel)
            ->where('is_active', 1)
            ->firstOrFail();

        // 2. Resolve the class name (In production, map these in a config file)
        $className = $this->resolveProviderClass($configEntry->vendor);

        if (!class_exists($className)) {
            throw new Exception("Provider class {$className} not found.");
        }

        // 3. Return the configured provider
        return app($className)->setConfig($configEntry->config_json);
    }

    protected function resolveProviderClass($vendor)
    {
        $map = [
            'sendgrid' => \App\Services\Providers\Email\SendGridProvider::class,
            'twilio'    => \App\Services\Providers\Sms\TwilioProvider::class,
            'smtp'   => \App\Services\Providers\Email\SmtpProvider::class,
            'smsmenow'   => \App\Services\Providers\Sms\SmsMeNowProvider::class,
            // Add more mappings here...
        ];

        return $map[strtolower($vendor)];
    }
    protected function resolveProviderClassSms($vendor)
    {
        $map = [
            'twilio'    => \App\Services\Providers\Sms\TwilioProvider::class,
            'smtp'   => \App\Services\Providers\Email\SmtpProvider::class,
            'smsmenow'   => \App\Services\Providers\Sms\SmsMeNowProvider::class,
            // Add more mappings here...
        ];

        return $map[strtolower($vendor)];
    }
}
