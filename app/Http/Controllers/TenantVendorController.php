<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TenantVendorController extends Controller
{
    public function testConnection()
    {
        $results = [];
        $manager = app(\App\Services\CommunicationManager::class);

        try {
            // --- TEST EMAIL ---
            // $emailProvider = $manager->getProvider(tenantId: 1, channel: 'email');
            // $emailSent = $emailProvider->send(
            //     to: 'akhil.kumawat@qdegrees.com',
            //     message: 'Hello! This is a test from your Multi-Tenant Survey System.',
            //     extra: ['subject' => 'Email Integration Successful']
            // );
            // $results['email'] = $emailSent ? "SUCCESS" : "FAILED";

            // --- TEST SMS (SmsMeNow) ---
            // Ensure you have a 'sms' config for tenant 1 in the DB
            $smsProvider = $manager->getProvider(tenantId: 1, channel: 'sms');
            $smsSent = $smsProvider->send(
                to: '7014700834',
                // message: 'Hello {#name#}, your survey is ready!',
                message: 'Please take a quick moment to share your recent experience with QDegrees by clicking {#link#}',
                extra: [
                    'variables' => ['link' => 'https://cx.qdeg.in/QDSSUR/sm8ZN9LL']
                ]
            );
            $results['sms'] = $smsSent ? "SUCCESS" : "FAILED";

            return response()->json([
                'status' => 'Testing Completed',
                'results' => $results,
                'timestamp' => now()->toDateTimeString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'Error',
                'message' => $e->getMessage(),
                'trace' => $e->getFile() . ' line ' . $e->getLine()
            ], 500);
        }
    }
}
