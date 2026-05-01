<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\SMS\SendCustomerCareSms;
use App\Mail\StakeholderAlertMail;
use App\Models\Employee;
use App\Models\TicketAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Survey;
use App\Models\ActionPlanningRule;
use App\Models\EmpVocBehaviourTracker;
use App\Models\VocAlert;
use Illuminate\Support\Str;

class DemoVocAlertController extends Controller
{
    // public function apiForCategory()
    // {
    //     $vocs = DB::table('voc_alerts')
    //         ->select('id', 'customer_verbatim')
    //         ->whereNull('category')
    //         ->whereNotNull('customer_verbatim')
    //         ->limit(50)
    //         ->get();

    //     if ($vocs->isEmpty()) {
    //         return response()->json([
    //             'status' => 'SUCCESS',
    //             'message' => 'No VOCs pending for analysis',
    //         ]);
    //     }

    //     $payload = [
    //         'data' => $vocs->map(function ($voc) {
    //             return [
    //                 'id'     => $voc->id,
    //                 'remark' => (string) ($voc->customer_verbatim ?? ''),
    //             ];
    //         })->values()->toArray(),
    //     ];

    //     try {
    //         $response = Http::timeout(30)
    //             ->post('http://cxmaiapis.qdegrees.com:8000/analyze', $payload);

    //         if (!$response->successful()) {
    //             Log::error('VOC Analyze API Failed', [
    //                 'response' => $response->body(),
    //             ]);

    //             return response()->json([
    //                 'status' => 'FAILED',
    //                 'message' => 'External API error',
    //             ], 500);
    //         }

    //         $results = $response->json();

    //         foreach ($results as $result) {
    //             DB::table('voc_alerts')
    //                 ->where('id', $result['id'])
    //                 ->update([
    //                     'category'         => $result['category'],
    //                     'priority_level'   => $result['priority'],
    //                     'sentiment'        => $result['sentiment'],
    //                     'recommendations'  => $result['recommendation'],
    //                     'observations'     => $result['observation'],
    //                     'emotions'         => $result['emotion'],
    //                     'is_auto'         => 1,
    //                     'confidence_score' => $result['confidence_score'],
    //                     'updated_at'       => now(),
    //                 ]);
    //         }

    //         $this->runDailyBehaviourFlow();

    //         return response()->json([
    //             'status' => 'SUCCESS',
    //             'updated_records' => count($results),
    //         ]);
    //     } catch (\Exception $e) {
    //         Log::error('VOC Analyze Exception', [
    //             'error' => $e->getMessage(),
    //         ]);

    //         return response()->json([
    //             'status' => 'FAILED',
    //             'message' => 'Internal server error',
    //         ], 500);
    //     }
    // }

    // public function runDailyBehaviourFlow()
    // {
    //     $fromDate = Carbon::now()->subDays(30);
    //     $monthYear = Carbon::now()->format('Y-m');

    //     $actions = [
    //         1 => [
    //             'level' => 'FEEDBACK',
    //             'view'  => 'emails.agent-recommendation',
    //             'pdf'   => false,
    //             'roles' => ['agent', 'l1'],
    //         ],
    //         2 => [
    //             'level' => 'TRAINING',
    //             'view'  => 'emails.agent-training',
    //             'pdf'   => false,
    //             'roles' => ['agent', 'l1'],
    //         ],
    //         3 => [
    //             'level' => 'WARNING',
    //             'view'  => 'emails.agent-warning',
    //             'pdf'   => true,
    //             'roles' => ['agent', 'l1', 'l2'],
    //         ],
    //         4 => [
    //             'level' => 'OFF_DUTY',
    //             'view'  => 'emails.agent-final-call',
    //             'pdf'   => true,
    //             'roles' => ['agent', 'l1', 'l2', 'hr'],
    //         ],
    //     ];

    //     $employees = DB::table('voc_alerts')
    //         ->select('emp_id')
    //         ->where('created_at', '>=', $fromDate)
    //         ->groupBy('emp_id')
    //         ->get();

    //     foreach ($employees as $emp) {

    //         DB::beginTransaction();

