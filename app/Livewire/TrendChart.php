<?php

namespace App\Livewire;

use App\Models\Survey;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class TrendChart extends Component
{
    public $npsData = [];
    public $surveyId;

    public function mount()
    {
        $this->loadNpsData();
    }

    public function loadNpsData()
    {
        $startDate = Carbon::now()->subMonths(8)->startOfMonth();
        $endDate = Carbon::now()->subMonths(4)->endOfMonth();

        $query = DB::table('survey_monthly_aggregate')
            ->select(
                'survey_id',
                'year',
                'month',
                DB::raw('SUM(promoters) as promoters'),
                DB::raw('SUM(detractors) as detractors'),
                DB::raw('SUM(response_count) as response_count')
            )
            ->whereBetween('year', [$startDate->year, $endDate->year])
            ->groupBy('survey_id', 'year', 'month');

        if ($this->surveyId) {
            $query->where('survey_id', $this->surveyId);
        }

        $aggregatedData = $query->get();

        $groupedBySurvey = $aggregatedData->groupBy('survey_id');
        $npsData = [];

        foreach ($groupedBySurvey as $surveyId => $data) {
            $monthlyData = [];

            foreach ($data as $item) {
                $monthYear = $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT);

                $promoters = $item->promoters ?? 0;
                $detractors = $item->detractors ?? 0;
                $responseCount = $item->response_count ?? 0;

                $nps = $responseCount > 0
                    ? (($promoters - $detractors) / $responseCount) * 100
                    : 0;

                $monthlyData[$monthYear] = round($nps, 2);
            }

            $surveyName = Survey::where('id', $surveyId)->value('survey_name');
            $npsData[$surveyName] = $monthlyData;
        }

        $this->npsData = $npsData;
    }

    public function render()
    {
        return view('livewire.trend-chart');
    }
}
