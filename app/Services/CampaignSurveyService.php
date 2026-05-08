<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class CampaignSurveyService
{
    public static function getSurveyDataOrFail($campaignId)
    {
        if (!$campaignId) {
            abort(500, "Campaign id not found.");
        }

        $surveyData = DB::table('campaign_survey')
            ->where('campaign_id', $campaignId)
            ->where('is_filter', 1)
            ->first();

        if (!$surveyData) {
            abort(500, "Survey not found for this campaign.");
        }

        $meta = DB::table('metadata_fields')
            ->where('survey_id', $surveyData->survey_id)
            ->first();

        if (!$meta) {
            abort(500, "Metadata not found for this survey.");
        }

        return [
            'surveyData' => $surveyData,
            'meta' => $meta
        ];
    }
}
