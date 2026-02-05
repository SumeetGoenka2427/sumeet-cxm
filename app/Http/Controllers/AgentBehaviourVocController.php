<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AgentBehaviourVocController extends Controller
{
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

                    $this->notifyStakeholder($emp->emp_id, $actionLevel);
                    $this->notifyCustomer($triggerVoc->cust_phone, $actionLevel);

                    if ($requiredCount === 5) {
                        $this->sendMailToL2($emp->emp_id, $triggerVoc->id);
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

    private function notifyStakeholder(int $empId, string $actionLevel): void
    {
        Log::info('Stakeholder Alert Sent', [
            'emp_id' => $empId,
            'action' => $actionLevel,
        ]);
    }

    private function notifyCustomer(string $phone, string $actionLevel): void
    {
        Log::info('Customer Notification Sent', [
            'phone'  => $phone,
            'action' => $actionLevel,
        ]);
    }

    private function sendMailToL2(int $empId, int $vocId): void
    {
        Log::info('L2 Mail Triggered', [
            'emp_id' => $empId,
            'voc_id' => $vocId,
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
