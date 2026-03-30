<?php

namespace App\Http\Controllers;

use App\Mail\StakeholderAlertMail;
use App\Models\Employee;
use App\Models\Survey;
use App\SMS\SendCustomerCareSms;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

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
                ->post('http://cxmaiapis.qdegrees.com:8000/analyze', $payload);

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
                        'recommendations'  => $result['recommendation'],
                        'observations'     => $result['observation'],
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
                'level' => 'FEEDBACK',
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
            3 => [
                'level' => 'WARNING',
                'view'  => 'emails.agent-warning',
                'pdf'   => true,
                'roles' => ['agent', 'l1', 'l2'],
            ],
            4 => [
                'level' => 'OFF_DUTY',
                'view'  => 'emails.agent-final-call',
                'pdf'   => true,
                'roles' => ['agent', 'l1', 'l2', 'hr'],
            ],
        ];

        $employees = DB::table('voc_alerts')
            ->select('emp_id')
            ->where('created_at', '>=', $fromDate)
            ->groupBy('emp_id')
            ->get();

        foreach ($employees as $emp) {

            DB::beginTransaction();

            try {
                $vocs = DB::table('voc_alerts')
                    ->where('emp_id', $emp->emp_id)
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

                    // Check if this VOC is categorized as Agent Behaviour
                    $isAgentBehaviour = DB::table('voc_alerts')
                        ->where('id', $triggerVoc->id)
                        ->where('category', 'Agent Behaviour')
                        ->exists();

                    // Set action status based on category
                    $actionStatus = $isAgentBehaviour ? 'CLOSED' : 'OPEN';

                    // Only trigger SMS and email if it's Agent Behaviour
                    if ($isAgentBehaviour) {
                        Log::info('Agent Behaviour VOC detected - triggering notifications', [
                            'voc_id' => $triggerVoc->id,
                            'emp_id' => $emp->emp_id,
                            'action_level' => $config['level']
                        ]);
                        DB::table('emp_voc_behaviour_tracker')->insert([
                            'emp_id'         => $emp->emp_id,
                            'voc_id'         => $triggerVoc->id,
                            'category'       => $triggerVoc->category ?? 'Agent Behaviour', // Store actual category
                            'instance_count' => $count,
                            'action_level'   => $config['level'],
                            'action_status'  => $actionStatus, // CLOSED for Agent Behaviour, OPEN for others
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
                    } else {
                        DB::table('emp_voc_behaviour_tracker')->insert([
                            'emp_id'         => $emp->emp_id,
                            'voc_id'         => $triggerVoc->id,
                            'category'       => $triggerVoc->category ?? 'Agent Behaviour', // Store actual category
                            'instance_count' => $count,
                            'action_level'   => $config['level'],
                            'action_status'  => $actionStatus, // CLOSED for Agent Behaviour, OPEN for others
                            'month_year'     => $monthYear,
                            'created_at'     => now(),
                            'updated_at'     => now(),
                        ]);

                        Log::info('Tracker record inserted', [
                            'emp_id' => $emp->emp_id,
                            'voc_id' => $triggerVoc->id,
                            'action_status' => $actionStatus,
                            'is_agent_behaviour' => $isAgentBehaviour
                        ]);
                    }
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Agent Behaviour Flow Failed', [
                    'emp_id' => $emp->emp_id,
                    'error'  => $e->getMessage(),
                    'trace'  => $e->getTraceAsString()
                ]);

                // Return error response
                return response()->json([
                    'status' => 'FAILED',
                    'message' => 'Flow failed: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'Agent Behaviour VOC flow executed successfully',
        ]);
    }
    // public function runDailyBehaviourFlow()
    // {w
    //     try {
    //         Log::info('Behaviour Flow Started');

    //         $rules = $this->getActionPlanningRules();
    //         Log::info('Rules fetched', ['count' => count($rules)]);

    //         foreach ($rules as $rule) {

    //             Log::info('Processing Rule', ['rule_id' => $rule->id]);

    //             $surveys = $this->getRuleSurveys($rule);
    //             Log::info('Surveys fetched for rule', [
    //                 'rule_id' => $rule->id,
    //                 'survey_count' => count($surveys)
    //             ]);

    //             foreach ($surveys as $survey) {

    //                 Log::info('Processing Survey', ['survey_id' => $survey->id]);

    //                 $npsQuestions = $this->getNpsQuestion($survey->id);
    //                 if (!$npsQuestions) {

    //                     Log::warning('NPS Questions not found', [
    //                         'survey_id' => $survey->id
    //                     ]);

    //                     continue;
    //                 }
    //                 $npsQuestion = $npsQuestions->where('type', 'nps')->first();
    //                 $textQuestion = $npsQuestions->where('type', 'text')->first();
    //                 $responses = $this->getSurveyResponses($survey, $npsQuestion->slug, $textQuestion->slug);
    //                 Log::info('Responses fetched', [
    //                     'survey_id' => $survey->id,
    //                     'response_count' => count($responses)
    //                 ]);

    //                 $this->generateVocFromResponses($responses, $rule, $survey);

    //                 Log::info('VOC Generated', [
    //                     'survey_id' => $survey->id,
    //                     'rule_id' => $rule->id
    //                 ]);
    //             }
    //         }

    //         Log::info('Behaviour Flow Completed');

    //         return response()->json([
    //             'status' => 'SUCCESS',
    //             'message' => 'Agent Behaviour VOC flow executed successfully'
    //         ]);
    //     } catch (\Exception $e) {
    //         Log::error('Behaviour Flow Failed', [
    //             'error' => $e->getMessage(),
    //             'line' => $e->getLine(),
    //             'file' => $e->getFile()
    //         ]);

    //         return response()->json([
    //             'status' => 'ERROR',
    //             'message' => $e->getMessage()
    //         ]);
    //     }
    // }
    // private function getActionPlanningRules()
    // {
    //     return DB::table('action_planning_rules')
    //         ->where('status', 1)
    //         ->get();
    // }
    // private function getRuleSurveys($rule)
    // {
    //     return Survey::where('id', $rule->survey_id)
    //         ->where('category_id', $rule->category_id)
    //         ->where('is_published', '1')
    //         ->get();
    // }
    // private function getNpsQuestion($surveyId)
    // {
    //     return DB::table('questions')
    //         ->where('survey_id', $surveyId)
    //         ->get();
    // }
    // private function getSurveyResponses($survey, $scoreSlug, $textSlug = null)
    // {
    //     $table = "survey_responses_" . $survey->id;

    //     if (!Schema::hasTable($table)) {
    //         return collect();
    //     }

    //     $query = DB::table($table)
    //         ->select('id', $scoreSlug . ' as nps_score', 'created_at');

    //     if ($textSlug) {
    //         $query->addSelect($textSlug . ' as feedback_text');
    //     }

    //     return $query->whereNotNull($scoreSlug)->get();
    // }
    // private function generateVocFromResponses($responses, $rule, $survey)
    // {
    //     $nrTable = "survey_responses_nr_" . $survey->id;

    //     foreach ($responses as $response) {

    //         $score = (int) $response->nps_score;

    //         if ($score > 6) {
    //             continue;
    //         }

    //         $token = $response->survey_response ?? null;
    //         $mobile = null;
    //         $cust_id = null;

    //         if (Schema::hasTable($nrTable)) {

    //             $query = DB::table($nrTable);

    //             if ($token) {
    //                 $query->where('tokken', $token);
    //             }

    //             $nr = $query->first();

    //             if ($nr) {
    //                 $cust_id = $nr->id ?? null;
    //                 $mobile = $nr->number ?? null;
    //             }
    //         }

    //         DB::table('voc_alerts')->updateOrInsert(
    //             [
    //                 'cust_id' => $cust_id,
    //                 'response_date' => $response->created_at
    //             ],
    //             [
    //                 'cust_phone' => $mobile,
    //                 'touchpoint' => $survey->name,
    //                 'customer_verbatim' => $response->feedback_text ?? null,
    //                 'response_date' => $response->created_at,
    //                 'nps_score' => $score,
    //                 'created_at' => now(),
    //                 'updated_at' => now()
    //             ]
    //         );
    //     }
    // }
    // private function processActionPlanning($rule)
    // {
    //     $config = json_decode($rule->config, true);

    //     if (!$config) {
    //         return;
    //     }

    //     $priority      = $config['priority'] ?? null;
    //     $incidentCount = $config['incident_count'] ?? null;
    //     $groupByAgent  = $config['group_by_agent'] ?? true;
    //     $period        = $config['period'] ?? null;
    //     $replyOnly     = $config['reply_only'] ?? false;
    //     $autoClose     = $config['auto_close'] ?? false;
    //     $notifications = $config['notifications'] ?? [];

    //     if ($period == 'weekly') {
    //         $fromDate = Carbon::now()->subDays(7);
    //     } elseif ($period == 'monthly') {
    //         $fromDate = Carbon::now()->subDays(30);
    //     } elseif ($period == 'quarterly') {
    //         $fromDate = Carbon::now()->subDays(90);
    //     } else {
    //         $fromDate = Carbon::now()->subDays(30);
    //     }

    //     if ($rule->rule_type == 'priority') {
    //         $this->processPriorityRule($priority, $fromDate, $autoClose, $replyOnly, $notifications);
    //     }

    //     if ($rule->rule_type == 'incident_count') {
    //         $this->processIncidentRule($incidentCount, $groupByAgent, $fromDate, $autoClose, $notifications);
    //     }
    // }
    // private function processPriorityRule($priority, $fromDate, $autoClose, $replyOnly, $notifications)
    // {
    //     $monthYear = Carbon::now()->format('Y-m');

    //     $vocs = DB::table('voc_alerts')
    //         ->where('priority_level', $priority)
    //         ->where('created_at', '>=', $fromDate)
    //         ->get();

    //     foreach ($vocs as $voc) {

    //         $exists = DB::table('emp_voc_behaviour_tracker')
    //             ->where('voc_id', $voc->id)
    //             ->exists();

    //         if ($exists) {
    //             continue;
    //         }

    //         DB::table('emp_voc_behaviour_tracker')->insert([
    //             'emp_id' => $voc->emp_id,
    //             'voc_id' => $voc->id,
    //             'category' => $voc->category,
    //             'instance_count' => 1,
    //             'action_level' => 'FEEDBACK',
    //             'action_status' => $autoClose ? 'CLOSED' : 'OPEN',
    //             'month_year' => $monthYear,
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);

    //         if ($replyOnly) {
    //             if (!empty($notifications['customer_auto_reply'])) {
    //                 $this->notifyCustomer($voc->cust_phone, $voc->id);
    //             }
    //             continue;
    //         }

    //         if (($notifications['support_event'] ?? null) == 'initiation') {

    //             $this->sendActionMail(
    //                 $voc->emp_id,
    //                 $voc,
    //                 collect([$voc]),
    //                 [
    //                     'level' => 'FEEDBACK',
    //                     'view'  => 'emails.default-template',
    //                     'pdf'   => false,
    //                     'roles' => ['agent']
    //                 ],
    //                 1
    //             );
    //         }

    //         if (in_array(($notifications['customer_event'] ?? ''), ['initiation', 'both'])) {
    //             $this->notifyCustomer($voc->cust_phone, $voc->id);
    //         }

    //         if ($autoClose) {

    //             DB::table('emp_voc_behaviour_tracker')
    //                 ->where('voc_id', $voc->id)
    //                 ->update([
    //                     'status' => 'COMPLETED',
    //                     'action_status' => 'CLOSED'
    //                 ]);
    //         }
    //     }
    // }
    // private function processIncidentRule($incidentCount, $groupByAgent, $fromDate, $autoClose, $notifications)
    // {
    //     $monthYear = Carbon::now()->format('Y-m');

    //     if ($groupByAgent) {

    //         $groups = DB::table('voc_alerts')
    //             ->select('emp_id', DB::raw('COUNT(*) as total'))
    //             ->where('created_at', '>=', $fromDate)
    //             ->groupBy('emp_id')
    //             ->having('total', '>=', $incidentCount)
    //             ->get();
    //     } else {

    //         $groups = DB::table('voc_alerts')
    //             ->select('category', DB::raw('COUNT(*) as total'))
    //             ->where('created_at', '>=', $fromDate)
    //             ->groupBy('category')
    //             ->having('total', '>=', $incidentCount)
    //             ->get();
    //     }

    //     foreach ($groups as $group) {

    //         $vocs = DB::table('voc_alerts')
    //             ->where($groupByAgent ? 'emp_id' : 'category', $groupByAgent ? $group->emp_id : $group->category)
    //             ->where('created_at', '>=', $fromDate)
    //             ->get();

    //         foreach ($vocs as $voc) {

    //             DB::table('emp_voc_behaviour_tracker')->insertOrIgnore([
    //                 'emp_id' => $voc->emp_id,
    //                 'voc_id' => $voc->id,
    //                 'category' => $voc->category,
    //                 'instance_count' => $group->total,
    //                 'action_level' => 'FEEDBACK',
    //                 'action_status' => $autoClose ? 'CLOSED' : 'OPEN',
    //                 'month_year' => $monthYear,
    //                 'created_at' => now(),
    //                 'updated_at' => now(),
    //             ]);

    //             if (($notifications['support_event'] ?? null) == 'initiation') {

    //                 $this->sendActionMail(
    //                     $voc->emp_id,
    //                     $voc,
    //                     $vocs,
    //                     [
    //                         'level' => 'FEEDBACK',
    //                         'view'  => 'emails.default-template',
    //                         'pdf'   => false,
    //                         'roles' => ['agent']
    //                     ],
    //                     $group->total
    //                 );
    //             }

    //             if (in_array(($notifications['customer_event'] ?? ''), ['initiation', 'both'])) {
    //                 $this->notifyCustomer($voc->cust_phone, $voc->id);
    //             }
    //         }
    //     }
    // }

    private function sendActionMail(int $empId, $triggerVoc, $vocs, array $config, int $count)
    {
        // Log method entry with all parameters
        Log::info('sendActionMail: Method called', [
            'empId' => $empId,
            'triggerVoc_id' => $triggerVoc->id ?? null,
            'vocs_count' => $vocs->count(),
            'config_level' => $config['level'] ?? null,
            'config_view' => $config['view'] ?? null,
            'config_pdf' => $config['pdf'] ?? null,
            'config_roles' => $config['roles'] ?? [],
            'count' => $count,
            'timestamp' => now()->toDateTimeString()
        ]);

        try {
            // Fetch employee code
            Log::info('sendActionMail: Fetching employee code', ['empId' => $empId]);

            $employeeCode = Employee::where('id', $empId)->value('emp_id');

            Log::info('sendActionMail: Employee code fetched', [
                'empId' => $empId,
                'employeeCode' => $employeeCode
            ]);

            if (!$employeeCode) {
                Log::warning('sendActionMail: Employee code not found', ['empId' => $empId]);
            }

            $pdfPath = null;

            // Handle PDF generation if required
            if ($config['pdf']) {
                Log::info('sendActionMail: PDF generation started', [
                    'level' => $config['level'],
                    'employeeCode' => $employeeCode,
                    'vocs_count' => $vocs->count()
                ]);

                try {
                    $pdf = Pdf::loadView('pdf.agent-letter', [
                        'empId' => $employeeCode,
                        'vocs'  => $vocs,
                        'level' => $config['level'],
                    ]);

                    $pdfPath = "attachment/{$config['level']}_{$employeeCode}_" . now()->format('Ymd_His') . ".pdf";

                    Log::info('sendActionMail: PDF generated, saving to storage', [
                        'pdfPath' => $pdfPath
                    ]);

                    // Storage::disk('local')->put($pdfPath, $pdf->output());
                    Storage::disk('public')->put($pdfPath, $pdf->output());

                    Log::info('sendActionMail: PDF saved successfully', [
                        'pdfPath' => $pdfPath,
                        'file_exists' => Storage::disk('local')->exists($pdfPath)
                    ]);
                } catch (\Exception $e) {
                    Log::error('sendActionMail: PDF generation failed', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                        'level' => $config['level'],
                        'employeeCode' => $employeeCode
                    ]);
                    // Continue with email even if PDF fails
                    $pdfPath = null;
                }
            } else {
                Log::info('sendActionMail: PDF not required for this action', [
                    'level' => $config['level']
                ]);
            }

            // Resolve recipients
            Log::info('sendActionMail: Resolving recipients', [
                'empId' => $empId,
                'roles' => $config['roles']
            ]);

            $emails = $this->resolveRecipients($empId, $config['roles']);

            Log::info('sendActionMail: Recipients resolved', [
                'emails' => $emails,
                'email_count' => count($emails)
            ]);

            if (empty($emails)) {
                Log::warning('sendActionMail: No recipients found', [
                    'empId' => $empId,
                    'roles' => $config['roles']
                ]);
            }

            // Send email
            Log::info('sendActionMail: Preparing to send email', [
                'to' => $emails,
                'subject_params' => [
                    'employeeCode' => $employeeCode,
                    'level' => $config['level'],
                    'pdfPath' => $pdfPath,
                    'count' => $count,
                    'view' => $config['view']
                ]
            ]);

            try {
                Mail::to($emails)->send(
                    new StakeholderAlertMail(
                        $employeeCode,
                        $config['level'],
                        $pdfPath,
                        $count,
                        $config['view']
                    )
                );

                Log::info('sendActionMail: Email sent successfully', [
                    'to' => $emails,
                    'employeeCode' => $employeeCode,
                    'level' => $config['level']
                ]);
            } catch (\Exception $e) {
                Log::error('sendActionMail: Email sending failed', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'to' => $emails,
                    'employeeCode' => $employeeCode,
                    'level' => $config['level']
                ]);
                throw $e; // Re-throw to be caught by outer try-catch
            }

            // Log successful completion
            Log::info('sendActionMail: Method completed successfully', [
                'empId' => $empId,
                'employeeCode' => $employeeCode,
                'level' => $config['level'],
                'pdf_generated' => !is_null($pdfPath),
                'recipients_count' => count($emails),
                'timestamp' => now()->toDateTimeString()
            ]);
        } catch (\Exception $e) {
            Log::error('sendActionMail: Unexpected error', [
                'empId' => $empId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'config' => $config
            ]);
            throw $e;
        }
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