    //         try {
    //             $vocs = DB::table('voc_alerts')
    //                 ->where('emp_id', $emp->emp_id)
    //                 ->where('created_at', '>=', $fromDate)
    //                 ->orderBy('created_at')
    //                 ->get();

    //             $totalCount = $vocs->count();

    //             foreach ($actions as $count => $config) {

    //                 if ($totalCount < $count) {
    //                     continue;
    //                 }

    //                 $exists = DB::table('emp_voc_behaviour_tracker')
    //                     ->where('emp_id', $emp->emp_id)
    //                     ->where('action_level', $config['level'])
    //                     ->where('month_year', $monthYear)
    //                     ->exists();

    //                 if ($exists) {
    //                     continue;
    //                 }

    //                 $triggerVoc = $vocs[$count - 1];

    //                 // Check if this VOC is categorized as Agent Behaviour
    //                 $isAgentBehaviour = DB::table('voc_alerts')
    //                     ->where('id', $triggerVoc->id)
    //                     ->where('category', 'Agent Behaviour')
    //                     ->exists();

    //                 // Set action status based on category
    //                 $actionStatus = $isAgentBehaviour ? 'CLOSED' : 'OPEN';

    //                 // Only trigger SMS and email if it's Agent Behaviour
    //                 if ($isAgentBehaviour) {
    //                     Log::info('Agent Behaviour VOC detected - triggering notifications', [
    //                         'voc_id' => $triggerVoc->id,
    //                         'emp_id' => $emp->emp_id,
    //                         'action_level' => $config['level']
    //                     ]);
    //                     DB::table('emp_voc_behaviour_tracker')->insert([
    //                         'emp_id'         => $emp->emp_id,
    //                         'voc_id'         => $triggerVoc->id,
    //                         'category'       => $triggerVoc->category ?? 'Agent Behaviour', // Store actual category
    //                         'instance_count' => $count,
    //                         'action_level'   => $config['level'],
    //                         'action_status'  => $actionStatus, // CLOSED for Agent Behaviour, OPEN for others
    //                         'month_year'     => $monthYear,
    //                         'created_at'     => now(),
    //                         'updated_at'     => now(),
    //                     ]);

    //                     TicketAssignment::create([
    //                         'ticket_id' => $triggerVoc->id,
    //                         'user_id' => Auth::id(),
    //                         'team_id' => 1,
    //                     ]);
    //                     $this->sendActionMail(
    //                         $emp->emp_id,
    //                         $triggerVoc,
    //                         $vocs->take($count),
    //                         $config,
    //                         $count
    //                     );

    //                     $this->notifyCustomer($triggerVoc->cust_phone, $triggerVoc->id);
    //                 } else {
    //                     DB::table('emp_voc_behaviour_tracker')->insert([
    //                         'emp_id'         => $emp->emp_id,
    //                         'voc_id'         => $triggerVoc->id,
    //                         'category'       => $triggerVoc->category ?? 'Agent Behaviour', // Store actual category
    //                         'instance_count' => $count,
    //                         'action_level'   => $config['level'],
    //                         'action_status'  => $actionStatus, // CLOSED for Agent Behaviour, OPEN for others
    //                         'month_year'     => $monthYear,
    //                         'created_at'     => now(),
    //                         'updated_at'     => now(),
    //                     ]);

    //                     Log::info('Tracker record inserted', [
    //                         'emp_id' => $emp->emp_id,
    //                         'voc_id' => $triggerVoc->id,
    //                         'action_status' => $actionStatus,
    //                         'is_agent_behaviour' => $isAgentBehaviour
    //                     ]);
    //                 }
    //             }

    //             DB::commit();
    //         } catch (\Exception $e) {
    //             DB::rollBack();
    //             Log::error('Agent Behaviour Flow Failed', [
    //                 'emp_id' => $emp->emp_id,
    //                 'error'  => $e->getMessage(),
    //                 'trace'  => $e->getTraceAsString()
    //             ]);

    //             // Return error response
    //             return response()->json([
    //                 'status' => 'FAILED',
    //                 'message' => 'Flow failed: ' . $e->getMessage()
    //             ], 500);
    //         }
    //     }

    //     return response()->json([
    //         'status' => 'SUCCESS',
    //         'message' => 'Agent Behaviour VOC flow executed successfully',
    //     ]);
    // }

