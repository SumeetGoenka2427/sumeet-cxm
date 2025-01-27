<?php

namespace App\Livewire;

use App\Models\Survey;
use App\Models\SurveyQuestion;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\On;

class PerformanceReport extends Component
{
    public $type;
    public $perfromanceData = [];

    public $filters = [];

    #[On('filters-updated')]
    public function filters($filters = null)
    {
        $this->filters = $filters;

        $this->mount($this->type);
    }

    public function mount($type)
    {
        $this->type = $type;
        $surveys = Survey::where('is_published', '1')
            ->whereIn('id', [1, 4, 5, 6, 7, 8])
            ->select('id', 'survey_name')
            ->get();

        $month = Carbon::now()->subMonths(4)->startOfMonth();
        $this->getReport($surveys, $type, $month->month, $month->year);
    }

    public function getReport($surveys, $type, $month, $year)
    {
        $cacheKey = 'report_' . $type . '_' . $month . '_' . $year;

        $cachedData = Cache::get($cacheKey);

        if ($cachedData) {
            $this->perfromanceData = $cachedData;
            return;
        }

        $aggregatedResults = [];

        foreach ($surveys as $survey) {
            $surveyId = $survey->id;
            $responseTable = 'survey_dynamic_id_' . $surveyId;
            $nrTable = 'survey_dynamic_id_' . $surveyId . '_nr';

            $npsSlug = SurveyQuestion::where('survey_id', $surveyId)
                ->whereIn('question_type', ['NPS_2', 'NPS_1'])
                ->value('question_slug');

            $query = DB::table($nrTable . ' as nr')
                ->join($responseTable . ' as resp', 'nr.survey_response_id', '=', 'resp.survey_response_id')
                ->select(
                    DB::raw('UPPER(TRIM(nr.' . $type . ')) as ' . $type),
                    DB::raw('SUM(CASE WHEN resp.' . $npsSlug . ' BETWEEN 0 AND 6 THEN 1 ELSE 0 END) as detractors'),
                    DB::raw('SUM(CASE WHEN resp.' . $npsSlug . ' BETWEEN 7 AND 8 THEN 1 ELSE 0 END) as passives'),
                    DB::raw('SUM(CASE WHEN resp.' . $npsSlug . ' BETWEEN 9 AND 10 THEN 1 ELSE 0 END) as promoters'),
                    DB::raw('COUNT(resp.' . $npsSlug . ') as total_responses'),
                    DB::raw('
                    ROUND(
                        ((SUM(CASE WHEN resp.' . $npsSlug . ' BETWEEN 9 AND 10 THEN 1 ELSE 0 END) -
                        SUM(CASE WHEN resp.' . $npsSlug . ' BETWEEN 0 AND 6 THEN 1 ELSE 0 END))
                        / COUNT(resp.' . $npsSlug . ')) * 100, 2
                    ) as nps
                ')
                )
                ->whereMonth('resp.created_at', $month)
                ->whereYear('resp.created_at', $year)
                ->whereNotNull('nr.' . $type)
                ->whereNotIn('nr.' . $type, ['', '-', 'NA'])
                ->groupBy('nr.' . $type);

            if (!empty($this->filters['survey_id'])) {
                $query->where('survey_id', $this->filters['survey_id']);
            }

            $data = $query->get();

            $data = $data->map(function ($item) use ($type) {
                $item->$type = strtoupper(trim($item->$type));
                return $item;
            });

            foreach ($data as $item) {
                if ($item->total_responses < 15) {
                    continue;
                }

                if (!isset($aggregatedResults[$item->$type])) {
                    $aggregatedResults[$item->$type] = [
                        'detractors' => 0,
                        'passives' => 0,
                        'promoters' => 0,
                        'total_responses' => 0,
                        'nps' => 0,
                    ];
                }

                $aggregatedResults[$item->$type]['detractors'] += $item->detractors;
                $aggregatedResults[$item->$type]['passives'] += $item->passives;
                $aggregatedResults[$item->$type]['promoters'] += $item->promoters;
                $aggregatedResults[$item->$type]['total_responses'] += $item->total_responses;

                $aggregatedResults[$item->$type]['nps'] = round(
                    (($aggregatedResults[$item->$type]['promoters'] - $aggregatedResults[$item->$type]['detractors']) /
                        $aggregatedResults[$item->$type]['total_responses']) * 100,
                    2
                );
            }
        }

        $aggregatedResults = collect($aggregatedResults)->sortByDesc('nps');

        $top8 = $aggregatedResults->take(8);
        $bottom8 = $aggregatedResults->reverse()->take(8);

        $this->perfromanceData = [
            'top_' . $type => $top8,
            'bottom_' . $type => $bottom8,
        ];

        Cache::put($cacheKey, $this->perfromanceData, 1440);
    }

    public function render()
    {
        return view('livewire.performance-report');
    }
}
