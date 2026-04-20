<?php

namespace App\Services;

use App\Contracts\CommunicationProvider;
use Illuminate\Support\Facades\DB;
use Exception;

class CommunicationManager
{
    public function getProvider(int $tenantId, string $channel): CommunicationProvider
    {
        // 1. Fetch channel settings
        $setting = DB::table('channel_settings')
            ->where('user_id', $tenantId)
            ->first();

        if (!$setting) {
            throw new Exception("Channel settings not found for tenant {$tenantId}");
        }

        // 2. Decode based on channel
        $configData = $channel === 'sms'
            ? json_decode($setting->sms, true)
            : json_decode($setting->email, true);

        if (is_string($configData)) {
            $configData = json_decode($configData, true);
        }

        if (!$configData || empty($configData['provider'])) {
            throw new Exception("Invalid {$channel} configuration");
        }

        $vendor = strtolower($configData['provider']);

        // 3. Resolve provider class
        $className = $this->resolveProviderClass($vendor);

        if (!$className || !class_exists($className)) {
            throw new Exception("Provider class for '{$vendor}' not found");
        }

        // 4. Normalize config (VERY IMPORTANT)
        $finalConfig = $this->buildConfig($channel, $configData);

        // 5. Return provider
        return app($className)->setConfig($finalConfig);
    }

    protected function resolveProviderClass(string $vendor): ?string
    {
        return [
            // EMAIL
            'ses'       => \App\Services\Providers\Email\SesProvider::class,
            'smtp'      => \App\Services\Providers\Email\SmtpProvider::class,
            'sendgrid'  => \App\Services\Providers\Email\SendGridProvider::class,

            // SMS
            'twilio'    => \App\Services\Providers\Sms\TwilioProvider::class,
            'smsmenow'  => \App\Services\Providers\Sms\SmsMeNowProvider::class,
            'msg91'     => \App\Services\Providers\Sms\Msg91Provider::class,

        ][$vendor] ?? null;
    }

    /**
     * Normalize config structure for providers
     */
    protected function buildConfig(string $channel, array $configData): array
    {
        if ($channel === 'sms') {

            return [
                'user'       => $configData['credentials']['user'] ?? null,
                'api_key'    => $configData['credentials']['api'] ?? null,
                'sender_id'  => $configData['sender_id'] ?? null,
                'dlt_entity' => $configData['dlt_entity_id'] ?? null,
            ];
        }

        // EMAIL (SES)
        return [
            'access_key' => $configData['credentials']['access_key'] ?? null,
            'secret_key' => $configData['credentials']['secret_key'] ?? null,
            'region'     => $configData['region'] ?? 'ap-south-1',
            'from_email' => $configData['from_email'] ?? null,
            'from_name'  => $configData['from_name'] ?? null,
        ];
    }
}
