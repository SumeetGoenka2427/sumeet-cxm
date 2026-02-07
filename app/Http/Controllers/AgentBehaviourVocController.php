<?php

namespace App\Http\Controllers;

use App\Mail\StakeholderAlertMail;
use App\Models\Employee;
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
                ->post('http://188.241.187.49:3006/analyze', $payload);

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
        $processDate = Carbon::now()->subDay();
        $monthYear   = $processDate->format('Y-m');

        $employees = DB::table('voc_alerts')
            ->select('emp_id')
            ->where('category', 'Agent Behaviour')
            ->whereMonth('created_at', $processDate->month)
            ->whereYear('created_at', $processDate->year)
            ->groupBy('emp_id')
            ->get();

        foreach ($employees as $emp) {
            DB::beginTransaction();

            try {
                $vocs = DB::table('voc_alerts')
                    ->where('emp_id', $emp->emp_id)
                    ->where('category', 'Agent Behaviour')
                    ->whereMonth('created_at', $processDate->month)
                    ->whereYear('created_at', $processDate->year)
                    ->orderBy('created_at')
                    ->get();

                $totalCount = $vocs->count();

                $milestones = [
                    1  => 'FEEDBACK',
                    2  => 'TRAINING',
                    5  => 'WARNING',
                    10 => 'OFF_DUTY',
                ];

                foreach ($milestones as $requiredCount => $actionLevel) {

                    if ($totalCount < $requiredCount) {
                        continue;
                    }

                    $exists = DB::table('emp_voc_behaviour_tracker')
                        ->where('emp_id', $emp->emp_id)
                        ->where('month_year', $monthYear)
                        ->where('action_level', $actionLevel)
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    $triggerVoc = $vocs[$requiredCount - 1];
                    $assigned_to = match ($requiredCount) {
                        2  => 'Sarah Mitchell',
                        5  => 'Stakeholder',
                        10 => 'HR Department',
                        default => null,
                    };

                    DB::table('emp_voc_behaviour_tracker')->insert([
                        'emp_id'               => $emp->emp_id,
                        'voc_id'               => $triggerVoc->id,
                        'category'             => 'Agent Behaviour',
                        'instance_count'       => $requiredCount,
                        'action_level'         => $actionLevel,
                        'action_status'         => "OPEN",
                        'month_year'           => $monthYear,
                        'assigned_to'          => $assigned_to,
                        'stakeholder_notified' => $requiredCount > 4 ? 1 : null,
                        'customer_notified'    => 1,
                        'created_at'           => now(),
                        'updated_at'           => now(),
                    ]);

                    $this->notifyCustomer($triggerVoc->cust_phone, $actionLevel);

                    if ($requiredCount === 1) {
                        $this->notifyStakeholder($emp->emp_id, $actionLevel, $requiredCount);
                    }
                    if ($requiredCount === 2) {
                        $this->notifyStakeholder($emp->emp_id, $actionLevel, $requiredCount);
                    }

                    if ($requiredCount === 5) {
                        $this->notifyStakeholder($emp->emp_id, $actionLevel, $requiredCount);
                    }

                    if ($requiredCount === 10) {
                        $this->sendMailToHR($emp->emp_id, $triggerVoc->id);
                    }
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Agent Behaviour VOC Flow Failed', [
                    'emp_id' => $emp->emp_id,
                    'error'  => $e->getMessage(),
                ]);
            }
        }


        return response()->json([
            'status'  => 'SUCCESS',
            'message' => 'Agent Behaviour VOC flow executed successfully',
        ]);
    }

    private function notifyStakeholder(int $empId, string $actionLevel, int $count): void
    {
        $toEmail = 'sumeet.goenka@qdegrees.org';

        $vocs = DB::table('voc_alerts')
            ->where('emp_id', $empId)
            ->where('category', 'Agent Behaviour')
            ->orderBy('created_at')
            ->limit(5)
            ->get();

        $employee = Employee::where('id', $empId)->value('emp_id');
        $pdf = Pdf::loadView('pdf.agent-warning', [
            'empId' => $employee,
            'vocs'  => $vocs,
        ]);

        $pdfPath = "attachment/warning_{$employee}.pdf";
        Storage::disk('local')->put($pdfPath, $pdf->output());

        try {
            Mail::to($toEmail)->send(
                new StakeholderAlertMail(
                    (string) $employee,
                    $actionLevel,
                    $pdfPath,
                    $count
                )
            );

            Log::info('Stakeholder Warning Mail Sent', [
                'emp_id' => $employee,
                'pdf' => $pdfPath,
            ]);
        } catch (\Exception $e) {
            Log::error('Stakeholder Warning Mail Failed', [
                'emp_id' => $employee,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function notifyCustomer(string $phone, string $actionLevel): void
    {
        Log::info('Customer Notification Sent', [
            'phone'  => $phone,
            'action' => $actionLevel,
        ]);
    }

    private function sendMailToHR(int $empId, int $vocId): void
    {
        Log::info('HR Mail Triggered', [
            'emp_id' => $empId,
            'voc_id' => $vocId,
        ]);
    }
}
