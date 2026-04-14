<?php

namespace App\Services;

use App\Models\TenantVendorConfig;
use App\Contracts\CommunicationProvider;
use Exception;

class CommunicationManager
{
    /**
     * Resolves and configures the provider for a specific tenant and channel.
     */
    public function getProvider(int $tenantId, string $channel): CommunicationProvider
    {
        // 1. Fetch active config from DB
        $configEntry = TenantVendorConfig::where('tenant_id', $tenantId)
            ->where('channel', $channel)
            ->where('is_active', 1)
            ->firstOrFail();

        // 2. Resolve the class name
        $className = $this->resolveProviderClass($configEntry->vendor);

        if (!$className || !class_exists($className)) {
            throw new Exception("Provider class for vendor '{$configEntry->vendor}' not found or not mapped.");
        }

        // 3. Return the configured provider via Laravel Container
        return app($className)->setConfig($configEntry->config_json);
    }

    /**
     * Single source of truth for all vendor mappings.
     */
    protected function resolveProviderClass(string $vendor): ?string
    {
        $map = [
            // Email Providers
            'smtp'      => \App\Services\Providers\Email\SmtpProvider::class,
            'sendgrid'  => \App\Services\Providers\Email\SendGridProvider::class,
            // 'sendgrid'  => \App\Services\Providers\Email\SendGridProvider::class,

            // SMS Providers
            'twilio'    => \App\Services\Providers\Sms\TwilioProvider::class,
            'smsmenow'  => \App\Services\Providers\Sms\SmsMeNowProvider::class,
            'msg91'     => \App\Services\Providers\Sms\Msg91Provider::class,
        ];

        $vendorKey = strtolower($vendor);

        return $map[$vendorKey] ?? null;
    }
}
