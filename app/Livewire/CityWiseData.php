<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class CityWiseData extends Component
{
    public $npsData;
    public $chartData;
    public $filters = [];
    public $stateName = null;
    public $cityDetails = null;
    public $chartType = 'pie';

    #[On('filters-updated')]
    public function filters($filters = null)
    {
        $this->filters = $filters;
        $this->calculateCityWiseNps();
    }

    public function mount()
    {
        $this->calculateCityWiseNps();
    }

    public function calculateCityWiseNps()
    {
        $query = DB::table('survey_monthly_aggregate_city')
            ->select(
                'state',
                'city',
                DB::raw('SUM(triggered_count) as triggered_count'),
                DB::raw('SUM(response_count) as response_count'),
                DB::raw('SUM(nps_score * response_count) as weighted_csats')
            )
            ->where('state', '!=', '#N/A')
            ->where('city', '!=', '-')
            ->groupBy('state', 'city')
            ->orderByDesc(DB::raw('SUM(response_count)')) // Order by highest response_count
            ->limit(10);

        if (!empty($this->filters['survey_id'])) {
            $query->where('survey_id', $this->filters['survey_id']);
        }

        if (!empty($this->filters['month'])) {
            $query->where('month', intval($this->filters['month']));
        }

        if (!empty($this->filters['year'])) {
            $query->where('year', $this->filters['year']);
        }

        if ($this->stateName) {
            $query->where('state', $this->stateName);
        }

        $surveys = $query->get();

        $cityData = $surveys->map(function ($survey) {
            $triggeredCount = $survey->triggered_count;
            $responseCount = $survey->response_count;
            $weightedCsats = $survey->weighted_csats;

            $csatScore = $responseCount > 0 ? $weightedCsats / $responseCount : 0;

            $responsePercentage = $triggeredCount > 0
                ? ($responseCount / $triggeredCount) * 100
                : 0;

            return [
                'state' => $survey->state,
                'city' => $survey->city,
                'triggered_count' => $triggeredCount,
                'response_count' => $responseCount,
                'response_percentage' => round($responsePercentage, 2) . '%',
                'nps_score' => round($csatScore, 2),
            ];
        })->toArray();

        usort($cityData, function ($a, $b) {
            return $b['response_count'] <=> $a['response_count']; // Sorting in descending order
        });


        $this->npsData = collect($cityData);

        $this->chartData = [
            ['label' => 'City1', 'value1' => 30, 'value2' => 40],
            ['label' => 'City2', 'value1' => 50, 'value2' => 60],
        ];
    }

    public function viewCityDetails($city)
    {
        $responseTable = 'survey_dynamic_id_4';
        $triggeredTable = 'survey_dynamic_id_4_nr';
        $npsSlug = 'Based_on_the_availed_two_wheeler_loan__how_likely__26';
        $startDate = '2024-01-01';
        $endDate = now()->endOfMonth();

        $responseData = DB::table($responseTable . ' AS r')
            ->select(
                'r.survey_response_id',
                'r.region',
                DB::raw("$npsSlug AS nps"),
                'branch'
            )
            ->join($triggeredTable . ' AS t', 'r.survey_response_id', '=', 't.survey_response_id')
            ->whereBetween('r.created_at', [$startDate, $endDate])
            ->whereNotNull($npsSlug)
            ->where('t.city', $city)
            ->get();

        $this->cityDetails = [
            'city' => $city,
            'data' => $responseData,
        ];
    }

    public function render()
    {
        return view('livewire.city-wise-data', ['npsData' => $this->npsData]);
    }
}
