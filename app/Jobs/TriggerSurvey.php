<?php

namespace App\Jobs;

use App\Http\Controllers\TableController;
use App\Models\Client;
use App\Models\ShortURL;
use App\Models\SmsLog;
use App\Models\Survey;
use App\Models\TriggerLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\User;
use App\SMS\SendSurvey;
use Illuminate\Support\Facades\Http;
use App\SMS\ShortUrlConverter;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TriggerSurvey implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $survey;
    public $timeout = 7200; // 2 hours

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($survey)
    {
        $this->survey = $survey;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $table = 'survey_nr_' . $this->survey;
            TriggerLog::where('slug', 'trigger-survey')->update(['status' => 1]);
            $clientId = Survey::where('id', $this->survey)->value('client_id');
            $clientName = Client::where('id', $clientId)->value('name');
            Log::info('SMS sending started for survey ' . $this->survey);
            $data = DB::table($table)->where('key_1', '!=', '')->where('response_id', '!=', '')->where('is_triggered', '0')->limit(1000)->get();
            if (isset($data) && !empty($data)) {
                $sms = new SendSurvey();
                $shortUrlConverter = new ShortUrlConverter();

                $template = 'survey';

                foreach ($data as $row) {
                    $surveyLink = $this->generateSurveyLink($this->survey, $row->response_id);

                    $short_link = $shortUrlConverter->convertUrl($surveyLink);
                    if ($short_link) {
                        // Get the current date and time
                        $response = $sms->clientName($clientName)->link($short_link)->template($template)->to([$row->key_1])->send();

                        Log::info(json_encode($response));
                        if ($response) {
                            // when trigger the sms then update the is_trigger value as 1
                            DB::table($table)->where('id', $row->id)->update(['is_triggered' => '1']);
                            // insert the log for SMS
                            SmsLog::updateOrInsert([
                                'message_id' => $response['data']['messageid'],
                                'response' => json_encode($response),
                                'survey_id' => $this->survey,
                                'customer_id' => (isset($row->customer_id) && !empty($row->customer_id) ? $row->customer_id : null),
                                'phone_number' => $row->key_1,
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

    private function generateSurveyLink($key, $id)
    {
        // return url('/survey/' . $id . '/begin?token=' . $key);
        return url('/survey/' . myHash($key) . '/begin?token=' . $id);
    }
}
