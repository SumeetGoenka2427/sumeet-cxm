<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CommunicationTemplate;
use App\Models\CommunicationLog;
use App\Models\TenantVendorConfig;
use App\Services\CommunicationManager;

class SurveyExecutionController extends Controller
{
    public function execute(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|integer',
            'channel'   => 'required|string|in:email,sms,whatsapp',
            'to'        => 'required|string',
        ]);

        $manager = app(CommunicationManager::class);

        try {
            $config = TenantVendorConfig::where('tenant_id', $request->tenant_id)
                ->where('channel', $request->channel)
                ->where('is_active', 1)
                ->firstOrFail();

            $provider = $manager->getProvider($request->tenant_id, $request->channel);

            $template = CommunicationTemplate::where('tenant_id', $request->tenant_id)
                ->where('vendor_key', $config->vendor)
                ->where('channel', $request->channel)
                ->firstOrFail();

            $isSent = $provider->send(
                to: $request->to,
                message: $template->content,
                extra: [
                    'variables' => $template->variables,
                    'subject'   => $template->subject
                ]
            );

            $this->logCommunication($request, $config->vendor, 'success', $template);

            return response()->json(['status' => 'Success', 'vendor' => $config->vendor]);
        } catch (\Exception $e) {
            $this->logCommunication($request, $config->vendor ?? 'unknown', 'failed', null, $e->getMessage());

            return response()->json(['status' => 'Error', 'message' => $e->getMessage()], 500);
        }
    }

    private function logCommunication($request, $vendor, $status, $template = null, $error = null)
    {
        CommunicationLog::create([
            'tenant_id'        => $request->tenant_id,
            'channel'          => $request->channel,
            'vendor'           => $vendor,
            'recipient'        => $request->to,
            'status'           => $status,
            'request_payload'  => [
                'template_id' => $template?->id,
                'variables'   => $template?->variables
            ],
            'error_message'    => $error
        ]);
    }
}
