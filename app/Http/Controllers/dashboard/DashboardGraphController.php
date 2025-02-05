<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use Illuminate\Http\Request;

class DashboardGraphController extends Controller
{
    public function getWordCloudData(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'survey_id' => 'required|integer',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'SERVICECENTRE' => 'nullable|string',
        ]);

        $surveyId = $request->survey_id;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // List of stop words to ignore
        $stopWords = [
            'the',
            'is',
            'and',
            'a',
            'an',
            'of',
            'to',
            'it',
            'in',
            'on',
            'with',
            'was',
            'were',
            'for',
            'if',
            'why',
            'how',
            'what',
            'this',
            'that',
            'there',
            'then',
            'at',
            'as',
            'by',
            'from',
            'or',
            'so',
            'but',
            'are',
            'am',
            'be',
            'been',
            'do',
            'did',
            'does'
        ];

        // Fetch the surveys
        $surveys = Survey::where('is_published', '1')
            ->whereIn('id', [1, 4, 5, 6, 7, 8])
            ->select('id', 'survey_name')
            ->get();

        $wordCloudData = [];

        foreach ($surveys as $survey) {
            $currentSurveyId = $survey->id;

            // Fetch the question slugs
            $npsSlug = SurveyQuestion::where('survey_id', $currentSurveyId)
                ->whereIn('question_type', ['NPS_2', 'NPS_1'])
                ->value('question_slug');

            $feedbackSlug = SurveyQuestion::where('survey_id', $currentSurveyId)
                ->where('question_type', 'CUS_6')
                ->value('question_slug');

            // Function to filter and process feedback data
            $processFeedback = function ($feedback) use ($stopWords) {
                $words = preg_split('/\s+/', strtolower($feedback)); // Split into words and lowercase
                $filteredWords = array_filter($words, function ($word) use ($stopWords) {
                    return !in_array($word, $stopWords) && strlen($word) > 1; // Remove stop words and single characters
                });
                return implode(' ', $filteredWords); // Rejoin filtered words
            };

            // Get feedback for all categories
            $wordCloudAll = SurveyResponse::selectRaw("$feedbackSlug AS feedback")
                ->where('survey_id', $currentSurveyId)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereNotNull($feedbackSlug)
                ->where($feedbackSlug, '!=', '')
                ->where($feedbackSlug, '!=', 'NA')
                ->pluck('feedback')
                ->map($processFeedback)
                ->implode(' ');

            $wordCloudPromoter = SurveyResponse::selectRaw("$feedbackSlug AS feedback")
                ->where('survey_id', $currentSurveyId)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->where($npsSlug, '>=', 9)
                ->whereNotNull($feedbackSlug)
                ->where($feedbackSlug, '!=', '')
                ->where($feedbackSlug, '!=', 'NA')
                ->pluck('feedback')
                ->map($processFeedback)
                ->implode(' ');

            $wordCloudPassive = SurveyResponse::selectRaw("$feedbackSlug AS feedback")
                ->where('survey_id', $currentSurveyId)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereBetween($npsSlug, [7, 8])
                ->whereNotNull($feedbackSlug)
                ->where($feedbackSlug, '!=', '')
                ->where($feedbackSlug, '!=', 'NA')
                ->pluck('feedback')
                ->map($processFeedback)
                ->implode(' ');

            $wordCloudDetractor = SurveyResponse::selectRaw("$feedbackSlug AS feedback")
                ->where('survey_id', $currentSurveyId)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->where($npsSlug, '<=', 6)
                ->whereNotNull($feedbackSlug)
                ->where($feedbackSlug, '!=', '')
                ->where($feedbackSlug, '!=', 'NA')
                ->pluck('feedback')
                ->map($processFeedback)
                ->implode(' ');

            $wordCloudData[] = [
                'survey_id' => $currentSurveyId,
                'survey_name' => $survey->survey_name,
                'word_cloud_all' => $wordCloudAll,
                'word_cloud_promoter' => $wordCloudPromoter,
                'word_cloud_passive' => $wordCloudPassive,
                'word_cloud_detractor' => $wordCloudDetractor,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $wordCloudData,
        ]);
    }
}
