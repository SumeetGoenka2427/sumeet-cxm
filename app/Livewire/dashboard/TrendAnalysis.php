<?php

namespace App\Livewire\Dashboard;

use App\Models\Campaign;
use Livewire\Component;
use App\Models\Question;
use App\Models\Survey;
use App\Models\VocAlert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TrendAnalysis extends Component
{
    public $campaignId = null;
    public $surveys = [];
    public $trendCategories = [];
    public $trendSeries = [];
    public $periodLabels = [];
    public $periodAverages = [];
    public $selectedSurvey = null;
    public $month1;
    public $month2;
    public $selectedCategory = null;
    public $categoryData = [];
    public $categoryTableData = [];

    protected $listeners = ['filtersUpdated'];

    public function mount($campaignId = null)
    {
        $this->campaignId = $campaignId;
        $this->loadSurveys();

        $this->month2 = now()->format('Y-m');
        $this->month1 = now()->subMonth()->format('Y-m');

        $this->refreshAll();
    }

    public function filtersUpdated($filters)
    {
        $this->selectedSurvey = $filters['survey'] ?? null;
        $this->month1 = $filters['month1'];
        $this->month2 = $filters['month2'];
        $this->selectedCategory = $filters['category'];

        $this->refreshAll();
    }

    public function refreshAll()
    {
        [$p1Start, $p1End, $p2Start, $p2End] = $this->getPeriods();

        $this->loadTrendData($p1Start, $p1End, $p2Start, $p2End);
        $this->loadCategoryComparison($p1Start, $p1End, $p2Start, $p2End);
        $this->loadCategoryTableData($p1Start, $p1End, $p2Start, $p2End);

        $this->periodLabels = [
            $p1Start->format('M Y'),
            $p2Start->format('M Y'),
        ];

        $this->dispatch('updateCharts', [
            'trendCategories' => $this->trendCategories,
            'trendSeries' => $this->trendSeries,
            'categoryData' => $this->categoryData,
            'periodLabels' => $this->periodLabels,
        ]);
    }

    private function getPeriods()
    {
        $p1Start = Carbon::parse($this->month1)->startOfMonth();
        $p1End   = Carbon::parse($this->month1)->endOfMonth();

        $p2Start = Carbon::parse($this->month2)->startOfMonth();
        $p2End   = Carbon::parse($this->month2)->endOfMonth();

        return [$p1Start, $p1End, $p2Start, $p2End];
    }

    public function loadSurveys()
    {
        $this->surveys = Survey::where('client_id', Auth::id())
            ->where('is_published', '1')
            ->where('type', 'nps')
            ->get(['id', 'name'])
            ->toArray();
    }

    public function loadTrendData($p1Start, $p1End, $p2Start, $p2End)
    {
        $this->trendCategories = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];

        $series = [];

        foreach ($this->surveys as $survey) {

            if ($this->selectedSurvey && $survey['id'] != $this->selectedSurvey) {
                continue;
            }

            $surveyId = $survey['id'];

            $p1Weeks = $this->splitIntoWeeks($p1Start);
            $p2Weeks = $this->splitIntoWeeks($p2Start);

            $p1Data = [];
            $p2Data = [];

            for ($i = 0; $i < 4; $i++) {

                [$w1Start, $w1End] = $p1Weeks[$i];
                [$w2Start, $w2End] = $p2Weeks[$i];

                $p1Data[] = $this->calculateNps($surveyId, $w1Start, $w1End);
                $p2Data[] = $this->calculateNps($surveyId, $w2Start, $w2End);
            }

            // 👉 TWO LINES (Month1 vs Month2)
            $series[] = [
                'name' => $survey['name'] . ' - ' . $p1Start->format('M'),
                'data' => $p1Data,
                'type' => 'areaspline',
            ];

            $series[] = [
                'name' => $survey['name'] . ' - ' . $p2Start->format('M'),
                'data' => $p2Data,
                'type' => 'areaspline',
            ];
        }

        $this->trendSeries = $series;
    }

    private function splitIntoWeeks($startOfMonth)
    {
        $weeks = [];

        $current = $startOfMonth->copy()->startOfMonth();

        for ($i = 0; $i < 4; $i++) {
            $start = $current->copy()->addWeeks($i)->startOfWeek();
            $end = $start->copy()->endOfWeek();

            $weeks[] = [$start, $end];
        }

        return $weeks;
    }

    public function loadCategoryComparison($p1Start, $p1End, $p2Start, $p2End)
    {
        $result = [];

        foreach ($this->surveys as $survey) {

            if ($this->selectedSurvey && $survey['id'] != $this->selectedSurvey) {
                continue;
            }

            $surveyId = $survey['id'];

            $slug = Question::where('survey_id', $surveyId)
                ->where('type', 'nps')
                ->value('slug');

            if (!$slug) continue;

            $column = "`$slug`";

            $query = VocAlert::whereBetween('voc_alerts.created_at', [$p1Start, $p2End])
                ->where('voc_alerts.survey_id', $surveyId);

            if ($this->selectedCategory) {
                $query->where('voc_alerts.category', $this->selectedCategory);
            }

            $data = $query
                ->join("survey_responses_{$surveyId}", 'voc_alerts.survey_res_id', '=', "survey_responses_{$surveyId}.id")
                ->get([
                    'voc_alerts.category',
                    'voc_alerts.created_at',
                    DB::raw("$column as nps_score")
                ]);

            $categories = $data->groupBy('category')->map(function ($group) use ($p1Start, $p1End, $p2Start, $p2End) {

                $p1 = $group->whereBetween('created_at', [$p1Start, $p1End]);
                $p2 = $group->whereBetween('created_at', [$p2Start, $p2End]);

                return [
                    'category' => $group->first()->category,
                    'p1' => $this->calcNps($p1),
                    'p2' => $this->calcNps($p2),
                    'diff' => $this->calcNps($p2) - $this->calcNps($p1),
                ];
            });

            $result[] = [
                'survey' => $survey['name'],
                'categories' => $categories->sortByDesc('diff')->take(5)->values(),
            ];
        }

        $this->categoryData = $result;
    }

    public function loadCategoryTableData($p1Start, $p1End, $p2Start, $p2End)
    {
        $allCategories = collect();

        foreach ($this->surveys as $survey) {

            if ($this->selectedSurvey && $survey['id'] != $this->selectedSurvey) {
                continue;
            }

            $surveyId = $survey['id'];

            $slug = Question::where('survey_id', $surveyId)
                ->where('type', 'nps')
                ->value('slug');

            if (!$slug) continue;

            $query = VocAlert::whereBetween('voc_alerts.created_at', [$p1Start, $p2End])
                ->where('voc_alerts.survey_id', $surveyId);

            if ($this->selectedCategory) {
                $query->where('voc_alerts.category', $this->selectedCategory);
            }

            $data = $query
                ->join("survey_responses_{$surveyId}", 'voc_alerts.survey_res_id', '=', "survey_responses_{$surveyId}.id")
                ->get([
                    'voc_alerts.category',
                    'voc_alerts.created_at',
                    'voc_alerts.sentiment'
                ]);

            $categories = $data
                ->filter(fn($i) => !empty($i->category)) // 🔥 remove null categories
                ->groupBy('category')
                ->map(function ($group) use ($p1Start, $p1End, $p2Start, $p2End) {

                    $p1 = $group->whereBetween('created_at', [$p1Start, $p1End]);
                    $p2 = $group->whereBetween('created_at', [$p2Start, $p2End]);

                    $p1Score = $this->convertToPercent($this->calcSentimentScore($p1));
                    $p2Score = $this->convertToPercent($this->calcSentimentScore($p2));

                    return [
                        'category' => $group->first()->category,
                        'p1' => $p1Score,
                        'p2' => $p2Score,
                        'diff' => round($p2Score - $p1Score, 1),
                        'status' => $this->getPerformanceStatus($p1Score, $p2Score),
                    ];
                });

            $allCategories = $allCategories->merge($categories);
        }

        $this->categoryTableData = $allCategories
            ->groupBy('category')
            ->map(function ($items) {

                $p1 = round($items->avg('p1'));
                $p2 = round($items->avg('p2'));

                return [
                    'category' => $items->first()['category'],
                    'p1' => $p1,
                    'p2' => $p2,
                    'diff' => $p2 - $p1,
                    'status' => $this->getPerformanceStatus($p1, $p2),
                ];
            })
            ->sortByDesc('diff')
            ->take(7)
            ->values()
            ->toArray();
    }
    private function calcSentimentScore($collection)
    {
        if ($collection->isEmpty()) return 0;

        return round(
            $collection->map(fn($item) => match ($item->sentiment) {
                'Positive' => 5,
                'Neutral'  => 0,
                'Negative' => -5,
                default    => 0
            })->avg(),
            1
        );
    }
    private function convertToPercent($score)
    {
        return round((($score + 5) / 10) * 100);
    }
    private function getPerformanceStatus($p1, $p2)
    {
        if ($p2 > $p1 + 3) return 'improved';
        if ($p2 < $p1 - 3) return 'declined';
        return 'stable';
    }

    private function calcNps($data)
    {
        $total = $data->count();
        if ($total === 0) return 0;

        $promoters = $data->where('nps_score', '>=', 9)->count();
        $detractors = $data->where('nps_score', '<=', 6)->count();

        return round((($promoters / $total) * 100) - (($detractors / $total) * 100));
    }

    public function calculateNps($surveyId, $startDate, $endDate)
    {
        $slug = Question::where('survey_id', $surveyId)
            ->where('type', 'nps')
            ->value('slug');

        if (!$slug) return 0;

        $column = "`$slug`";

        $query = DB::table("survey_responses_{$surveyId}")
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($this->selectedCategory) {
            $query->where('category', $this->selectedCategory);
        }

        $data = $query->selectRaw("
            SUM(CASE WHEN CAST($column AS UNSIGNED) >= 9 THEN 1 ELSE 0 END) AS promoters,
            SUM(CASE WHEN CAST($column AS UNSIGNED) <= 6 THEN 1 ELSE 0 END) AS detractors,
            COUNT(*) as total
        ")->first();

        if (!$data || $data->total == 0) return 0;

        return round(
            (($data->promoters / $data->total) * 100) -
                (($data->detractors / $data->total) * 100)
        );
    }

    public function render()
    {
        return view('livewire.dashboard.trend-analysis', [
            'categoryData' => $this->categoryData ?? []
        ]);
    }
}
