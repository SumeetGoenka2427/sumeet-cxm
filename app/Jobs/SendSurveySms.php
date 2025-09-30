<?php

namespace App\Jobs;

use App\Models\OtherConfig;
use App\Models\SmsLog;
use App\Models\Survey;
use App\Models\TriggerLog;
use App\SMS\SendSurvey;
use App\SMS\ShortUrlConverter;
use GuzzleHttp\Client;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class SendSurveySms implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $survey;
    protected $tableName;
    public $timeout = 7200; // 2 hours

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($survey, $tableName)
    {
        $this->survey = $survey;
        $this->tableName = $tableName;
    }

    public function handle()
    {
        try {
            $table = $this->tableName;

            TriggerLog::where('slug', 'trigger-survey')->update(['status' => 1]);
            $clientName = OtherConfig::where('survey_id',  $this->survey)->value('name');

            // Log::info('SMS sending started for survey ' . $this->survey);
            $data = DB::table($table)->where('number', '!=', '')->where('tokken', '!=', '')->where('is_triggered', '0')->limit(1000)->get();

            // $data = DB::table($table)->where('is_triggered', '0')->limit(1000)->get();
            if (isset($data) && !empty($data)) {
                $sms = new SendSurvey();
                $shortUrlConverter = new ShortUrlConverter();

                $template = 'survey';

                foreach ($data as $row) {
                    $surveyLink = $this->generateSurveyLink($this->survey, $row->tokken);
                    $short_link = $shortUrlConverter->convertUrl($surveyLink);
                    if ($short_link) {
                        // Get the current date and time
                        // $response = $sms->clientName($clientName)->link($short_link)->template($template)->to([$row->key_1])->send();
                        $response = $sms->clientName($clientName)->link($short_link)->template($template)->to([$row->number])->send();
                        if ($response) {
                            // when trigger the sms then update the is_trigger value as 1
                            DB::table($table)->where('id', $row->id)->update(['is_triggered' => '1']);
                            // insert the log for SMS
                            SmsLog::updateOrInsert([
                                'message_id' => $response['data']['messageid'],
                                'response' => json_encode($response),
                                'survey_id' => $this->survey,
                                'customer_id' => (isset($row->id) && !empty($row->id) ? $row->id : null),
                                'phone_number' => $row->number,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
                Log::info('Process Completed, ' . count($data) . ' SMS Triggered.');
            } else {
                Log::info('No record found in survey trigger');
                echo "No record found in survey trigger";
            }
            TriggerLog::where('slug', 'trigger-survey')->update(['status' => 0]);
            echo "Process Completed, " . count($data) . " SMS Triggered.";
        } catch (\Exception $e) {
            Log::error('Exception occurred: ' . $e->getMessage());
            TriggerLog::where('slug', 'trigger-survey')->update(['status' => 2, "verdict" => $e->getMessage()]);
            echo "Process encountered.";
        }
    }

    private function generateSurveyLink($id, $key)
    {
        return route('start-survey', ['surveyId' => myHash($id)]) . '?token=' . $key;
    }
}
