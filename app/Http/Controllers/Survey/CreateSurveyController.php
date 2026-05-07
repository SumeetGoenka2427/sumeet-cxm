<?php

namespace App\Http\Controllers\Survey;

use App\Http\Controllers\Controller;
use App\Mail\SurveyLinkMail;
use App\Models\Survey;
use App\SMS\SendSurvey;
use App\SMS\ShortUrlConverter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CreateSurveyController extends Controller
{
    public function index($surveyId)
    {
        $surveyId = base64_decode($surveyId);
        return view('survey.create', compact('surveyId'));
    }

    public function surveyTheming($surveyId)
    {
        $surveyId = base64_decode($surveyId);
        return view('survey.theme', compact('surveyId'));
    }

    public function surveyBehavior($surveyId)
    {
        $surveyId = base64_decode($surveyId);
        return view('survey.behavior', compact('surveyId'));
    }

    public function surveyList()
    {
        return view('survey.list');
    }
    public function surveyTemplates()
    {
        return view('survey.templates');
    }
    public function surveyLanding($surveyId)
    {
        $surveyId = base64_decode($surveyId);
        return view('survey.landing', compact('surveyId'));
    }
    public function preview($surveyId)
    {
        $surveyId = base64_decode($surveyId);
        return view('survey.preview', compact('surveyId'));
    }
    public function startSurvey(Request $request, $surveyId)
    {
        $surveyId = base64_decode($surveyId);
        $surveyResponse = base64_decode($request->nrId);
        return view('survey.start-survey', compact('surveyId', 'surveyResponse'));
    }
    public function addLogic($surveyId)
    {
        $surveyId = base64_decode($surveyId);
        return view('survey.add-logic', compact('surveyId'));
    }
    public function language($surveyId)
    {
        $surveyId = base64_decode($surveyId);
        return view('survey.language', compact('surveyId'));
    }
    public function otherConfig($surveyId)
    {
        $surveyId = base64_decode($surveyId);
        return view('survey.other-config', compact('surveyId'));
    }
    public function surveyType($surveyId)
    {
        $surveyId = base64_decode($surveyId);
        return view('survey.survey-type', compact('surveyId'));
    }
    public function surveyMetadata($surveyId)
    {
        $surveyId = base64_decode($surveyId);
        return view('survey.survey-metadata', compact('surveyId'));
    }
    public function surveyTemplatesCategory()
    {
        return view('survey.survey-template-category');
    }
    public function surveyAddTemplates($category_id)
    {
        $category_id = base64_decode($category_id);
        return view('survey.survey-add-template', compact('category_id'));
    }
    public function surveyAi()
    {
        return view('survey.survey-ai');
    }
    public function surveyAiChat()
    {
        return view('survey.ai-chat');
    }
    public function surveyDefination($surveyId)
    {
        $surveyId = base64_decode($surveyId);
        return view('survey.survey-defination', compact('surveyId'));
    }
    public function landingPage()
    {
        return view('survey.landing-page');
    }
    public function aiAnalysis()
    {
        return view('survey.ai-analysis');
    }
    public function surveyQrCode($surveyId)
    {
        $surveyId = base64_decode($surveyId);
        return view('survey.survey-qr-code', compact('surveyId'));
    }
    public function cxDashboard()
    {
        return view('survey.cx-dashboard');
    }
    public function sendEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        Mail::to($request->email)->send(
            new SurveyLinkMail(route('cx-survey'))
        );

        return response()->json(['message' => 'Email sent']);
    }

    public function sendSms(Request $request)
    {
        try {

            $request->validate([
                'phone' => 'required|digits:10'
            ]);

            $number = $request->phone;

            $clientName = 'QDegrees';
            $template   = 'survey';

            $surveyLink = route('cx-survey');

            $sms = new SendSurvey();
            $shortUrlConverter = new ShortUrlConverter();

            $shortLink = $shortUrlConverter->convertUrl($surveyLink);

            if (!$shortLink) {
                return response()->json([
                    'success' => false,
                    'message' => 'Short URL generation failed'
                ], 500);
            }

            $response = $sms
                ->clientName($clientName)
                ->link($shortLink)
                ->template($template)
                ->to([$number])
                ->send();

            if ($response) {
                return response()->json([
                    'success' => true,
                    'message' => 'SMS sent successfully'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'SMS failed'
            ], 500);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Exception occurred'
            ], 500);
        }
    }
}
