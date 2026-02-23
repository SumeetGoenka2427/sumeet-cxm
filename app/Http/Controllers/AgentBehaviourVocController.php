<?php

namespace App\Http\Controllers;

use App\Mail\StakeholderAlertMail;
use App\Models\Employee;
use App\SMS\SendCustomerCareSms;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class AgentBehaviourVocController extends Controller
{
    public function apiForCategory()
    {
        $vocs = DB::table('voc_alerts')
            ->select('id', 'customer_verbatim')
            ->whereNull('category')
            ->whereNotNull('customer_verbatim')
            ->limit(50)
            ->get();

        if ($vocs->isEmpty()) {
            return response()->json([
                'status' => 'SUCCESS',
                'message' => 'No VOCs pending for analysis',
            ]);
        }

        $payload = [
            'data' => $vocs->map(function ($voc) {
                return [
                    'id'     => $voc->id,
                    'remark' => (string) ($voc->customer_verbatim ?? ''),
                ];
            })->values()->toArray(),
        ];

        try {
            $response = Http::timeout(30)
                ->post('http://cxmaiapis.qdegrees.com:3006/analyze', $payload);

            if (!$response->successful()) {
                Log::error('VOC Analyze API Failed', [
                    'response' => $response->body(),
                ]);

                return response()->json([
                    'status' => 'FAILED',
                    'message' => 'External API error',
                ], 500);
            }

            $results = $response->json();

            foreach ($results as $result) {
                DB::table('voc_alerts')
                    ->where('id', $result['id'])
                    ->update([
                        'category'         => $result['category'],
                        'priority_level'   => $result['priority'],
                        'sentiment'        => $result['sentiment'],
                        'emotions'         => $result['emotion'],
                        'confidence_score' => $result['confidence_score'],
                        'updated_at'       => now(),
                    ]);
            }

            $this->runDailyBehaviourFlow();

            return response()->json([
                'status' => 'SUCCESS',
                'updated_records' => count($results),
            ]);
        } catch (\Exception $e) {
            Log::error('VOC Analyze Exception', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'FAILED',
                'message' => 'Internal server error',
            ], 500);
        }
    }

    public function runDailyBehaviourFlow()
    {
        $fromDate = Carbon::now()->subDays(30);
        $monthYear = Carbon::now()->format('Y-m');

        $actions = [
            1 => [
                'level' => 'RECOMMENDATION',
                'view'  => 'emails.agent-recommendation',
                'pdf'   => false,
                'roles' => ['agent', 'l1'],
            ],
            2 => [
                'level' => 'TRAINING',
                'view'  => 'emails.agent-training',
                'pdf'   => false,
                'roles' => ['agent', 'l1'],
            ],
            5 => [
                'level' => 'WARNING',
                'view'  => 'emails.agent-warning',
                'pdf'   => true,
                'roles' => ['agent', 'l1', 'l2'],
            ],
            10 => [
                'level' => 'FINAL_CALL',
                'view'  => 'emails.agent-final-call',
                'pdf'   => true,
                'roles' => ['agent', 'l1', 'l2', 'hr'],
            ],
        ];

        $employees = DB::table('voc_alerts')
            ->select('emp_id')
            // ->where('category', 'Agent Behaviour')
            ->where('created_at', '>=', $fromDate)
            ->groupBy('emp_id')
            ->get();

        foreach ($employees as $emp) {

            DB::beginTransaction();

            try {
                $vocs = DB::table('voc_alerts')
                    ->where('emp_id', $emp->emp_id)
                    ->where('category', 'Agent Behaviour')
                    ->where('created_at', '>=', $fromDate)
                    ->orderBy('created_at')
                    ->get();

                $totalCount = $vocs->count();

                foreach ($actions as $count => $config) {

                    if ($totalCount < $count) {
                        continue;
                    }

                    $exists = DB::table('emp_voc_behaviour_tracker')
                        ->where('emp_id', $emp->emp_id)
                        ->where('action_level', $config['level'])
                        ->where('month_year', $monthYear)
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    $triggerVoc = $vocs[$count - 1];

                    DB::table('emp_voc_behaviour_tracker')->insert([
                        'emp_id'         => $emp->emp_id,
                        'voc_id'         => $triggerVoc->id,
                        'category'       => 'Agent Behaviour',
                        'instance_count' => $count,
                        'action_level'   => $config['level'],
                        'action_status'  => 'OPEN',
                        'month_year'     => $monthYear,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);

                    $this->sendActionMail(
                        $emp->emp_id,
                        $triggerVoc,
                        $vocs->take($count),
                        $config,
                        $count
                    );

                    $this->notifyCustomer($triggerVoc->cust_phone, $triggerVoc->id);
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();

                Log::error('Agent Behaviour Flow Failed', [
                    'emp_id' => $emp->emp_id,
                    'error'  => $e->getMessage(),
                ]);
            }
        }

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'Agent Behaviour VOC flow executed successfully',
        ]);
    }

    private function sendActionMail(
        int $empId,
        $triggerVoc,
        $vocs,
        array $config,
        int $count
    ) {
        $employeeCode = Employee::where('id', $empId)->value('emp_id');

        $pdfPath = null;

        if ($config['pdf']) {
            $pdf = Pdf::loadView('pdf.agent-letter', [
                'empId' => $employeeCode,
                'vocs'  => $vocs,
                'level' => $config['level'],
            ]);

            $pdfPath = "attachment/{$config['level']}_{$employeeCode}.pdf";
            Storage::disk('local')->put($pdfPath, $pdf->output());
        }

        $emails = $this->resolveRecipients($empId, $config['roles']);

        Mail::to($emails)->send(
            new StakeholderAlertMail(
                $employeeCode,
                $config['level'],
                $pdfPath,
                $count,
                $config['view']
            )
        );
    }

    private function resolveRecipients(int $empId, array $roles): array
    {
        $emails = [];

        // If agent role included, send to that specific employee
        if (in_array('agent', $roles)) {
            $agentEmail = Employee::where('id', $empId)->value('email');
            if ($agentEmail) {
                $emails[] = $agentEmail;
            }
        }

        // Other roles (l1, l2, hr)
        $otherRoles = array_diff($roles, ['agent']);

        if (!empty($otherRoles)) {
            $roleEmails = Employee::whereIn('role', $otherRoles)
                ->pluck('email')
                ->toArray();

            $emails = array_merge($emails, $roleEmails);
        }

        return array_unique(array_filter($emails));
    }


    private function notifyCustomer(string $phone, int $vocId): void
    {
        $response = (new SendCustomerCareSms())
            ->to([$phone])
            ->template('cc3')
            ->send();

        DB::table('emp_voc_behaviour_tracker')
            ->where('voc_id', $vocId)
            ->update([
                'customer_notified' => 1,
                'updated_at' => now(),
            ]);
    }
}
