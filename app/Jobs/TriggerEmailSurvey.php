<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\MailjetTestMail;
use App\Mailers\MailjetMailer;
use App\Models\TriggerLog;
use App\Models\EmailLog;
use Illuminate\Support\Facades\DB;

class TriggerEmailSurvey implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $surveyId;
    public $timeout = 7200; // 2 hours

    public function __construct($surveyId)
    {
        $this->surveyId = $surveyId;
    }

    public function handle()
    {
        try {
            $table = 'survey_nr_' . $this->surveyId;
            TriggerLog::where('slug', 'trigger-survey-email')->update(['status' => 1]);

            Log::info('Email sending started for survey ' . $this->surveyId);

            $data = DB::table($table)
                ->where('key_1', '!=', '')
                ->where('is_triggered', '0')
                ->limit(1000)
                ->get();

            if ($data->isNotEmpty()) {
                $htmlView = 'email-templates.survey-link';
                foreach ($data as $row) {
                    $toEmail = $row->key_1;
                    $toName = 'Dear Customer';
                    $surveyLink = $this->generateSurveyLink($this->surveyId, $row->response_id);

                    $mailData = [
                        'subject' => "Survey Invitation",
                        'surveyLink' => $surveyLink,
                    ];

                    // Send email using MailjetMailer
                    $sent = MailjetMailer::sendEmail($toEmail, $toName, $mailData, $htmlView);

                    if ($sent) {
                        DB::table($table)->where('id', $row->id)->update(['is_triggered' => '1']);

                        EmailLog::create([
                            'survey_id' => $this->surveyId,
                            'email' => $row->key_1,
                            'response_id' => $row->response_id,
                            'status' => 'sent',
                            'created_at' => now(),
                        ]);
                    }
                }

                Log::info('Process Completed, ' . count($data) . ' Emails Sent.');
            } else {
                Log::info('No records found for email sending.');
            }

            TriggerLog::where('slug', 'trigger-survey-email')->update(['status' => 0]);
        } catch (\Exception $e) {
            Log::error('Exception occurred: ' . $e->getMessage());
            TriggerLog::where('slug', 'trigger-survey-email')->update(['status' => 2, 'verdict' => $e->getMessage()]);
        }
    }

    private function generateSurveyLink($surveyId, $responseId)
    {
        // return 'https://survey.example.com/survey/' . base64_encode($surveyId) . '/' . base64_encode($responseId);
        return 'https://democxm.qdegrees.com/survey/select-option';
    }
}
