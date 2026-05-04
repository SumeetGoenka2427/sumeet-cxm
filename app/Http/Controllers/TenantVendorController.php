<?php

namespace App\Http\Controllers;

use App\Models\CommunicationTemplate;
use App\Models\SmsLog;
use App\Models\TenantVendorConfig;
use App\Services\CommunicationManager;
use App\SMS\ShortUrlConverter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

    public function testRunTrigger($triggerId)
    {
        // $triggerId = 3;
        try {
            $this->runTrigger($triggerId);
            return response()->json(['status' => 'Trigger executed successfully']);
        } catch (\Exception $e) {
            Log::error('Trigger Execution Error: ' . $e->getMessage());
            return response()->json(['status' => 'Error executing trigger', 'message' => $e->getMessage()], 500);
        }
    }

    public function runTrigger($triggerId)
    {
        $trigger = DB::table('survey_triggers')->find($triggerId);

        if (!$trigger) {
            throw new \Exception("Trigger not found");
        }

        $surveyId = $trigger->survey_id;

        $meta = DB::table('metadata_fields')
            ->where('survey_id', $surveyId)
            ->first();

        $template = DB::table('channel_templates')->find($trigger->template_id);

        $setting = DB::table('channel_settings')
            ->where('user_id', $trigger->client_id)
            ->first();

        if (!$template || !$setting || !$meta) {
            throw new \Exception("Template / Settings / Metadata missing");
        }

        $manager = app(CommunicationManager::class);

        $provider = $manager->getProvider(
            tenantId: $trigger->client_id,
            channel: $trigger->channel_type
        );

        $rows = DB::table("survey_responses_nr_{$surveyId}")
            ->where('is_triggered', 0)
            ->limit(100)
            ->get();
        $variables = json_decode($template->variables, true);
        if (is_string($variables)) {
            $variables = json_decode($variables, true);
        }
        if (!is_array($variables)) {
            $variables = [];
        }

        foreach ($rows as $row) {

            $customRow = DB::table("custom_fields_{$surveyId}")
                ->where('main_record_id', $row->id)
                ->first();

            $message = $template->message;

            foreach ($variables as $varData) {

                $cleanVar = ltrim($varData['original'], '$');
                $placeholder = '{$' . $cleanVar . '}';

                if ($varData['type'] === 'static') {
                    $value = $varData['value'];
                } elseif ($varData['type'] === 'dynamic' && $varData['value'] === 'survey_link') {

                    $encodedSurveyId = base64_encode($surveyId);
                    $nrId = base64_encode($row->id);

                    $surveyLink = url('start-survey/' . $encodedSurveyId) . '?nrId=' . $nrId;

                    $shortUrlConverter = new ShortUrlConverter();
                    $value = $shortUrlConverter->convertUrl($surveyLink);
                } else {
                    $value = $row->{$varData['value']} ?? '';
                }

                $message = str_replace($placeholder, $value, $message);
            }

            $to = null;
            $contactType = $trigger->channel_type === 'email' ? 'email' : 'phone';

            foreach ([1, 2] as $i) {

                if ($meta->{"validation_$i"} === $contactType) {
                    $to = $row->{"key_$i"} ?? null;
                    if ($to) break;
                }
            }
            if (!$to && $customRow) {

                for ($i = 1; $i <= 15; $i++) {

                    if ($meta->{"meta_validation_$i"} === $contactType) {

                        $cfColumn = "cf$i";
                        $to = $customRow->{$cfColumn} ?? null;

                        if ($to) break;
                    }
                }
            }

            if (!$to) {
                Log::warning("No {$contactType} found for row {$row->id}");
                continue;
            }

            try {
                $response = $provider->send(
                    to: $to,
                    message: $message,
                    extra: [
                        'variables' => [],
                        'subject' => 'Survey'
                    ]
                );

                if ($response) {

                    $smsData = $response['smslist']['sms'] ?? [];

                    SmsLog::create([
                        'message_id'   => $smsData['messageid'] ?? null,
                        'response'     => json_encode($response),
                        'survey_id'    => $surveyId,
                        'customer_id'  => $row->id,
                        'phone_number' => $smsData['mobileno'] ?? $to,
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ]);

                    Log::info("SMS sent to {$to}");
                } else {
                    Log::warning("SMS failed for {$to}");
                }

                DB::table("survey_responses_nr_{$surveyId}")
                    ->where('id', $row->id)
                    ->update(['is_triggered' => 1]);
            } catch (\Throwable $e) {
                Log::error("Trigger failed for row {$row->id}: " . $e->getMessage());
            }
        }

        DB::table('survey_triggers')
            ->where('id', $triggerId)
            ->update(['status' => 'completed']);
    }
}
