<?php

namespace App\Http\Controllers;

use App\Models\SurveyEntry;
use App\Models\SurveyResponse;
use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SurveyController extends Controller
{
    public function index()
    {
        return view('survey_pages.index');
    }

    public function startSurvey(Request $request)
    {
        $validated = $request->validate([
            'mobile' => 'required|string|max:15',
            'profile' => 'required|string',
            'purpose' => 'required|string',
        ]);

        $entry = SurveyEntry::create([
            'mobile' => $validated['mobile'],
            'profile' => $validated['profile'],
            'purpose' => $validated['purpose'],
        ]);

        $encodedId = base64_encode($entry->id);

        return redirect()->route('survey.rating', ['survey_entry_id' => $encodedId]);
    }

    public function showRatingPage($survey_entry_id)
    {
        return view('survey_pages.rating', ['survey_entry_id' => $survey_entry_id]);
    }

    public function saveRating(Request $request)
    {
        $decodedId = base64_decode($request->survey_entry_id);

        $response = SurveyResponse::where('survey_entry_id', $decodedId)->first();

        if ($response) {
            $response->update(['score' => $request->score]);
        } else {
            $response = SurveyResponse::create([
                'survey_entry_id' => $decodedId,
                'score' => $request->score
            ]);
        }

        return response()->json([
            'success' => true,
            'redirect_to' => route('survey.showCategoryPage', $request->survey_entry_id),
        ]);
    }

    public function showCategoryPage($survey_entry_id)
    {
        return view('survey_pages.category', ['survey_entry_id' => $survey_entry_id]);
    }

    public function storeCategory(Request $request)
    {
        $decodedId = base64_decode($request->survey_entry_id);
        $response = new SurveyResponse();
        $response->where('survey_entry_id', $decodedId)->update([
            'q_2_1' => $request->category_options,
            'q_2_2' => $request->store_options,
            'q_2_3' => $request->location_accessibility,
            'q_2_4' => $request->exterior_storefront,
            'q_2_5' => $request->service_options,
            'q_2_6' => $request->consultation_quality,
            'q_2_7' => $request->session_experience,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('survey.feedback', $request->survey_entry_id);
    }

    public function feedback($survey_entry_id)
    {
        return view('survey_pages.feedback', ['survey_entry_id' => $survey_entry_id]);
    }

    public function storeFeedback(Request $request)
    {
        $decodedId = base64_decode($request->survey_entry_id);
        $response = new SurveyResponse();
        $response->where('survey_entry_id', $decodedId)->update([
            'feedback' => $request->feedback,
        ]);

        return redirect()->route('survey.thankYou');
    }

    public function thankYou()
    {
        return view('survey_pages.thank-you');
    }

    /**
     * Show survey in iframe wrapper for responsive mobile/tablet experience
     */
    public function showIframeWrapper(Request $request, $surveyId = null)
    {
        // Get survey data (you can modify this based on your Survey model structure)
        $survey = [
            'id' => $surveyId ?? 1,
            'title' => 'Survey',
            'button_color' => '#007bff'
        ];

        // Build iframe source URL
        $iframeSrc = route('survey.preview') . '?' . http_build_query([
            'survey' => $survey['id'],
            'template' => $request->get('template', 'template-2')
        ]);

        return view('livewire.survey.iframe-wrapper', [
            'survey' => $survey,
            'iframeSrc' => $iframeSrc
        ]);
    }
}