    // private function sendActionMail(int $empId, $triggerVoc, $vocs, array $config, int $count)
    // {
    //     // Log method entry with all parameters
    //     Log::info('sendActionMail: Method called', [
    //         'empId' => $empId,
    //         'triggerVoc_id' => $triggerVoc->id ?? null,
    //         'vocs_count' => $vocs->count(),
    //         'config_level' => $config['level'] ?? null,
    //         'config_view' => $config['view'] ?? null,
    //         'config_pdf' => $config['pdf'] ?? null,
    //         'config_roles' => $config['roles'] ?? [],
    //         'count' => $count,
    //         'timestamp' => now()->toDateTimeString()
    //     ]);

    //     try {
    //         // Fetch employee code
    //         Log::info('sendActionMail: Fetching employee code', ['empId' => $empId]);

    //         $employeeCode = Employee::where('id', $empId)->value('emp_id');

    //         Log::info('sendActionMail: Employee code fetched', [
    //             'empId' => $empId,
    //             'employeeCode' => $employeeCode
    //         ]);

    //         if (!$employeeCode) {
    //             Log::warning('sendActionMail: Employee code not found', ['empId' => $empId]);
    //         }

    //         $pdfPath = null;

    //         // Handle PDF generation if required
    //         if ($config['pdf']) {
    //             Log::info('sendActionMail: PDF generation started', [
    //                 'level' => $config['level'],
    //                 'employeeCode' => $employeeCode,
    //                 'vocs_count' => $vocs->count()
    //             ]);

    //             try {
    //                 $pdf = Pdf::loadView('pdf.agent-letter', [
    //                     'empId' => $employeeCode,
    //                     'vocs'  => $vocs,
    //                     'level' => $config['level'],
    //                 ]);

    //                 $pdfPath = "attachment/{$config['level']}_{$employeeCode}_" . now()->format('Ymd_His') . ".pdf";

    //                 Log::info('sendActionMail: PDF generated, saving to storage', [
    //                     'pdfPath' => $pdfPath
    //                 ]);

    //                 // Storage::disk('local')->put($pdfPath, $pdf->output());
    //                 Storage::disk('public')->put($pdfPath, $pdf->output());

    //                 Log::info('sendActionMail: PDF saved successfully', [
    //                     'pdfPath' => $pdfPath,
    //                     'file_exists' => Storage::disk('local')->exists($pdfPath)
    //                 ]);
    //             } catch (\Exception $e) {
    //                 Log::error('sendActionMail: PDF generation failed', [
    //                     'error' => $e->getMessage(),
    //                     'trace' => $e->getTraceAsString(),
    //                     'level' => $config['level'],
    //                     'employeeCode' => $employeeCode
    //                 ]);
    //                 // Continue with email even if PDF fails
    //                 $pdfPath = null;
    //             }
    //         } else {
    //             Log::info('sendActionMail: PDF not required for this action', [
    //                 'level' => $config['level']
    //             ]);
    //         }

    //         // Resolve recipients
    //         Log::info('sendActionMail: Resolving recipients', [
    //             'empId' => $empId,
    //             'roles' => $config['roles']
    //         ]);

    //         $emails = $this->resolveRecipients($empId, $config['roles']);

    //         Log::info('sendActionMail: Recipients resolved', [
    //             'emails' => $emails,
    //             'email_count' => count($emails)
    //         ]);

    //         if (empty($emails)) {
    //             Log::warning('sendActionMail: No recipients found', [
    //                 'empId' => $empId,
    //                 'roles' => $config['roles']
    //             ]);
    //         }

    //         // Send email
    //         Log::info('sendActionMail: Preparing to send email', [
    //             'to' => $emails,
    //             'subject_params' => [
    //                 'employeeCode' => $employeeCode,
    //                 'level' => $config['level'],
    //                 'pdfPath' => $pdfPath,
    //                 'count' => $count,
    //                 'view' => $config['view']
    //             ]
    //         ]);

    //         try {
    //             Mail::to($emails)->send(
    //                 new StakeholderAlertMail(
    //                     $employeeCode,
    //                     $config['level'],
    //                     $pdfPath,
    //                     $count,
    //                     $config['view']
    //                 )
    //             );

