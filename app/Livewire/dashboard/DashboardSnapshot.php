<?php

namespace App\Livewire\dashboard;

use App\Models\Campaign;
use App\Models\Question;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardSnapshot extends Component
{
    public $surveys = [];
    public $surveyId = null;
    public $campaignId = null;
    public $campaign = null;
    public $globalNps = null;
    public $allSurveySentiment = null;
    public $totalActionPlanning = null;
    public $totalPramoters = null;
    public $totalDetractors = null;
    public $start_date, $end_date, $filters = [];
    public $channelPerformance = [];
    public $graphData = [];

    protected $listeners = ['filtersApplied' => 'handleFilters'];

    public function mount($campaignId = null)
    {
        $this->campaignId = $campaignId;

        $this->campaign = Campaign::with('surveys')->find($this->campaignId);

        $this->surveys = $this->campaign?->surveys
            ->where('is_published', '1')
            ->map(fn($s) => [
                'id' => $s->id,
                'name' => $s->name,
                'type' => $s->type,
            ])
            ->values()
            ->toArray() ?? [];
        $this->surveyId = $this->surveys[0]['id'] ?? null;
        $stats = $this->getGlobalDashboardStats();

        $this->globalNps = $stats['nps'];
        $this->allSurveySentiment = $stats['sentiment_score'];
        $this->totalActionPlanning = $stats['action_planning'];
        $this->totalActionPlanning = $stats['totalPramoters'];
        $this->totalActionPlanning = $stats['totalDetractors'];
        $this->channelPerformance = $this->getChannelPerformance();

        $this->graphData = $this->calcNpsAndCsatScoreForGraph();
    }


    private function getChannelPerformance()
    {
        $base = $this->globalNps ?? 0;

        return [
            [
                'channel' => 'Website',
                'nps' => max(0, min(100, round($base + 4))),
                'growth' => 2.4,
            ],
            [
                'channel' => 'SMS',
                'nps' => max(0, min(100, round($base - 12))),
                'growth' => -3.1,
            ],
            [
                'channel' => 'Mobile App',
                'nps' => max(0, min(100, round($base + 3))),
                'growth' => 5.2,
            ],
        ];
    }

    public function handleFilters($data)
    {
        $this->start_date = $data['start_date'] ?? null;
        $this->end_date   = $data['end_date'] ?? null;
        $this->filters    = $data['filters'] ?? [];

        $stats = $this->getGlobalDashboardStats();
        $this->globalNps = $stats['nps'];
        $this->allSurveySentiment = $stats['sentiment_score'];
        $this->totalActionPlanning = $stats['action_planning'];
        $this->totalPramoters = $stats['totalPramoters'];
        $this->totalDetractors = $stats['totalDetractors'];

        $this->graphData = $this->calcNpsAndCsatScoreForGraph();
        // Trigger frontend chart update
        $this->dispatch('updateTrendChart', graphData: $this->graphData);
    }

    public function getTouchpointsProperty()
    {
        return collect($this->surveys)->map(function ($survey) {

            $surveyId = $survey['id'];

            // Score
            $data  = $this->getSurveyScoreByType($surveyId);
            $score = $data['score'];
            $type  = strtoupper($data['type']);

            // Sentiment
            $sentimentData  = $this->calculateSentimentScore($surveyId);
            $sentimentScore = $sentimentData['score'];

            $sentiment = $sentimentScore > 0
                ? 'Positive'
                : ($sentimentScore < 0 ? 'Negative' : 'Neutral');

            // Progress
            $progress = $type === 'NPS'
                ? round(max(0, min(100, ($score + 100) / 2)))
                : round(($sentimentScore + 100) / 2);

            return [
                'name' => $survey['name'],
                'type' => $type,
                'score' => $score,
                'sentiment' => $sentiment,
                'sentiment_score' => $sentimentScore,
                'progress' => $progress,
            ];
        });
    }


    public function getSurveyScoreByType($surveyId)
    {
        $type = Question::where('survey_id', $surveyId)
            ->whereIn('type', ['nps', 'csat'])
            ->value('type');

        return match ($type) {
            'nps' => ['type' => 'nps', 'score' => $this->calculateNps($surveyId)],
            'csat' => ['type' => 'csat', 'score' => $this->calculateCsat($surveyId)],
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

    public function calculateSentimentScore($surveyId)
    {
        $idsQuery = $this->baseResponseQuery($surveyId)->select('sr.id');

        $data = DB::table('voc_alerts')
            ->where('survey_id', $surveyId)
            ->whereIn('survey_res_id', $idsQuery)
            ->selectRaw("
                SUM(CASE WHEN sentiment = 'Positive' THEN 1 ELSE 0 END) as positive,
                SUM(CASE WHEN sentiment = 'Neutral' THEN 1 ELSE 0 END) as neutral,
                SUM(CASE WHEN sentiment = 'Negative' THEN 1 ELSE 0 END) as negative,
                COUNT(*) as total
            ")
            ->first();

        $positive = $data->positive ?? 0;
        $negative = $data->negative ?? 0;
        $total    = $data->total ?? 0;

        $score = $total > 0
            ? round((($positive - $negative) / $total) * 100)
            : 0;

        return [
            'score' => $score,
            'total' => $total
        ];
    }

    public function getGlobalDashboardStats()
    {
        $totalPromoters = 0;
        $totalDetractors = 0;
        $totalResponses = 0;

        $totalPositive = 0;
        $totalNeutral  = 0;
        $totalNegative = 0;

        $totalActionPlanning = 0;
        foreach ($this->surveys as $survey) {

            $surveyId = $survey['id'];

            $table   = 'survey_responses_' . $surveyId;
            $nrTable = 'survey_responses_nr_' . $surveyId;

            if (!Schema::hasTable($table) || !Schema::hasTable($nrTable)) {
                continue;
            }

            $idsQuery = $this->baseResponseQuery($surveyId)->select('sr.id');
            $filteredIds = $idsQuery->get()->pluck('id')->toArray();
            if (empty($filteredIds)) {
                continue;
            }

            $slug = Question::where('survey_id', $surveyId)
                ->where('type', 'nps')
                ->value('slug');

            if ($slug) {

                $column = "`{$slug}`";

                $npsData = DB::table($table)
                    ->whereIn('id', $filteredIds)
                    ->selectRaw("
        SUM(CASE WHEN CAST($column AS UNSIGNED) >= 9 THEN 1 ELSE 0 END) AS promoters,
        SUM(CASE WHEN CAST($column AS UNSIGNED) <= 6 THEN 1 ELSE 0 END) AS detractors,
        COUNT(*) as total
    ")
                    ->first();

                $totalPromoters += $npsData->promoters ?? 0;
                $totalDetractors += $npsData->detractors ?? 0;
                $totalResponses += $npsData->total ?? 0;
            }

            $voc = DB::table('voc_alerts')
                ->where('survey_id', $surveyId)
                ->whereIn('survey_res_id', $filteredIds)
                ->selectRaw("
                SUM(CASE WHEN sentiment = 'Positive' THEN 1 ELSE 0 END) as positive,
                SUM(CASE WHEN sentiment = 'Neutral' THEN 1 ELSE 0 END) as neutral,
                SUM(CASE WHEN sentiment = 'Negative' THEN 1 ELSE 0 END) as negative,
                SUM(CASE WHEN status != 0 THEN 1 ELSE 0 END) as action_count,
                COUNT(*) as total
            ")
                ->first();

            $totalPositive += $voc->positive ?? 0;
            $totalNeutral  += $voc->neutral ?? 0;
            $totalNegative += $voc->negative ?? 0;

            $totalActionPlanning += $voc->action_count ?? 0;
        }


        $nps = $totalResponses > 0
            ? round((($totalPromoters / $totalResponses) * 100) - (($totalDetractors / $totalResponses) * 100))
            : 0;

        // total voc responses
        $totalVoc = $totalPositive + $totalNeutral + $totalNegative;

        $sentimentScore = $totalPositive - $totalNegative;
        // Action Planning %
        $actionPlanningPercent = $totalVoc > 0
            ? round(($totalActionPlanning / $totalVoc) * 100)
            : 0;
        return [
            'nps' => $nps,
            'sentiment_score' => $sentimentScore,
            'action_planning' => $actionPlanningPercent,
            'totalDetractors' => $totalDetractors,
            'totalPramoters' => $totalPromoters,
            'total' => $totalVoc,
        ];
    }

    private function baseResponseQuery($surveyId)
    {
        $table   = 'survey_responses_' . $surveyId;
        $nrTable = 'survey_responses_nr_' . $surveyId;
        $query = DB::table("$table as sr")
            ->join("$nrTable as nr", DB::raw('nr.id'), '=', DB::raw('CAST(sr.survey_response AS UNSIGNED)'));

        if ($this->start_date) {
            $query->whereDate('sr.created_at', '>=', $this->start_date);
        }

        if ($this->end_date) {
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

    public function calcNpsAndCsatScoreForGraph()
    {
        $npsGraph  = $this->calculateNpsGraph($this->surveyId, $this->start_date, $this->end_date, $this->filters);
        $csatGraph = $this->calculateCsatGraph($this->surveyId, $this->start_date, $this->end_date, $this->filters);
        $cesGraph  = $this->calculateCesGraph($this->surveyId, $this->start_date, $this->end_date, $this->filters);
        // dump($npsGraph, $csatGraph, $cesGraph);
        return [
            'nps'  => $npsGraph,
            'csat' => $csatGraph,
            'ces'  => $cesGraph,
        ];
    }

    public function calculateNpsGraph($surveyId, $startDate = null, $endDate = null, $filters = [])
    {
        $resTable = "survey_responses_" . $surveyId;
        $nrTable  = "survey_responses_nr_" . $surveyId;

        $npsQuestion = DB::table('questions')
            ->where('survey_id', $surveyId)
            ->where('type', 'nps')
            ->orderBy('id', 'asc')
            ->first();

        if (!$npsQuestion) {
            return [];
        }

        $slug = $npsQuestion->slug;

        $query = DB::table("$resTable as res");

        // APPLY DATE FILTER
        if ($startDate && $endDate) {
            $query->whereBetween("res.created_at", [
                $startDate . " 00:00:00",
                $endDate . " 23:59:59"
            ]);
        }

        // APPLY NR FILTERS (f1,f2,f3...)
        if (!empty($filters)) {
            $query->join("$nrTable as nr", "nr.id", "=", "res.survey_response");

            foreach ($filters as $level => $valueId) {
                $query->where("nr.f{$level}", $valueId);
            }
        }

        $rows = $query
            ->selectRaw("
            DATE(res.created_at) as date,
            SUM(CASE WHEN CAST(`res`.`$slug` AS SIGNED) BETWEEN 9 AND 10 THEN 1 ELSE 0 END) as promoters,
            SUM(CASE WHEN CAST(`res`.`$slug` AS SIGNED) BETWEEN 0 AND 6 THEN 1 ELSE 0 END) as detractors,
            COUNT(*) as total
        ")
            ->whereNotNull("res.$slug")
            ->where("res.$slug", '!=', '')
            ->groupBy(DB::raw("DATE(res.created_at)"))
            ->orderBy('date', 'asc')
            ->get();

        $result = [];

        foreach ($rows as $row) {
            $total = (int) $row->total;

            $nps = $total > 0
                ? round(($row->promoters / $total) * 100) - round(($row->detractors / $total) * 100)
                : 0;

            $result[] = [
                'date' => $row->date,
                'nps'  => $nps,
                'total_responses' => $total
            ];
        }

        return $result;
    }


    public function calculateCsatGraph($surveyId, $startDate = null, $endDate = null, $filters = [])
    {
        $resTable = "survey_responses_" . $surveyId;
        $nrTable  = "survey_responses_nr_" . $surveyId;

        $csatQuestion = DB::table('questions')
            ->where('survey_id', $surveyId)
            ->where('type', 'csat')
            ->orderBy('id', 'asc')
            ->first();

        if (!$csatQuestion) {
            return [];
        }

        $slug = $csatQuestion->slug;

        $query = DB::table("$resTable as res");

        // DATE FILTER
        if ($startDate && $endDate) {
            $query->whereBetween("res.created_at", [
                $startDate . " 00:00:00",
                $endDate . " 23:59:59"
            ]);
        }

        // NR FILTERS
        if (!empty($filters)) {
            $query->join("$nrTable as nr", "nr.id", "=", "res.survey_response");

            foreach ($filters as $level => $valueId) {
                $query->where("nr.f{$level}", $valueId);
            }
        }

        $rows = $query
            ->selectRaw("
            DATE(res.created_at) as date,
            AVG(CAST(`res`.`$slug` AS DECIMAL(10,2))) as csat,
            COUNT(*) as total
        ")
            ->whereNotNull("res.$slug")
            ->where("res.$slug", '!=', '')
            ->groupBy(DB::raw("DATE(res.created_at)"))
            ->orderBy('date', 'asc')
            ->get();

        $result = [];

        foreach ($rows as $row) {
            $result[] = [
                'date' => $row->date,
                'csat' => round((float) $row->csat, 2),
                'total_responses' => (int) $row->total
            ];
        }

        return $result;
    }


    public function calculateCesGraph($surveyId, $startDate = null, $endDate = null, $filters = [])
    {
        $resTable = "survey_responses_" . $surveyId;
        $nrTable  = "survey_responses_nr_" . $surveyId;

        $cesQuestion = DB::table('questions')
            ->where('survey_id', $surveyId)
            ->where('type', 'ces')
            ->orderBy('id', 'asc')
            ->first();

        if (!$cesQuestion) {
            return [];
        }

        $slug = $cesQuestion->slug;

        $query = DB::table("$resTable as res");

        // DATE FILTER
        if ($startDate && $endDate) {
            $query->whereBetween("res.created_at", [
                $startDate . " 00:00:00",
                $endDate . " 23:59:59"
            ]);
        }

        // NR FILTERS
        if (!empty($filters)) {
            $query->join("$nrTable as nr", "nr.id", "=", "res.survey_response");

            foreach ($filters as $level => $valueId) {
                $query->where("nr.f{$level}", $valueId);
            }
        }

        $rows = $query
            ->selectRaw("
            DATE(res.created_at) as date,
            AVG(CAST(`res`.`$slug` AS DECIMAL(10,2))) as ces,
            COUNT(*) as total
        ")
            ->whereNotNull("res.$slug")
            ->where("res.$slug", '!=', '')
            ->groupBy(DB::raw("DATE(res.created_at)"))
            ->orderBy('date', 'asc')
            ->get();

        $result = [];

        foreach ($rows as $row) {
            $result[] = [
                'date' => $row->date,
                'ces'  => round((float) $row->ces, 2),
                'total_responses' => (int) $row->total
            ];
        }

        return $result;
    }

    public function render()
    {
        return view('livewire.dashboard.dashboard-snapshot');
    }
}
