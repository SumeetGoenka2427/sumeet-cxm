<?php

namespace App\Livewire;

use App\Models\Survey;
use App\Models\SurveyQuestion;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\On;
use Livewire\Component;

class MonthOnps extends Component
{
    public $finalRegionData = [];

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
            ->groupBy('region', 'month', 'year');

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

        $this->finalRegionData = collect($zoneData);
        // dd($this->finalRegionData);
    }


    public function render()
    {
        return view('livewire.month-onps', [
            'regionWiseData' => $this->finalRegionData,
        ]);
    }
}