    //             Log::info('sendActionMail: Email sent successfully', [
    //                 'to' => $emails,
    //                 'employeeCode' => $employeeCode,
    //                 'level' => $config['level']
    //             ]);
    //         } catch (\Exception $e) {
    //             Log::error('sendActionMail: Email sending failed', [
    //                 'error' => $e->getMessage(),
    //                 'trace' => $e->getTraceAsString(),
    //                 'to' => $emails,
    //                 'employeeCode' => $employeeCode,
    //                 'level' => $config['level']
    //             ]);
    //             throw $e; // Re-throw to be caught by outer try-catch
    //         }

    //         // Log successful completion
    //         Log::info('sendActionMail: Method completed successfully', [
    //             'empId' => $empId,
    //             'employeeCode' => $employeeCode,
    //             'level' => $config['level'],
    //             'pdf_generated' => !is_null($pdfPath),
    //             'recipients_count' => count($emails),
    //             'timestamp' => now()->toDateTimeString()
    //         ]);
    //     } catch (\Exception $e) {
    //         Log::error('sendActionMail: Unexpected error', [
    //             'empId' => $empId,
    //             'error' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString(),
    //             'config' => $config
    //         ]);
    //         throw $e;
    //     }
    // }
    // private function notifyCustomer(string $phone, int $vocId): void
    // {
    //     $response = (new SendCustomerCareSms())
    //         ->to([$phone])
    //         ->template('cc3')
    //         ->send();

    //     DB::table('emp_voc_behaviour_tracker')
    //         ->where('voc_id', $vocId)
    //         ->update([
    //             'customer_notified' => 1,
    //             'updated_at' => now(),
    //         ]);
    // }

    // private function resolveRecipients(int $empId, array $roles): array
    // {
    //     $emails = [];

    //     // If agent role included, send to that specific employee
    //     if (in_array('agent', $roles)) {
    //         $agentEmail = Employee::where('id', $empId)->value('email');
    //         if ($agentEmail) {
    //             $emails[] = $agentEmail;
    //         }
    //     }

    //     // Other roles (l1, l2, hr)
    //     $otherRoles = array_diff($roles, ['agent']);

    //     if (!empty($otherRoles)) {
    //         $roleEmails = Employee::whereIn('role', $otherRoles)
    //             ->pluck('email')
    //             ->toArray();

    //         $emails = array_merge($emails, $roleEmails);
    //     }

    //     return array_unique(array_filter($emails));
    // }

    public function runSingleBehaviourFlow($surveyId, $responseId)
    {
        try {
            $survey = Survey::find($surveyId);

            if (!$survey) {
                Log::warning("Survey not found", ['survey_id' => $surveyId]);
                return;
            }

            $questions = $this->getNpsQuestion($surveyId);

            $npsQuestion = $questions->where('type', 'nps')->first();
            $textQuestion = $questions->where('type', 'text')->first();

            if (!$npsQuestion || !$textQuestion) {
                Log::warning("NPS or Text question not found", [
                    'survey_id' => $surveyId
                ]);
                return;
            }

            // fetch only 1 response
            $responses = $this->getSingleSurveyResponse(
                $survey,
                $npsQuestion->slug,
                $textQuestion->slug,
                $responseId
            );

            if ($responses->isEmpty()) {
                Log::warning("No response found", [
                    'survey_id' => $surveyId,
                    'response_id' => $responseId
                ]);
                return;
            }

            $response = $responses->first();

            $vocId = $this->generateVocFromResponses($response, $survey);

            if ($vocId) {
                $this->apiForCategorySingle($vocId);
            }

            Log::info("Single Behaviour Flow Completed", [
                'survey_id' => $surveyId,
                'response_id' => $responseId
            ]);
        } catch (\Exception $e) {
            Log::error("Single Behaviour Flow Failed", [
                'survey_id' => $surveyId,
                'response_id' => $responseId,
                'error' => $e->getMessage()
            ]);
        }
    }

