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
use App\Models\AlertTemplate;
use App\Models\EmpVocBehaviourTracker;
use App\Models\MasterCategory;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use App\Models\VocAlert;
use App\Models\VocTicketConversation;
use Illuminate\Support\Str;

class DemoVocAlertController extends Controller
{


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
                $analyseApiResponse =   $this->apiForCategorySingle($vocId, $surveyId);

                if ($analyseApiResponse->getStatusCode() == 200) {

                    $data = $analyseApiResponse->getData(true);
                    if (($data['status'] ?? '') === 'SUCCESS') {
                        $this->assginTickets($vocId, $surveyId);
                    }
                }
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
        $custTable = "custom_fields_" . $survey->id;

        $metaTable = DB::table('metadata_fields')
            ->where('survey_id', $survey->id)
            ->first();

        $score = (int) $response->nps_score;

        if ($score > 6) {
            return null;
        }

        $nrId = $response->survey_response ?? null;

        $cust_id = null;
        $custmobile = null;
        $empId = null;

        if (Schema::hasTable($nrTable) && $metaTable) {

            $phoneKeyIndex = null;

            for ($i = 1; $i <= 10; $i++) {

                $validationCol = "validation_" . $i;

                if (
                    !empty($metaTable->$validationCol) &&
                    $metaTable->$validationCol == "phone"
                ) {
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

                    $custmobile = $nr->$nrPhoneColumn ?? null;
                }
            }
        }

        if (Schema::hasTable($custTable) && $metaTable) {

            $custQuery = DB::table($custTable);

            if ($nrId) {
                $custQuery->where('main_record_id', $nrId);
            }

            $custRow = $custQuery->first();

            $emailColumnIndex = null;

            for ($i = 1; $i <= 15; $i++) {

                $validationCol = "meta_validation_" . $i;
                if (
                    !empty($metaTable->$validationCol) &&
                    $metaTable->$validationCol == "email"
                ) {
                    $emailColumnIndex = $i;
                    break;
                }
            }

            if ($custRow && $emailColumnIndex) {

                $emailColumn = "cf" . $emailColumnIndex;

                $empId = $custRow->$emailColumn ?? null;
            }
        }

