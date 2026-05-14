<?php

namespace App\Traits;

use App\Models\Question;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

trait SurveyScoreTrait
{
    public $start_date;
    public $end_date;
    public $filters = [];

    public function getSurveyScoreByType($surveyId)
    {
        $type = Question::where('survey_id', $surveyId)
            ->whereIn('type', ['nps', 'csat', 'ces'])
            ->value('type');

        return match ($type) {
            'nps'  => ['type' => 'nps',  'score' => $this->calculateNps($surveyId)],
            'csat' => ['type' => 'csat', 'score' => $this->calculateCsat($surveyId)],
            'ces'  => ['type' => 'ces',  'score' => $this->calculateCes($surveyId)],
            default => ['type' => 'unknown', 'score' => 0],
        };
    }

    public function calculateNps($surveyId)
    {
        $slug = Question::where('survey_id', $surveyId)
            ->where('type', 'nps')
            ->value('slug');

        if (!$slug) return 0;

        $query = $this->baseResponseQuery($surveyId);

        $column = "sr.`{$slug}`";

        $data = $query->whereNotNull(DB::raw($column))
            ->selectRaw("
                SUM(CASE WHEN CAST($column AS UNSIGNED) >= 9 THEN 1 ELSE 0 END) AS promoters,
                SUM(CASE WHEN CAST($column AS UNSIGNED) <= 6 THEN 1 ELSE 0 END) AS detractors,
                COUNT(*) as total
            ")
            ->first();

        if (!$data || $data->total == 0) return 0;

        return round(
            (($data->promoters / $data->total) * 100) -
                (($data->detractors / $data->total) * 100)
        );
    }

    public function calculateCsat($surveyId)
    {
        $slug = Question::where('survey_id', $surveyId)
            ->where('type', 'csat')
            ->value('slug');

        if (!$slug) return 0;

        $query = $this->baseResponseQuery($surveyId);

        $column = "sr.`{$slug}`";

        $data = $query->whereNotNull(DB::raw($column))
            ->selectRaw("
                SUM(CASE WHEN CAST($column AS UNSIGNED) BETWEEN 1 AND 5 THEN CAST($column AS UNSIGNED) ELSE 0 END) as total_score,
                SUM(CASE WHEN CAST($column AS UNSIGNED) BETWEEN 1 AND 5 THEN 1 ELSE 0 END) as total_responses
            ")
            ->first();

        if (!$data || $data->total_responses == 0) return 0;

        return round($data->total_score / $data->total_responses, 2);
    }

    // NEW CES FUNCTION
    public function calculateCes($surveyId)
    {
        $slug = Question::where('survey_id', $surveyId)
            ->where('type', 'ces')
            ->value('slug');

        if (!$slug) return 0;

        $query = $this->baseResponseQuery($surveyId);

        $column = "sr.`{$slug}`";

        $data = $query->whereNotNull(DB::raw($column))
            ->selectRaw("
                SUM(CASE WHEN CAST($column AS UNSIGNED) BETWEEN 1 AND 7 THEN CAST($column AS UNSIGNED) ELSE 0 END) as total_score,
                SUM(CASE WHEN CAST($column AS UNSIGNED) BETWEEN 1 AND 7 THEN 1 ELSE 0 END) as total_responses
            ")
            ->first();

        if (!$data || $data->total_responses == 0) return 0;

        return round($data->total_score / $data->total_responses, 2);
    }

    private function baseResponseQuery($surveyId)
    {
        $table   = 'survey_responses_' . $surveyId;
        $nrTable = 'survey_responses_nr_' . $surveyId;

        if (!Schema::hasTable($table) || !Schema::hasTable($nrTable)) {
            return DB::table($table . ' as sr')->whereRaw('1=0'); // empty query
        }

        $query = DB::table("$table as sr")
            ->join("$nrTable as nr", DB::raw('nr.id'), '=', DB::raw('CAST(sr.survey_response AS UNSIGNED)'));

        if (!empty($this->start_date)) {
            $query->whereDate('sr.created_at', '>=', $this->start_date);
        }

        if (!empty($this->end_date)) {
            $query->whereDate('sr.created_at', '<=', $this->end_date);
        }

        foreach ($this->filters ?? [] as $key => $value) {
            if (!is_numeric($key) || empty($value)) continue;

            is_array($value)
                ? $query->whereIn("nr.f{$key}", $value)
                : $query->where("nr.f{$key}", $value);
        }

        return $query;
    }
}