    private function getSingleSurveyResponse($survey, $scoreSlug, $textSlug, $responseId)
    {
        $table = "survey_responses_" . $survey->id;

        if (!Schema::hasTable($table)) {
            return collect();
        }

        return DB::table($table)
            ->where('id', $responseId)
            ->whereNotNull($scoreSlug)
            ->where($scoreSlug, '<', 7)
            ->select(
                'id',
                $scoreSlug . ' as nps_score',
                'survey_response',
                $textSlug . ' as feedback_text',
                'created_at'
            )
            ->get();
    }

    private function getNpsQuestion($surveyId)
    {
        return DB::table('questions')
            ->where('survey_id', $surveyId)
            ->get();
    }

    private function generateVocFromResponses($response, $survey)
    {
        $nrTable = "survey_responses_nr_" . $survey->id;

        $metaTable = DB::table('metadata_fields')
            ->where('survey_id', $survey->id)
            ->first();

        $score = (int) $response->nps_score;

        if ($score > 6) {
            return null;
        }

        $nrId = $response->survey_response ?? null;
        $mobile = null;
        $cust_id = null;

        if (Schema::hasTable($nrTable) && $metaTable) {

            $phoneKeyIndex = null;

            for ($i = 1; $i <= 10; $i++) {
                $validationCol = "validation_" . $i;

                if (!empty($metaTable->$validationCol) && $metaTable->$validationCol == "phone") {
                    $phoneKeyIndex = $i;
                    break;
                }
            }

            $query = DB::table($nrTable);

            if ($nrId) {
                $query->where('id', $nrId);
            }

            $nr = $query->first();

            if ($nr) {
                $cust_id = $nr->id ?? null;

                if ($phoneKeyIndex) {
                    $nrPhoneColumn = "key_" . $phoneKeyIndex;
                    $mobile = $nr->$nrPhoneColumn ?? null;
                }
            }
        }


        DB::table('voc_alerts')->updateOrInsert(
            [
                'survey_id'   => $survey->id,
                'survey_res_id' => $response->id
            ],
            [
                'cust_id' => $cust_id,
                'cust_phone' => $mobile,
                'touchpoint' => $survey->name,
                'customer_verbatim' => $response->feedback_text ?? null,
                'response_date' => $response->created_at,
                'score' => $score,
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        $vocId = DB::table('voc_alerts')
            ->where('survey_id', $survey->id)
            ->where('survey_res_id', $response->id)
            ->value('id');

        return $vocId;
    }

    public function apiForCategorySingle($vocId)
    {
        $voc = DB::table('voc_alerts')
            ->select('id', 'customer_verbatim')
            ->where('id', $vocId)
            ->whereNull('category')
            ->whereNotNull('customer_verbatim')
            ->where('status', 0)
            ->first();

        if (!$voc) {
            return response()->json([
                'status' => 'SUCCESS',
                'message' => 'VOC already analyzed or not found',
            ]);
        }

        $payload = [
            'data' => [
                [
                    'id'     => $voc->id,
                    'remark' => trim((string) $voc->customer_verbatim),
                ]
            ],
        ];

        try {
            $response = Http::timeout(60)
                ->connectTimeout(10)
                ->retry(3, 2000)
                ->post('http://192.168.15.60:5000/analyze', $payload);


            if (!$response->successful()) {
                Log::error('VOC Analyze API Failed', [
                    'voc_id' => $vocId,
                    'response' => $response->body(),
                ]);

                return response()->json([
                    'status' => 'ERROR',
                    'message' => 'VOC Analyze API Failed',
                ]);
            }

            $results = $response->json();

            if (!empty($results[0])) {

                $result = $results[0];

                DB::table('voc_alerts')
                    ->where('id', $result['id'])
                    ->update([
                        'category'         => $result['category'],
                        'priority_level'   => $result['priority'],
                        'sentiment'        => $result['sentiment'],
                        'keyword'        => $result['keywords'],
                        'emotions'         => $result['emotion'],
                        'confidence_score' => $result['confidence_score'],
                        'recommendations'  => $result['recommendation'],
                        'observations'     => $result['observation'],
                        'updated_at'       => now(),
                    ]);
            }

            return response()->json([
                'status' => 'SUCCESS',
                'updated_records' => 1,
            ]);
        } catch (\Exception $e) {

            Log::error('VOC Analyze Exception', [
                'voc_id' => $vocId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'ERROR',
                'message' => $e->getMessage(),
            ]);
        }
    }



}
