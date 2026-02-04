<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AgentBehaviourVocController extends Controller
{
    public function runDailyBehaviourFlow()
    {
        $processDate = Carbon::now()->subDay();
        $monthYear   = $processDate->format('Y-m');

        $vocs = DB::table('voc_alerts')
            ->where('category', 'Agent Behaviour')
            // ->whereDate('created_at', '<=', $processDate)
            ->get();

        foreach ($vocs as $voc) {

            DB::beginTransaction();

            try {

                $exists = DB::table('emp_voc_behaviour_tracker')
                    ->where('voc_id', $voc->id)
                    ->exists();

                if ($exists) {
                    DB::rollBack();
                    continue;
                }

                $instanceCount = DB::table('emp_voc_behaviour_tracker')
                    ->where('emp_id', $voc->emp_id)
                    ->where('month_year', $monthYear)
                    ->count() + 1;

                $actionLevel = $this->decideAction($instanceCount);
                $assigned_to = $instanceCount > 1 ? 'Sarah Mitchell' : null;

                if (!$actionLevel) {
                    DB::rollBack();
                    continue;
                }

                DB::table('emp_voc_behaviour_tracker')->insert([
                    'emp_id'                => $voc->emp_id,
                    'voc_id'                => $voc->id,
                    'category'              => 'Agent Behaviour',
                    'instance_count'        => $instanceCount,
                    'action_level'          => $actionLevel,
                    'month_year'            => $monthYear,
                    'stakeholder_notified'  => 0,
                    'assigned_to'  => $assigned_to,
                    'customer_notified'     => 1,
                    'created_at'            => now(),
                    'updated_at'            => now(),
                ]);

                $this->notifyStakeholder($voc, $actionLevel);
                $this->notifyCustomer($voc, $actionLevel);

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Agent Behaviour VOC Flow Failed', [
                    'voc_id' => $voc->id,
                    'error'  => $e->getMessage()
                ]);
            }
        }

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'Agent Behaviour VOC flow executed'
        ]);
    }

    private function decideAction(int $count): ?string
    {
        return match ($count) {
            1  => 'FEEDBACK',
            2  => 'TRAINING',
            5  => 'WARNING',
            10 => 'OFF_DUTY',
            default => null,
        };
    }

    private function notifyStakeholder($voc, string $actionLevel): void
    {
        $map = [
            'FEEDBACK' => 'L1 Manager',
            'TRAINING' => 'Training Team',
            'WARNING'  => 'L2 Supervisor',
            'OFF_DUTY' => 'HR Team',
        ];

        Log::info('Stakeholder Alert Sent', [
            'emp_id' => $voc->emp_id,
            'action' => $actionLevel,
            'to'     => $map[$actionLevel] ?? 'Admin',
        ]);
    }

    private function notifyCustomer($voc, string $actionLevel): void
    {
        $messages = [
            'FEEDBACK' => 'Thank you for your feedback. It has been shared with our team.',
            'TRAINING' => 'Corrective training has been initiated based on your feedback.',
            'WARNING'  => 'Strict action has been taken to address your concern.',
            'OFF_DUTY' => 'Your concern has been escalated and handled by senior management.',
        ];

        Log::info('Customer Communication Sent', [
            'phone' => $voc->cust_phone,
            'msg'   => $messages[$actionLevel] ?? 'Thank you for your feedback.',
        ]);
    }
}
