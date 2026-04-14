<?php

namespace App\Http\Controllers;

use App\Models\TenantVendorConfig;
use App\Services\CommunicationManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TenantVendorController extends Controller
{
    public function testConnection(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|integer',
            'channel'   => 'required|string|in:email,sms,whatsapp',
            'to'        => 'required|string',
        ]);

        $manager = app(\App\Services\CommunicationManager::class);

        try {
            // 1. Resolve Provider
            $provider = $manager->getProvider(
                tenantId: $request->tenant_id,
                channel: $request->channel
            );

            $vendor = strtolower(class_basename($provider));

            // 2. Prepare Payload dynamically based on Vendor Type
            $payload = $this->preparePayload($vendor);
            // 3. Execute Send
            $isSent = $provider->send(
                to: $request->to,
                message: $payload['message'],
                extra: $payload['extra']
            );

            return response()->json([
                'status'    => 'Testing Completed',
                'vendor'    => class_basename($provider),
                'results'   => [$request->channel => $isSent ? "SUCCESS" : "FAILED"],
                'timestamp' => now()->toDateTimeString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'Error',
                'message' => $e->getMessage(),
                'line'    => $e->getLine()
            ], 500);
        }
    }

    /**
     * Normalizes data for different vendor logic
     */
    private function preparePayload(string $vendorKey): array
    {
        // Common variables for replacement
        $vars = [
            'link' => 'https://cx.qdeg.in/QDSSUR/sm8ZN9LL',
            'VAR1' => 'https://cx.qdeg.in/QDSSUR/sm8ZN9LL'
        ];

        if (str_contains($vendorKey, 'msg91')) {
            return [
                'message' => 'kjhgfdssdfgh3456789',
                'extra'   => ['variables' => $vars]
            ];
        }

        // Case 2: Standard Body-based (SMTP, Twilio, SmsMeNow)
        return [
            'message' => 'Please take a quick moment to share your recent experience with QDegrees by clicking {#link#}',
            'extra'   => [
                'variables' => $vars,
                'subject'   => 'QDegrees Integration Test'
            ]
        ];
    }

    public function execute(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|integer',
            'channel'   => 'required|string|in:email,sms,whatsapp',
            'to'        => 'required|string',
        ]);

        $manager = app(CommunicationManager::class);

        try {
            // 1. Get Tenant Config to identify the Vendor
            $config = TenantVendorConfig::where('tenant_id', $request->tenant_id)
                ->where('channel', $request->channel)
                ->where('is_active', 1)
                ->firstOrFail();

            // 2. Resolve Provider Instance (Twilio, MSG91, SMTP, etc.)
            $provider = $manager->getProvider($request->tenant_id, $request->channel);

            // 3. Pick Template from DB (No Hardcoding)
            $template = CommunicationTemplate::where('tenant_id', $request->tenant_id)
                ->where('vendor_key', $config->vendor)
                ->where('channel', $request->channel)
                ->firstOrFail();

            // 4. Send using the dynamic template
            $isSent = $provider->send(
                to: $request->to,
                message: $template->content,
                extra: [
                    'variables' => $template->variables, // Dynamic VARs from DB
                    'subject'   => $template->subject    // Dynamic Subject from DB
                ]
            );

            return response()->json([
                'status'    => $isSent ? 'Success' : 'Failed',
                'vendor'    => $config->vendor,
                'recipient' => $request->to,
                'timestamp' => now()->toDateTimeString()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'Error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function sendTestSms()
    {
        $sid = 'twilio';
        $token = 'twilio';

        $response = Http::withBasicAuth($sid, $token)
            ->asForm()
            ->post("https://api.twilio.com/2010-04-01/Accounts/$sid/Messages.json", [
                'To' => '+9999999999999',
                'From' => '+99999999999',
                'Body' => 'Laravel SMS from Controller'
            ]);

        return response()->json($response->json());
    }
}
