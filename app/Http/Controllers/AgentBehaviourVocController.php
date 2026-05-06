<?php

namespace App\Http\Controllers;

use App\Mail\StakeholderAlertMail;
use App\Models\ActionPlanningRule;
use App\Models\AlertTemplate;
use App\Models\Employee;
use App\Models\EscalationCcRecipient;
use App\Models\EscalationLevel;
use App\Models\MasterCategory;
use App\Models\Survey;
use App\Models\Team;
use App\Models\TicketAssignment;
use App\Models\VocAlert;
use App\Models\VocTicketConversation;
use App\Models\VocTracker;
use App\SMS\SendCustomerCareSms;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\User;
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
            ->where('status', 0)
            ->get();

        if ($vocs->isEmpty()) {
            return response()->json([
                'status' => 'SUCCESS',
                'message' => 'No VOCs pending for analysis',
            ]);
        }

        $totalProcessed = 0;

        $vocs->chunk(5)->each(function ($chunk) use (&$totalProcessed) {

            $payload = [
                'data' => $chunk->map(function ($voc) {
                    return [
                        'id'     => (string)$voc->id,
                        'comments' => trim((string) $voc->customer_verbatim),
                    ];
                })->values()->toArray(),
            ];

            try {
                $response = Http::timeout(60)
                    ->connectTimeout(10)
                    ->retry(3, 2000)
                    // ->post('http://192.168.15.60:5000/analyze', $payload);
                    // http://cxmaiapis.qdegrees.com:8000/analyze
                    ->withHeaders([
                        'x-api-key' => 'my_secret_123',
                    ])
                    ->post('http://192.168.15.52:8000/generate', $payload);
                if (!$response->successful()) {
                    Log::error('VOC Analyze API Failed', [
                        'response' => $response->body(),
                    ]);
                    return; // skip this chunk, continue next
                }

                $results = $response->json();

                foreach ($results as $result) {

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

                    $totalProcessed++;
                }
            } catch (\Exception $e) {
                Log::error('VOC Analyze Exception', [
                    'error' => $e->getMessage(),
                ]);
            }
        });

        return response()->json([
            'status' => 'SUCCESS',
            'updated_records' => $totalProcessed,
        ]);
    }

    public function runDailyBehaviourFlow()
    {
        try {
            Log::info('Behaviour Flow Started');

            $surveys = $this->getRuleSurveys();
            Log::info('Surveys fetched for rule', [
                'survey_count' => count($surveys)
            ]);

            foreach ($surveys as $survey) {

                Log::info('Processing Survey', ['survey_id' => $survey->id]);

                $npsQuestions = $this->getNpsQuestion($survey->id);
                if (!$npsQuestions) {

                    Log::warning('NPS Questions not found', [
                        'survey_id' => $survey->id
                    ]);

                    continue;
                }
                $npsQuestion = $npsQuestions->where('type', 'nps')->first();
                $textQuestion = $npsQuestions->where('type', 'text')->first();
                if ($npsQuestion && $textQuestion) {

                    $responses = $this->getSurveyResponses($survey, $npsQuestion->slug, $textQuestion->slug);
                    Log::info('Responses fetched', [
                        'survey_id' => $survey->id,
                        'response_count' => count($responses)
                    ]);

                    $tmp = $this->generateVocFromResponses($responses, $survey);
                }

                Log::info('VOC Generated', [
                    'survey_id' => $survey->id,
                ]);
            }

            Log::info('Behaviour Flow Completed');

            return response()->json([
                'status' => 'SUCCESS',
                'message' => 'Agent Behaviour VOC flow executed successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Behaviour Flow Failed', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
            dd($e);
            return response()->json([
                'status' => 'ERROR',
                'message' => $e->getMessage()
            ]);
        }
    }

    private function getRuleSurveys()
    {
        return Survey::where('is_published', '1')
            ->get();
    }
    private function getNpsQuestion($surveyId)
    {
        return DB::table('questions')
            ->where('survey_id', $surveyId)
            ->get();
    }
    private function getSurveyResponses($survey, $scoreSlug, $textSlug = null)
    {
        $table = "survey_responses_" . $survey->id;

        if (!Schema::hasTable($table)) {
            return collect();
        }

        $query = DB::table($table)
            ->where($scoreSlug, '<', 7)
            ->select('id', $scoreSlug . ' as nps_score', 'survey_response', 'created_at');

        if ($textSlug) {
            $query->addSelect($textSlug . ' as feedback_text');
        }

        return $query->whereNotNull($scoreSlug)->get();
    }


    // OLD LOGIC WITHOUT NUMBER FROM NR TABLE
    // private function generateVocFromResponses($responses, $survey)
    // {
    //     $nrTable = "survey_responses_nr_" . $survey->id;
    //     $metaTable = DB::table('metadata_fields')->where('survey_id', $survey->id)->first();

    //     dump($metaTable);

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
    //                 $query->where('id', $token);
    //             }

    //             $nr = $query->first();

    //             dd(                $nr);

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
    //                 'score' => $score,
    //                 'created_at' => now(),
    //                 'updated_at' => now()
    //             ]
    //         );
    //     }
    // }

    // NEW ADDED NUMBER FROM NR TABLE LOGIC
    private function generateVocFromResponses($responses, $survey)
    {
        $nrTable = "survey_responses_nr_" . $survey->id;

        $metaTable = DB::table('metadata_fields')
            ->where('survey_id', $survey->id)
            ->first();

        foreach ($responses as $response) {

            $score = (int) $response->nps_score;

            if ($score > 6) {
                continue;
            }

            $nrId = $response->survey_response ?? null;
            $mobile = null;
            $cust_id = null;

            if (Schema::hasTable($nrTable) && $metaTable) {

                // find which validation column has "phone"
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
                    $query->where('id', $nrId); // OR where('id', $token) based on your logic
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
                    'cust_id' => $cust_id,
                    'response_date' => $response->created_at
                ],
                [
                    'cust_phone' => $mobile,
                    'survey_id' => $survey->id,
                    'touchpoint' => $survey->name,
                    'customer_verbatim' => $response->feedback_text ?? null,
                    'response_date' => $response->created_at,
                    'score' => $score,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }
    }




    public function assginTickets()
    {
        DB::beginTransaction();

        try {

            $vocs = VocAlert::where('status', 0)->where('sentiment', 'Negative')->get();
            $categoryMap = MasterCategory::pluck('id', 'name')->toArray();

            foreach ($vocs as $voc) {

                $categoryId = $categoryMap[$voc->category] ?? null;
                if (!$categoryId) continue;
                $rule = ActionPlanningRule::whereRaw("FIND_IN_SET(?, category_id)", [$categoryId])->where('survey_id', $voc->survey_id)
                    ->where('status', 1)
                    ->first();

                if (!$rule) continue;

                // ✅ Step 3: Process rule
                $this->processVocWithRule($voc, $rule);
            }

            DB::commit();
        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Assign Tickets Failed', [
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
                'file'  => $e->getFile()
            ]);

            throw $e;
        }
    }
    private function processVocWithRule($voc, $rule)
    {
        $config = $rule->config;
        if (!$config) return;

        $priority      = $config['priority'] ?? [];
        $incidentCount = $config['incident_count'] ?? null;
        $groupByAgent  = $config['group_by_agent'] ?? true;
        $period        = $config['period'] ?? null;
        $replyOnly = (bool) ($config['reply_only'] ?? 0);
        $autoClose     = $config['auto_close'] ?? false;
        $notifications = $config['notifications'] ?? [];

        // ✅ Period filter
        $days = match ($period) {
            'weekly' => 7,
            'monthly' => 30,
            'quarterly' => 90,
            default => 30,
        };

        $fromDate = Carbon::now()->subDays($days);

        if ($voc->created_at < $fromDate) return;

        // ✅ Priority rule
        if ($rule->rule_type == 'priority') {
            // if (!empty($priority) && !in_array($voc->priority_level, $priority)) {
            //     return;
            // }

            $this->handleAssignment($voc, $rule, $notifications, $replyOnly, $autoClose);
        }

        // ✅ Incident rule
        if ($rule->rule_type == 'incident_count') {

            $this->handleIncidentRule($voc, $incidentCount, $groupByAgent, $fromDate, $rule, $notifications, $autoClose);
        }
    }
    private function handleIncidentRule($voc, $incidentCount, $groupByAgent, $fromDate, $rule, $notifications, $autoClose)
    {
        if (!$incidentCount) return;

        $monthYear = Carbon::now()->format('Y-m');

        // ✅ progressive count
        if ($groupByAgent) {
            $total = DB::table('emp_voc_behaviour_tracker')
                ->where('emp_id', $voc->emp_id)
                ->where('month_year', $monthYear)
                ->count() + 1;
        } else {
            $total = DB::table('emp_voc_behaviour_tracker')
                ->where('category', $voc->category)
                ->where('month_year', $monthYear)
                ->count() + 1;
        }

        if ($total < $incidentCount) return;

        // ✅ insert tracker
        DB::table('emp_voc_behaviour_tracker')->insertOrIgnore([
            'emp_id' => $voc->emp_id,
            'voc_id' => $voc->id,
            'category' => $voc->category,
            'instance_count' => $total,
            'action_level' => 'FEEDBACK',
            'action_status' => $autoClose ? 'CLOSED' : 'OPEN',
            'status' => $autoClose ? 'COMPLETED' : 'PENDING',
            'month_year' => $monthYear,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->handleEscalation($voc, $total);

        // ✅ assignment
        $this->handleAssignment($voc, $rule, $notifications, false, $autoClose);

        // ✅ optional SMS
        if ((bool) ($notifications['customer_auto_reply'] ?? false) && !empty($voc->cust_phone)) {
            $this->notifyCustomer($voc->cust_phone, $voc->id);
        }
    }
    private function handleEscalation($voc, $total)
    {
        $categoryId = MasterCategory::where('name', $voc->category)->value('id');
        if (!$categoryId) return;

        $team = Team::whereRaw("FIND_IN_SET(?, category)", [$categoryId])->where('survey_id', $voc->survey_id)->first();
        if (!$team) return;

        // ✅ match level with count
        $level = DB::table('escalation_levels')
            ->where('team_id', $team->id)
            ->where('level_number', $total)
            ->where('status', 1)
            ->first();

        if (!$level) return;

        $tracker = DB::table('emp_voc_behaviour_tracker')
            ->where('voc_id', $voc->id)
            ->first();

        if (!$tracker) return;

        if ($tracker->stakeholder_notified == 1) return;

        $createdAt = Carbon::parse($tracker->created_at);
        $tatEnd = $createdAt->addHours($level->tat_hours);

        if (now()->lt($tatEnd)) return;

        $this->sendEscalationMail($voc, $level);

        DB::table('emp_voc_behaviour_tracker')
            ->where('voc_id', $voc->id)
            ->update([
                'stakeholder_notified' => 1,
                'updated_at' => now(),
            ]);
    }
    private function sendEscalationMail($voc, $level)
    {
        $user = Employee::find($level->escalate_to);
        if (!$user || !$user->email) return;

        $ccEmails = DB::table('escalation_cc_recipients')
            ->where('escalation_level_id', $level->id)
            ->pluck('email')
            ->toArray();

        $template = null;
        if ($level->email_template) {
            $template = AlertTemplate::find($level->email_template);
        }

        $content = $template->content ?? "Escalation triggered.";
        $subject = $template->name ?? "Escalation Alert";

        $content = str_replace('[TicketID]', $voc->id, $content);
        $content = str_replace('[Category]', $voc->category, $content);

        Mail::html($content, function ($mail) use ($user, $subject, $ccEmails) {
            $mail->to($user->email)
                ->cc($ccEmails)
                ->subject($subject);
        });
    }
    private function handleAssignment($voc, $rule, $notifications, $replyOnly, $autoClose)
    {
        if ($replyOnly) {

            if ((bool) ($notifications['customer_auto_reply'] ?? false) && !empty($voc->cust_phone)) {
                $this->notifyCustomer($voc->cust_phone, $voc->id);
            }

            if ($autoClose) {

                DB::table('voc_alerts')
                    ->where('id', $voc->id)
                    ->update([
                        'status' => 3,
                        'is_auto' => 1,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('voc_alerts')
                    ->where('id', $voc->id)
                    ->update([
                        'status' => 1,
                        'updated_at' => now(),
                    ]);
            }

            return;
        }
        if (TicketAssignment::where('ticket_id', $voc->id)->exists()) {
            return;
        }

        $categoryId = MasterCategory::where('name', $voc->category)->value('id');
        if (!$categoryId) return;

        $team = Team::with('members.user')->where('survey_id', $voc->survey_id)
            ->whereRaw("FIND_IN_SET(?, category)", [$categoryId])
            ->first();

        if (!$team || $team->members->isEmpty()) return;

        $systemUser = User::find(2);
        $insertData = [];

        foreach ($team->members as $member) {

            if (!$member->user) continue;

            $assignee = $member->user;

            $insertData[] = [
                'ticket_id' => $voc->id,
                'user_id'   => $assignee->id,
                'team_id'   => $team->id,
                'created_at' => now()
            ];

            // ✅ log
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

            $this->sendAssignmentNotification($rule, $assignee, $voc);
        }

        TicketAssignment::insertOrIgnore($insertData);
        $voc->update([
            'status' => 1
        ]);
    }

    private function sendAssignmentNotification($rule, $user, $ticket)
    {
        try {

            $notifications = $rule->config['notifications'] ?? [];

            if (empty($notifications['support_initiation'])) {
                return;
            }

            $templateId = $notifications['support_initiation_template'] ?? null;

            if (!$templateId) {
                return;
            }

            $template = AlertTemplate::find($templateId);

            if (!$template) {
                Log::error('Alert template not found', [
                    'template_id' => $templateId
                ]);
                return;
            }

            if (empty($user->email)) {
                Log::error('Assigned user email missing', [
                    'user_id' => $user->id
                ]);
                return;
            }

            $content = $template->content;

            $content = str_replace('[Name]', $user->name, $content);
            $content = str_replace('[TicketID]', $ticket->id, $content);
            $content = str_replace('[Category]', $ticket->category, $content);
            $content = str_replace('[Priority]', $ticket->priority_level, $content);

            $subject = $template->name . " - Ticket #" . $ticket->id;

            Mail::html($content, function ($mail) use ($user, $subject) {
                $mail->to($user->email)
                    ->subject($subject);
            });

            Log::info('Assignment notification sent', [
                'ticket_id' => $ticket->id,
                'user_id' => $user->id
            ]);
        } catch (\Exception $e) {

            Log::error('Assignment notification failed', [
                'error' => $e->getMessage(),
                'ticket_id' => $ticket->id ?? null,
                'user_id' => $user->id ?? null
            ]);
        }
    }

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
            ->where('customer_notified', 0)
            ->update([
                'customer_notified' => 1,
                'updated_at' => now(),
            ]);
    }
}
