<?php

namespace App\Livewire;

use App\Models\Survey;
use App\Models\SurveyQuestion;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\On;

class ProductWiseNps extends Component
{
    public $surveyData = [];

    public $filters = [];

    #[On('filters-updated')]
    public function filters($filters = null)
    {
        $this->filters = $filters;
        $this->calculateProductWiseNps();
    }

    public function mount()
    {
        $this->calculateProductWiseNps();
    }

    public function calculateProductWiseNps()
    {
        $cachedData = Cache::get('product_wise_nps');

        if ($cachedData) {
            $this->surveyData = $cachedData;
            return;
        }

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
                'monthly_data' => $monthlyData,
            ];
        }

        $this->surveyData = $surveyData;
    }

    public function render()
    {
        return view('livewire.product-wise-nps', [
            'surveyData' => $this->surveyData,
        ]);
    }
}
