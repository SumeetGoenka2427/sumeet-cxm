<?php

namespace App\Http\Controllers;

use App\Models\SmsLog;
use App\SMS\SendSurvey;
use App\SMS\ShortUrlConverter;
use Illuminate\Support\Facades\Log;

class DemoSurveyController extends Controller
{
    public function demoSurvey()
    {
        return view('demo-survey.index');
    }

    public function handleSample($number)
    {
        try {
            $clientName = 'QDegrees';
            $template   = 'survey';

            $surveyLink = url('/csat-demo-survey');

            $sms = new SendSurvey();
            $shortUrlConverter = new ShortUrlConverter();

            $shortLink = $shortUrlConverter->convertUrl($surveyLink);

            if (!$shortLink) {
                Log::error('Short URL generation failed');
                echo "Short URL generation failed";
                return;
            }
            // foreach ($numbers as $number) {
            $response = $sms
                ->clientName($clientName)
                ->link($shortLink)
                ->template($template)
                ->to([$number])
                ->send();

            if ($response) {
                SmsLog::create([
                    'message_id'   => $response['data']['messageid'] ?? null,
                    'response'     => json_encode($response),
                    'survey_id'    => null,
                    'customer_id'  => null,
                    'phone_number' => $number,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);

                Log::info("SMS sent to {$number}");
            } else {
                Log::warning("SMS failed for {$number}");
            }
            // }

            echo "Sample SMS process completed.";
        } catch (\Exception $e) {
            Log::error('Sample SMS exception: ' . $e->getMessage());
            echo "Sample SMS process failed.";
        }
    }
}
