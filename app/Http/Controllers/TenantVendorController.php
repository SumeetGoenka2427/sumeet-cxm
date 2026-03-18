<?php

namespace App\Http\Controllers;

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

        $results = [];
        $manager = app(\App\Services\CommunicationManager::class);

        try {
            $provider = $manager->getProvider(
                tenantId: $request->tenant_id,
                channel: $request->channel
            );

            $message = "Please take a quick moment to share your recent experience with QDegrees by clicking {#link#}";
            $extra = [
                'variables' => ['link' => 'https://cx.qdeg.in/QDSSUR/sm8ZN9LL'],
                'subject'   => 'Dynamic Integration Test'
            ];

            $isSent = $provider->send(
                to: $request->to,
                message: $message,
                extra: $extra
            );

            $results[$request->channel] = $isSent ? "SUCCESS" : "FAILED";

            return response()->json([
                'status'    => 'Testing Completed',
                'vendor'    => class_basename($provider),
                'results'   => $results,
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
