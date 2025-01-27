<?php

namespace App\Livewire;

use App\Models\Survey;
use App\Models\SurveyQuestion;
use Carbon\Carbon;
use Doctrine\Common\Cache\Cache;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AdminDashbaord extends Component
{
    public $productWiseData = [];
    public $regionWiseData = [];
    public $timePeriods = [];
    public $months = [];
    public $npsData = [];
    public $filters = [];

    #[On('filters-updated')]
    public function filters($filters = null)
    {
        $this->filters = $filters;
        $this->mount();
    }

    public function mount()
    {
        $startDate = Carbon::now()->subMonths(4)->startOfMonth();
        $endDate = Carbon::now()->subMonth(3)->endOfMonth();

        $this->timePeriods = [
            'last_month' => $endDate->format('M-Y'),
            'two_months_ago' => $startDate->format('M-Y'),
        ];

        $this->months = [
            $endDate->format('Y-m'),
            $startDate->format('Y-m'),
        ];

        $this->npsCountData($startDate, $endDate);
        $this->calculateProductWiseNps($startDate, $endDate);
        $this->calculateRegionWiseNps($startDate, $endDate);
    }



    public function npsCountData($startDate, $endDate)
    {
        $query = DB::table('survey_monthly_aggregate')
            ->select(
                'survey_id',
                'year',
                'month',
                DB::raw('SUM(triggered_count) as triggered_count'),
                DB::raw('SUM(response_count) as response_count'),
                DB::raw('SUM(promoters) as promoters'),
                DB::raw('SUM(detractors) as detractors')
            )
            ->where('month', '>=', $startDate->month)
            ->where('month', '<=', $endDate->month)
            ->groupBy('survey_id', 'year', 'month');

        if (!empty($this->filters['survey_id'])) {
            $query->where('survey_id', $this->filters['survey_id']);
        }

        if (!empty($this->filters['month'])) {
            $query->where('month', intval($this->filters['month']));
        }

        if (!empty($this->filters['year'])) {
            $query->where('year', $this->filters['year']);
        }

        $data = $query->get();

        $triggeredCount = $data->sum('triggered_count');
        $responseCount = $data->sum('response_count');
        $promoters = $data->sum('promoters');
        $detractors = $data->sum('detractors');

        $responsePercentage = $triggeredCount > 0
            ? round(($responseCount / $triggeredCount) * 100, 2)
            : 0;

        $npsScore = $responseCount > 0
            ? round((($promoters - $detractors) / $responseCount) * 100, 2)
            : 0;

        $this->npsData =  [
            'triggered_count' => $triggeredCount,
            'response_count' => $responseCount,
            'response_percentage' => $responsePercentage,
            'nps_score' => $npsScore,
        ];
    }

    public function calculateProductWiseNps($startDate, $endDate)
    {
        $startDate = Carbon::now()->subMonths(8)->startOfMonth();
        $endDate = Carbon::now()->subMonths(4)->endOfMonth();

        $surveyData = [];

        $query = DB::table('survey_monthly_aggregate')
            ->select('survey_id', 'year', 'month', DB::raw('SUM(triggered_count) as triggered_count'), DB::raw('SUM(response_count) as response_count'), DB::raw('SUM(promoters) as promoters'), DB::raw('SUM(detractors) as detractors'))
            ->whereBetween('year', [$startDate->year, $endDate->year])
            ->groupBy('survey_id', 'year', 'month');

        if (!empty($this->filters['survey_id'])) {
            $query->where('survey_id', $this->filters['survey_id']);
        }

        if (!empty($this->filters['month'])) {
            $query->where('month', intval($this->filters['month']));
        }

        if (!empty($this->filters['year'])) {
            $query->where('year', $this->filters['year']);
        }

        $aggregatedData = $query->get();

        $groupedBySurvey = $aggregatedData->groupBy('survey_id');

        foreach ($groupedBySurvey as $surveyId => $data) {
            $monthlyData = [];

            foreach ($data as $item) {
                $monthYear = $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT);

                $responseCount = $item->response_count ?? 0;
                $promoters = $item->promoters ?? 0;
                $detractors = $item->detractors ?? 0;
                $triggeredCount = $item->triggered_count ?? 0;

                $npsScore = $responseCount > 0
                    ? (($promoters - $detractors) / $responseCount) * 100
                    : 0;

                $responsePercentage = $triggeredCount > 0
                    ? ($responseCount / $triggeredCount) * 100
                    : 0;

                $monthlyData[] = [
                    'month' => Carbon::createFromFormat('Y-m', $monthYear)->format('M - y'),
                    'triggered_count' => $triggeredCount,
                    'response_count' => $responseCount,
                    'response_percentage' => round($responsePercentage, 2),
                    'nps_score' => round($npsScore, 2),
                ];
            }

            $surveyName = Survey::where('id', $surveyId)->value('survey_name');

            $surveyData[] = [
                'survey_name' => $surveyName,
                'last_month' => $monthlyData[0],
                'previous_month' => $monthlyData[1],
            ];
        }

        $this->productWiseData = $surveyData;
    }


    public function calculateRegionWiseNps($startDate, $endDate)
    {
        $regionMapping = [
            'NORTH' => ['NORTH 1', 'NORTH 2', 'NORTH'],
            'SOUTH' => ['SOUTH 1', 'SOUTH 2', 'SOUTH'],
            'EAST' => ['EAST'],
            'WEST' => ['WEST', 'WEST 2', 'WEST 1'],
        ];

        $query = DB::table('survey_monthly_aggregate_region')
            ->select(
                'region',
                'month',
                'year',
                DB::raw('SUM(triggered_count) as triggered_count'),
                DB::raw('SUM(response_count) as response_count'),
                DB::raw('SUM(promoters) as promoters'),
                DB::raw('SUM(detractors) as detractors')
            )
            ->groupBy('region', 'month', 'year')
            ->whereBetween('month', [$startDate->month, $endDate->month])
            ->whereBetween('year', [$startDate->year, $endDate->year]);

        if (!empty($this->filters['survey_id'])) {
            $query->where('survey_id', $this->filters['survey_id']);
        }

        if (!empty($this->filters['month'])) {
            $query->where('month', intval($this->filters['month']));
        }

        if (!empty($this->filters['year'])) {
            $query->where('year', $this->filters['year']);
        }

        $surveys = $query->get();

        $zoneData = collect($regionMapping)->map(function ($regions, $zone) use ($surveys) {
            $zoneSurveys = $surveys->filter(function ($survey) use ($regions) {
                return in_array($survey->region, $regions);
            });

            $monthlyData = [];
            foreach ($zoneSurveys as $survey) {
                $monthYear = $survey->year . '-' . str_pad($survey->month, 2, '0', STR_PAD_LEFT);

                if (!isset($monthlyData[$monthYear])) {
                    $monthlyData[$monthYear] = [
                        'month' => \Carbon\Carbon::createFromFormat('Y-m', $monthYear)->format('M - y'),
                        'triggered_count' => 0,
                        'response_count' => 0,
                        'promoters' => 0,
                        'detractors' => 0,
                    ];
                }

                $monthlyData[$monthYear]['triggered_count'] += $survey->triggered_count;
                $monthlyData[$monthYear]['response_count'] += $survey->response_count;
                $monthlyData[$monthYear]['promoters'] += $survey->promoters;
                $monthlyData[$monthYear]['detractors'] += $survey->detractors;
            }

            foreach ($monthlyData as &$data) {
                $responseCount = $data['response_count'];
                $promoters = $data['promoters'];
                $detractors = $data['detractors'];

                $npsScore = $responseCount > 0
                    ? (($promoters - $detractors) / $responseCount) * 100
                    : 0;

                $responsePercentage = $data['triggered_count'] > 0
                    ? ($responseCount / $data['triggered_count']) * 100
                    : 0;

                $data['nps_score'] = round($npsScore, 2);
                $data['response_percentage'] = round($responsePercentage, 2) . '%';
            }

            return [
                'region' => $zone,
                'monthly_data' => $monthlyData,
            ];
        });

        $this->regionWiseData = collect($zoneData);
    }

    public function render()
    {
        return view('livewire.admin-dashbaord');
    }
}
