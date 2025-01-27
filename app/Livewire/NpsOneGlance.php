<?php

namespace App\Livewire;

use App\Models\Survey;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Livewire\Attributes\On;

class NpsOneGlance extends Component
{
    public $startDate;
    public $endDate;

    public $npsData = [];
    public $regionData = [];
    public $surveyData = [];
    public $stateData = [];

    public $filters = [];

    #[On('filters-updated')]
    public function filters($filters = null)
    {
        $this->filters = $filters;
        $this->mount();
    }

    public function mount()
    {
        $this->startDate = Carbon::now()->subYear()->startOfYear()->format('Y-m-d');
        $this->endDate = Carbon::now()->endOfYear()->format('Y-m-d');

        $this->fetchNpsData();
        $this->fetchNpsDataRegion();
        $this->fetchNpsDataSurvey();
        $this->fetchNpsDataState();
    }

    public function fetchNpsData()
    {
        $query = DB::table('survey_monthly_aggregate')
            ->select('month', 'year', DB::raw('SUM(triggered_count) as triggered_count'), DB::raw('SUM(response_count) as response_count'), DB::raw('SUM(promoters) as promoters'), DB::raw('SUM(detractors) as detractors'))
            ->groupBy('month', 'year')
            ->orderBy('year', 'ASC')
            ->orderBy('month', 'ASC');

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

        $this->npsData = $surveys->map(function ($item) {
            $npsScore = $item->response_count > 0
                ? (($item->promoters - $item->detractors) / $item->response_count) * 100
                : 0;

            $responsePercentage = $item->triggered_count > 0
                ? ($item->response_count / $item->triggered_count) * 100
                : 0;

            return [
                'month' => Carbon::createFromFormat('m', $item->month)->format('M - y'),
                'triggered_count' => $item->triggered_count,
                'response_percentage' => round($responsePercentage, 2),
                'response_count' => $item->response_count,
                'nps_score' => round($npsScore, 2),
            ];
        });
        $this->npsData = collect($this->npsData);
    }

    public function fetchNpsDataSurvey()
    {
        $query = DB::table('survey_monthly_aggregate')
            ->select('survey_id', 'year', DB::raw('SUM(triggered_count) as triggered_count'), DB::raw('SUM(response_count) as response_count'), DB::raw('SUM(promoters) as promoters'), DB::raw('SUM(detractors) as detractors'))
            ->groupBy('survey_id', 'year')
            ->orderBy('year', 'ASC')
            ->orderBy('survey_id', 'ASC');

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

        $this->surveyData = $surveys->map(function ($item) {
            $npsScore = $item->response_count > 0
                ? (($item->promoters - $item->detractors) / $item->response_count) * 100
                : 0;

            $responsePercentage = $item->triggered_count > 0
                ? ($item->response_count / $item->triggered_count) * 100
                : 0;

            return [
                'survey' => Survey::where('id', $item->survey_id)->first()->code,
                'triggered_count' => $item->triggered_count,
                'response_percentage' => round($responsePercentage, 2),
                'response_count' => $item->response_count,
                'nps_score' => round($npsScore, 2),
            ];
        });

        $this->surveyData = collect($this->surveyData);
    }

    public function fetchNpsDataRegion()
    {
        $regionMapping = [
            'NORTH' => ['NORTH 1', 'NORTH 2', 'NORTH'],
            'SOUTH' => ['SOUTH 1', 'SOUTH 2', 'SOUTH'],
            'EAST' => ['EAST'],
            'WEST' => ['WEST', 'WEST 2', 'WEST 1'],
            'CENTRAL' => ['CENTRAL', 'Central'],
        ];

        $query = DB::table('survey_monthly_aggregate_region')
            ->select(
                'region',
                DB::raw('SUM(triggered_count) as triggered_count'),
                DB::raw('SUM(response_count) as response_count'),
                DB::raw('SUM(promoters) as promoters'),
                DB::raw('SUM(detractors) as detractors')
            )
            ->groupBy('region');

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

            $triggeredCount = $zoneSurveys->sum('triggered_count');
            $responseCount = $zoneSurveys->sum('response_count');
            $promoters = $zoneSurveys->sum('promoters');
            $detractors = $zoneSurveys->sum('detractors');

            $npsScore = $responseCount > 0
                ? (($promoters - $detractors) / $responseCount) * 100
                : 0;

            $responsePercentage = $triggeredCount > 0
                ? ($responseCount / $triggeredCount) * 100
                : 0;

            return [
                'region' => $zone,
                'triggered_count' => $triggeredCount,
                'response_count' => $responseCount,
                'response_percentage' => round($responsePercentage, 2) . '%',
                'nps_score' => round($npsScore, 2),
            ];
        });

        $this->regionData = collect($zoneData);
    }

    public function fetchNpsDataState()
    {
        $query = DB::table('survey_monthly_aggregate_state')
            ->select(
                'state',
                DB::raw('SUM(triggered_count) as triggered_count'),
                DB::raw('SUM(response_count) as response_count'),
                DB::raw('SUM(promoters) as promoters'),
                DB::raw('SUM(detractors) as detractors')
            )
            ->groupBy('state')
            ->where('state', '!=', '#N/A');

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

        $stateData = $surveys->map(function ($survey) {
            $triggeredCount = $survey->triggered_count;
            $responseCount = $survey->response_count;
            $promoters = $survey->promoters;
            $detractors = $survey->detractors;

            $npsScore = $responseCount > 0
                ? (($promoters - $detractors) / $responseCount) * 100
                : 0;

            $responsePercentage = $triggeredCount > 0
                ? ($responseCount / $triggeredCount) * 100
                : 0;

            return [
                'state' => $survey->state,
                'triggered_count' => $triggeredCount,
                'response_count' => $responseCount,
                'response_percentage' => round($responsePercentage, 2) . '%',
                'nps_score' => round($npsScore, 2),
            ];
        })->toArray();

        usort($stateData, function ($a, $b) {
            return strcmp($a['state'], $b['state']);
        });

        $this->stateData = collect($stateData);
    }


    public function render()
    {
        return view('livewire.nps-one-glance');
    }
}
