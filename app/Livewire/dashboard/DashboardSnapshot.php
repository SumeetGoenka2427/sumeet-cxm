<?php

namespace App\Livewire\dashboard;

use App\Models\Question;
use Livewire\Component;
use App\Models\Survey;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardSnapshot extends Component
{
    public $surveys = [];
    public $campaignId = null;
    public $getTouchpoints = [];
    public $globalNps = null;

    public function mount($campaignId = null)
    {
        $this->campaignId = $campaignId;
        $this->loadSurveys();
        $this->globalNps = $this->globalNpsScore();
        $this->getTouchpoints = $this->getTouchpoints();
    }

    public function loadSurveys()
    {
        $this->surveys = Survey::where('client_id', Auth::id())
            ->where('is_published', '1')
            ->get(['id', 'name', 'type'])
            ->toArray();
    }

    public function getSurveyScoreByType($surveyId, $type)
    {
        return match ($type) {
            'nps' => $this->calculateNps($surveyId),
            'csat' => $this->calculateCsat($surveyId),
            default => 0,
        };
    }

    public function getTouchpoints()
    {
        return collect($this->surveys)->map(function ($survey) {

            $score = $this->getSurveyScoreByType($survey['id'], $survey['type']);

            return [
                'name' => $survey['name'],
                'type' => strtoupper($survey['type']),
                'score' => $score,
                'sentiment' => 'Positive',
                'progress' => $survey['type'] === 'nps'
                    ? max(0, min(100, $score + 100) / 2)
                    : ($score * 20),
            ];
        });
    }

    public function calculateNps($surveyId)
    {
        $slug = Question::where('survey_id', $surveyId)
            ->where('type', 'nps')
            ->value('slug');

        if (!$slug) return 0;

        $column = "`$slug`";

        $data = DB::table('survey_responses_' . $surveyId)
            ->whereNotNull(DB::raw($column))
            ->selectRaw("
            SUM(CASE WHEN CAST($column AS UNSIGNED) >= 9 THEN 1 ELSE 0 END) AS promoters,
            SUM(CASE WHEN CAST($column AS UNSIGNED) BETWEEN 7 AND 8 THEN 1 ELSE 0 END) AS passives,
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

        $column = "`$slug`";

        $data = DB::table('survey_responses_' . $surveyId)
            ->selectRaw("
            SUM(CASE
                WHEN CAST($column AS UNSIGNED) BETWEEN 1 AND 5
                THEN CAST($column AS UNSIGNED)
                ELSE 0
            END) as total_score,

            SUM(CASE
                WHEN CAST($column AS UNSIGNED) BETWEEN 1 AND 5
                THEN 1
                ELSE 0
            END) as total_responses
        ")
            ->whereNotNull(DB::raw($column))
            ->first();

        if (!$data || $data->total_responses == 0) {
            return 0;
        }

        return round($data->total_score / $data->total_responses, 2);
    }

    public function globalNpsScore()
    {
        $surveys = collect($this->surveys)
            ->where('type', 'nps')
            ->pluck('id');

        $totalPromoters = 0;
        $totalPassives = 0;
        $totalDetractors = 0;
        $totalResponses = 0;

        foreach ($surveys as $surveyId) {

            $nps_slug = Question::where('survey_id', $surveyId)
                ->where('type', 'nps')
                ->value('slug');

            $column = "`$nps_slug`";
            if (!$nps_slug) {
                continue;
            }

            $data = DB::table('survey_responses_' . $surveyId)
                ->selectRaw("
                SUM(CASE WHEN CAST($column AS UNSIGNED) >= 9 THEN 1 ELSE 0 END) AS promoters,
                SUM(CASE WHEN CAST($column AS UNSIGNED) BETWEEN 7 AND 8 THEN 1 ELSE 0 END) AS passives,
                SUM(CASE WHEN CAST($column AS UNSIGNED) <= 6 THEN 1 ELSE 0 END) AS detractors,
                COUNT(*) AS total_responses
            ")
                ->first();

            $totalPromoters += $data->promoters ?? 0;
            $totalPassives += $data->passives ?? 0;
            $totalDetractors += $data->detractors ?? 0;
            $totalResponses += $data->total_responses ?? 0;
        }

        if ($totalResponses === 0) {
            return 0;
        }

        $nps = (($totalPromoters / $totalResponses) * 100)
            - (($totalDetractors / $totalResponses) * 100);

        return round($nps);
    }

    public function render()
    {
        return view('livewire.dashboard.dashboard-snapshot');
    }
}
