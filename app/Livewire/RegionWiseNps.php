<?php

namespace App\Livewire;

use App\Models\Survey;
use App\Models\SurveyQuestion;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Cache;

class RegionWiseNps extends Component
{
    public $npsData;
    public $filters = [];

    #[On('filters-updated')]
    public function filters($filters = null)
    {
        $this->filters = $filters;
        $this->calculateRegionWiseNps();
    }

    public function mount()
    {
        $this->calculateRegionWiseNps();
    }

    public function calculateRegionWiseNps()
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

        $this->npsData = collect($stateData);
    }

    public function render()
    {
        return view('livewire.region-wise-nps', ['npsData' => $this->npsData]);
    }
}