        DB::table('voc_alerts')->updateOrInsert(
            [
                'survey_id' => $survey->id,
                'survey_res_id' => $response->id
            ],
            [
                'emp_id' => $empId,
                'cust_id' => $cust_id,
                'cust_phone' => $custmobile,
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
    public function apiForCategorySingle($vocId, $surveyId)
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
                    'id'     => (string)$voc->id,
                    'comments' => trim((string) $voc->customer_verbatim),
                ]
            ],
        ];

        try {
            $response = Http::timeout(60)
                ->connectTimeout(10)
                ->retry(3, 2000)
                // ->post('http://192.168.15.60:5000/analyze', $payload);
                ->withHeaders([
                    'x-api-key' => 'my_secret_123',
                ])
                ->post('https://cxm-ai-analyser.qdegrees.com/generate', $payload);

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


            if (!empty($results['data'][0])) {

                $result = $results['data'][0];

                DB::table('voc_alerts')
                    ->where('id', $result['id'])
                    ->update([
                        'category'         => $result['category'],
                        'sub_category'         => $result['sub_category'],
                        'priority_level'   => $result['priority'],
                        'sentiment'        => $result['sentiment'],
                        'keyword'        => $result['keywords'],
                        'emotions'         => $result['emotion'],
                        'recommendations'  => $result['recommendations'],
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

    public function assginTickets($ovcId, $surveyId)
    {
        // DB::beginTransaction();

        try {
            $voc = VocAlert::where('id', $ovcId)
                ->where('status', 0)
                ->whereRaw('LOWER(sentiment) = LOWER(?)', ['negative'])
                ->first();
            if (!$voc) {
                Log::warning("No voc alert records found", [
                    'survey_id' => $ovcId,
                ]);
                return;
            }

            $categoryMap = MasterCategory::pluck('id', 'name')->toArray();

            $categoryId = $categoryMap[$voc->category] ?? null;
            if (!$categoryId) {
                return;
            }

            $rules = ActionPlanningRule::whereRaw("FIND_IN_SET(?, category_id)", [$categoryId])
                ->where('survey_id', $voc->survey_id)
                ->where('status', 1)
                ->get();
            if (!$rules) {
                return;
            }

            foreach ($rules as $rule) {

                Log::info('RULE START', [
                    'rule_id' => $rule->id,
                    'type' => $rule->rule_type
                ]);

                $this->processVocWithRule($voc, $rule, $surveyId);

                Log::info('RULE END', [
                    'rule_id' => $rule->id
                ]);
            }


            // DB::commit();
        } catch (\Exception $e) {
            // DB::rollBack();

            Log::error('Assign Tickets Failed', [
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
                'file'  => $e->getFile()
            ]);

            throw $e;
        }
    }

    private function processVocWithRule($voc, $rule, $surveyId)
    {
        $config = $rule->config;
        if (!$config) return;

        $priority      = $config['priority'] ?? [];
        $incidentCount = $config['incident_count'] ?? null;
        $groupByAgent = ($config['grouping'] ?? 'agent') === 'agent';
        $period        = $config['period'] ?? null;
        $replyOnly = (bool) ($config['reply_only'] ?? 0);
        $autoClose     = $config['auto_close'] ?? false;
        $notifications = $config['notifications'] ?? [];

        // ✅ Period filter


        // ✅ Priority rule
        if ($rule->rule_type == 'priority' && empty($config['incident_count'])) {
            // if (!empty($priority) && !in_array($voc->priority_level, $priority)) {
            //     return;
            // }

            $this->handleAssignment($voc, $rule, $notifications, $replyOnly, $autoClose);
        }

        if ($rule->rule_type == 'incident_count') {
            $days = match ($period) {
                'weekly' => 7,
                'monthly' => 30,
                'quarterly' => 90,
                default => 30,
            };

            $fromDate = Carbon::now()->subDays($days);

            if ($voc->created_at < $fromDate) return;
            $this->handleIncidentRule($voc, $incidentCount, $surveyId, $groupByAgent, $fromDate, $rule, $notifications, $autoClose);
        }
    }
    private function handleIncidentRule($voc, $incidentCount, $surveyId, $groupByAgent, $fromDate, $rule, $notifications, $autoClose)
    {
        if (!$incidentCount) return;

        $tempEscalatedUserId = null;
        $tempCustomerEmail = null;
        $total = 0;
        $monthYear = Carbon::now()->format('Y-m');
        $trackCount =
            DB::table('emp_voc_behaviour_tracker')
            ->where('emp_id', $voc->emp_id)
            ->where('month_year', $monthYear)
            ->count();
        $exists = DB::table('emp_voc_behaviour_tracker')
            ->where('voc_id', $voc->id)
            ->exists();

        if (!$exists) {

            DB::table('emp_voc_behaviour_tracker')->insert([
                'survey_id' => $surveyId,
                'action_planning_rule_id' => $rule->id,
                'emp_id' => $voc->emp_id,
                'voc_id' => $voc->id,
                'category' => $voc->category,
                'instance_count' => $trackCount + 1,
                'action_level' => 'FEEDBACK',
                'action_status' => $autoClose ? 'CLOSED' : 'OPEN',
                'status' => $autoClose ? 'COMPLETED' : 'PENDING',
                'month_year' => $monthYear,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if ($groupByAgent) {

            $total = DB::table('emp_voc_behaviour_tracker')
                ->where('emp_id', $voc->emp_id)
                ->where('month_year', $monthYear)
                ->count();
        } else {

            $total = DB::table('emp_voc_behaviour_tracker')
                ->where('category', $voc->category)
                ->where('month_year', $monthYear)
                ->count();
        }



        $isIncidentTriggered = ($total == (int) $incidentCount);
        if (!$isIncidentTriggered) {

            Log::info('Incident not triggered', [
                'rule_id' => $rule->id,
                'total' => $total,
                'incident_count' => $incidentCount,
                'details'   => [$total, $incidentCount, $isIncidentTriggered]
            ]);

            return;
        }

        $escalationData = $this->handleEscalation($voc, $total, $surveyId, $rule);

        if ($escalationData) {
            $tempEscalatedUserId = $escalationData['assignee_id'];
            $tempCustomerEmail = $escalationData['customer_email'];
        }

        $this->handleAssignment(
            $voc,
            $rule,
            $notifications,
            false,
            $autoClose,
            true,
            $tempEscalatedUserId,
            $tempCustomerEmail
        );

        if (
            (bool) ($notifications['customer_auto_reply'] ?? false)
            && !empty($voc->cust_phone)
        ) {
            $this->notifyCustomer($voc->cust_phone, $voc->id, $rule);
        }
    }
    private function handleAssignment(
        $voc,
        $rule,
        $notifications,
        $replyOnly,
        $autoClose,
        $isIncidentTriggered = false,
        $tempEscalatedUserId = null,
        $tempCustomerEmail = null
    ) {
        // // handle auto reply only scenario
        // if ($replyOnly) {

        //     if ((bool) ($notifications['customer_auto_reply'] ?? false) && !empty($voc->cust_phone)) {
        //         $this->notifyCustomer($voc->cust_phone, $voc->id, $rule);
        //     }

        if ($autoClose) {

            DB::table('voc_alerts')
                ->where('id', $voc->id)
                ->update([
                    'is_auto' => 1,
                    'updated_at' => now(),
                ]);
        }
        //else {
        //     DB::table('voc_alerts')
        //         ->where('id', $voc->id)
        //         ->update([
        //             'status' => 1,
        //             'updated_at' => now(),
        //         ]);
        // }

        //     return;
        // }

        // handle already assigned tickets
        if (
            !$isIncidentTriggered &&
            TicketAssignment::where('ticket_id', $voc->id)->exists()
        ) {
            return;
        }
        $categoryId = MasterCategory::where('name', $voc->category)->value('id');
        if (!$categoryId) return;

        $team = Team::with('members.user')->where('survey_id', $voc->survey_id)
            ->whereRaw("FIND_IN_SET(?, category)", [$categoryId])
            ->first();

        if (!$team || $team->members->isEmpty()) return;

        $systemUser = User::find(1);
        $insertData = [];

        foreach ($team->members as $member) {

            if (!$member->user) continue;

            if ($isIncidentTriggered && $tempEscalatedUserId) {
                if ($member->user->id != $tempEscalatedUserId) {
                    continue;
                }
            }

            $assignee = $member->user;
            $insertData[] = [
                'ticket_id' => $voc->id,
                'user_id'   => $assignee->id,
                'team_id'   => $team->id,
                'created_at' => now()
            ];

            if (!$autoClose) {
                VocTicketConversation::create([
                    'ticket_id' => $voc->id,
                    'sender_type' => 'SYSTEM',
                    'message_type' => 'SYSTEM',
                    'sender_id' => $systemUser?->id,
                    'sender_name' => $systemUser?->name,
                    'message' => "Ticket assigned to {$assignee->name}",
                    'is_internal' => 0,
                    'is_customer_visible' => 1,
                ]);
            }
            $this->sendAssignmentNotification(
                $rule,
                $assignee,
                $voc,
                $isIncidentTriggered,
                $tempCustomerEmail
            );
        }

        if ((bool) ($notifications['customer_initiation'] ?? false) && !empty($voc->cust_phone)) {
            Log::info('notifyCustomer', [
                'voc' => $voc
            ]);


            $this->notifyCustomer($voc->cust_phone, $voc->id, $rule);
        }

        TicketAssignment::insertOrIgnore($insertData);
        $voc->update([
            'status' => $autoClose ? 3 : 1
        ]);
    }

    private function sendAssignmentNotification($rule, $user, $ticket, $isIncident = false, $agentEmail = null)
    {
        try {

            $notifications = $rule->config['notifications'] ?? [];

            if (empty($notifications['support_initiation'])) return;

            $templateId = $notifications['support_initiation_template'] ?? null;
            if (!$templateId) return;
            if ($isIncident && empty($agentEmail)) {
                $agentEmail = $this->getCustomerEmail($ticket);
            }
            $template = AlertTemplate::find($templateId);
            if (!$template) return;

            if (empty($user->email)) return;

            $content = $template->content;

            $agentName = explode('@', $agentEmail)[0];

            $agentName = str_replace(['.', '_', '-'], ' ', $agentName);

            $agentName = ucwords($agentName);

            $content = str_replace('[Agent Name]', $agentName, $content);
            $content = str_replace('[Your Name]', 'Qdegrees', $content);


            // ✅ SAME SUBJECT
            $subject = $template->name;

            // ✅ incident case me hi customer email nikalo


            Mail::html($content, function ($mail) use ($user, $subject, $agentEmail) {

                $mail->to($user->email);

                // ✅ sirf incident me customer add hoga
                if ($agentEmail) {
                    $mail->cc([$agentEmail]);
                }

                $mail->subject($subject);
            });
            $this->saveNotificationLog(
                $ticket,
                $rule,
                'email',
                "support",
                $template->id,
                $template->name,
                $user->name,
                $user->email,
                $agentEmail,
                null,
                $subject,
                $content,
                'sent'
            );
        } catch (\Exception $e) {
            Log::error('Assignment notification failed', [
                'error' => $e->getMessage()
            ]);
        }
    }

    private function handleEscalation($voc, $total, $surveyId, $rule)
    {
        $categoryId = MasterCategory::where('name', $voc->category)->value('id');

        if (!$categoryId) {
            return null;
        }

        $team = Team::with('members')
            ->whereRaw("FIND_IN_SET(?, category)", [$categoryId])
            ->where('survey_id', $voc->survey_id)
            ->first();

        if (!$team || $team->members->isEmpty()) {
            return null;
        }

        $teamUserIds = $team->members->pluck('user_id')->toArray();

        $assignedTrackers = DB::table('emp_voc_behaviour_tracker')
            ->where('survey_id', $surveyId)
            ->where('emp_id', $voc->emp_id)
            ->whereNotNull('assigned_to')
            ->where('assigned_to', '!=', '')
            ->pluck('assigned_to')
            ->toArray();

        $assignedIds = [];

        foreach ($assignedTrackers as $assignedTo) {

            $ids = explode(',', $assignedTo);

            $assignedIds = array_merge($assignedIds, $ids);
        }

        $assignedIds = array_unique($assignedIds);

        $remaining = array_values(array_diff($teamUserIds, $assignedIds));

        if (!empty($remaining)) {

            $nextUserId = $remaining[0];

            $assignedIds[] = $nextUserId;
        } else {

            $nextUserId = $teamUserIds[0];

            $assignedIds = [$nextUserId];
        }

        DB::table('emp_voc_behaviour_tracker')
            ->where('voc_id', $voc->id)
            ->update([
                'assigned_to' => implode(',', $assignedIds),
                'updated_at' => now()
            ]);

        return [
            'assignee_id' => $nextUserId,
            'customer_email' => $this->getCustomerEmail($voc)
        ];
    }
    private function getCustomerEmail($voc)
    {
        $custTable = "custom_fields_" . $voc->survey_id;

        $meta = DB::table('metadata_fields')
            ->where('survey_id', $voc->survey_id)
            ->first();

        if (!$meta || !Schema::hasTable($custTable)) {
            return null;
        }

        $columnIndex = null;

        for ($i = 1; $i <= 15; $i++) {
            if (($meta->{"meta_validation_$i"} ?? null) == 'email') {
                $columnIndex = $i;
                break;
            }
        }

        if (!$columnIndex) return null;

        $cfColumn = "cf$columnIndex";

        $user = DB::table($custTable)
            ->where($cfColumn, $voc->emp_id)
            ->first();
        return $user->$cfColumn ?? null;
    }

    private function notifyCustomer(string $phone, int $vocId, $rule): void
    {
        $templateId = $rule->config['notifications']['customer_initiation_template'] ?? null;
        if (!$templateId) {
            return;
        }

        $voc = VocAlert::find($vocId);
        $template = AlertTemplate::find($templateId);

        $response = (new SendCustomerCareSms())
            ->to([$phone])
            ->template($templateId)
            ->send();

        DB::table('emp_voc_behaviour_tracker')
            ->where('voc_id', $vocId)
            ->where('customer_notified', 0)
            ->update([
                'customer_notified' => 1,
                'updated_at' => now(),
            ]);
        $this->saveNotificationLog(
            $voc,
            $rule,
            'sms',
            'customer',
            $templateId,
            $template?->name,
            null,
            null,
            null,
            $phone,
            null,
            $template?->content,
            'sent',
            $response
        );
        Log::info('CUSTOMER NOTIFIED', [
            'voc_id' => $vocId,
            'rule_id' => $rule->id,
            'template_id' => $templateId,
            'response' => $response
        ]);
    }
    private function saveNotificationLog(
        $voc,
        $rule,
        $type,
        $recipientType,
        $templateId = null,
        $templateName = null,
        $recipientName = null,
        $recipientEmail = null,
        $ccMail = null,
        $recipientPhone = null,
        $subject = null,
        $message = null,
        $status = 'sent',
        $responseData = null,
        $errorMessage = null
    ) {
        DB::table('voc_notification_logs')->insert([
            'survey_id' => $voc->survey_id,
            'voc_id' => $voc->id,
            'action_planning_rule_id' => $rule->id ?? null,

            'notification_type' => $type,
            'recipient_type' => $recipientType,

            'template_id' => $templateId,
            'template_name' => $templateName,

            'channel' => strtoupper($type),

            'recipient_name' => $recipientName,
            'recipient_email' => $recipientEmail,
            'cc_mail' => $ccMail,
            'recipient_phone' => $recipientPhone,

            'subject' => $subject,
            'message' => $message,

            'status' => $status,

            'response_data' => $responseData
                ? json_encode($responseData)
                : null,

            'error_message' => $errorMessage,

            'sent_by' => Auth::id(),

            'sent_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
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


}
