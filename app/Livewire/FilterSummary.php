<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\MetadataField;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;
use Carbon\Carbon;

class FilterSummary extends Component
{
    use WithPagination;
    public $filterData = [];
    public $campaignId;
    public $surveyId;
    public $filters = [];
    public $meta;
    public $groupFilter = '';
    public $tableResults = [];
    protected $paginationTheme = 'bootstrap';
    public $selected = [];
    public $childFilters = [];
    public $hiddenLevels = [];
    public $start_date, $end_date;
    public $errorMessage = null;
    public $isFilterSelected = 0;

    public function mount($campaignId)
    {
        $this->start_date = Carbon::now()->startOfYear()->format('Y-m-d');
        $this->end_date   = Carbon::now()->format('Y-m-d');

        $this->campaignId = $campaignId;
        $surveyData = DB::table('campaign_survey')->where('campaign_id', $campaignId)->where('is_filter', 1)->first();
        $this->surveyId = $surveyData->survey_id;
        $this->meta = DB::table('metadata_fields')->where('survey_id', $surveyData->survey_id)->first();
        if (!$this->meta) return;
        $this->getParentFilters();
        for ($i = 1; $i <= 10; $i++) {
            $filterKey = "filter_$i";
            if (!empty($this->meta->$filterKey)) {
                $values = DB::table('filter_hierarchy_' . $surveyData->survey_id)->where('level', $i)->pluck('value', 'id');
                $this->filters[$i] = ['label' => $this->meta->$filterKey, 'level' => $i, 'values' => $values];
            }
        }

        // dump($this->filters);
    }

    public function getParentFilters()
    {
        $filterLevels = DB::table('filter_hierarchy_' . $this->surveyId)->whereNull('parent_id')->groupBy('level')->pluck('level')->toArray();
        $filterData = MetadataField::where('survey_id', $this->surveyId)->first()->toArray();
        $this->filterData = collect($filterData)->filter(function ($value, $key) use ($filterLevels) {
            if (str_starts_with($key, 'filter_') && !str_contains($key, 'validation') && !is_null($value) && $value !== '') {
                $level = (int) str_replace('filter_', '', $key);
                return in_array($level, $filterLevels);
            }
            return false;
        })->toArray();
        return $this->filterData;
    }

    // public function updatedGroupFilter($value) {
    //     $this->tableResults = [];
    //     $exploded = explode('_', $value);
    //     $hierarchyTable = DB::table('filter_hierarchy_'.$this->surveyId)->where('level', $exploded[1])->pluck('id')->toArray();
    //     $npsQuestion = DB::table('questions')->where('survey_id', $this->surveyId)->where('type', 'nps')->select('slug')->first();
    //     foreach ($hierarchyTable as $key => $value) {
    //        $promoterCount = DB::table('survey_responses_nr_'.$this->surveyId.' as nr')->join('survey_responses_' . $this->surveyId . ' as sr', 'sr.survey_id', '=', 'nr.id')->where('nr.f' . $exploded[1], $value)->where('sr.' . $npsQuestion->slug, '>=', 9)->count();

    //        $passiveCount = DB::table('survey_responses_nr_'.$this->surveyId.' as nr')->join('survey_responses_' . $this->surveyId . ' as sr', 'sr.survey_id', '=', 'nr.id')->where('nr.f'.$exploded[1], $value)->where('sr.' . $npsQuestion->slug, '>=', 7)->where('sr.' . $npsQuestion->slug, '<=', 8)->count();

    //        $dectratorCount = DB::table('survey_responses_nr_' . $this->surveyId . ' as nr')->join('survey_responses_' . $this->surveyId . ' as sr', 'sr.survey_id', '=', 'nr.id')->where('nr.f' . $exploded[1], $value)->where('sr.' . $npsQuestion->slug, '<=', 6)->count();

    //       $totalResponses = $promoterCount + $passiveCount + $dectratorCount;

    //     $npsScore = $totalResponses > 0 ? round((($promoterCount - $dectratorCount) / $totalResponses) * 100) : 0;

    //         $this->tableResults[$key] = [
    //             'id' => $value,
    //             'value' => DB::table('filter_hierarchy_' . $this->surveyId)->where('id', $value)->value('value'),
    //             'promoterCount' => $promoterCount,
    //             'passiveCount' => $passiveCount,
    //             'dectratorCount' => $dectratorCount,
    //             'npsScore' => $npsScore
    //         ];
    //     }
    //     return $this->tableResults;
    // }

    // public function updatedGroupFilter($value){
    //     $this->tableResults = [];
    //     $exploded = explode('_', $value);
    //     $hierarchyTable = DB::table('filter_hierarchy_' . $this->surveyId)->where('level', $exploded[1])->pluck('id')->toArray();
    //     $npsQuestion = DB::table('questions')->where('survey_id', $this->surveyId)->where('type', 'nps')->select('slug') ->first();
    //     foreach ($hierarchyTable as $key => $value) {
    //         $baseQuery = DB::table('survey_responses_nr_' . $this->surveyId . ' as nr')->join('survey_responses_' . $this->surveyId . ' as sr',
    //                 'sr.survey_response', '=', 'nr.id')->where('nr.f' . $exploded[1], $value);
    //         foreach ($this->selected as $level => $selectedValue) {
    //             if (!empty($selectedValue)) {
    //                 $baseQuery->where('nr.f' . $level, $selectedValue);
    //             }
    //         }
    //         $promoterCount = (clone $baseQuery)->where('sr.' . $npsQuestion->slug, '>=', 9)->count();
    //         $passiveCount = (clone $baseQuery)->whereBetween('sr.' . $npsQuestion->slug, [7, 8])->count();
    //         $dectratorCount = (clone $baseQuery)->where('sr.' . $npsQuestion->slug, '<=', 6)->count();
    //         $totalResponses = $promoterCount + $passiveCount + $dectratorCount;
    //         $npsScore = $totalResponses > 0 ? round((($promoterCount - $dectratorCount) / $totalResponses) * 100) : 0;
    //         $this->tableResults[$key] = [
    //             'id' => $value,
    //             'value' => DB::table('filter_hierarchy_' . $this->surveyId)->where('id', $value)->value('value'),
    //             'promoterCount' => $promoterCount,
    //             'passiveCount' => $passiveCount,
    //             'dectratorCount' => $dectratorCount,
    //             'npsScore' => $npsScore
    //         ];
    //     }
    // }

    // OLD LOGIC AKHIL SIR
    // public function updatedGroupFilter($value)
    // {
    //     $this->tableResults = [];
    //     $this->hiddenLevels = [];
    //     $selectedLevel = (int) str_replace('filter_', '', $value);

    //     $this->hiddenLevels[] = $selectedLevel;
    //     $parentIds = DB::table('filter_hierarchy_' . $this->surveyId)->where('level', $selectedLevel)->pluck('id')->toArray();

    //     $childLevels = $this->getChildLevels($parentIds);
    //     $this->hiddenLevels = array_unique(array_merge($this->hiddenLevels, $childLevels));

    //     $hierarchyTable = DB::table('filter_hierarchy_' . $this->surveyId)->where('level', $selectedLevel)->pluck('id')->toArray();
    //     $npsQuestion = DB::table('questions')->where('survey_id', $this->surveyId)->where('type', 'nps')->select('slug')->first();

    //     foreach ($hierarchyTable as $key => $value) {
    //         $baseQuery = DB::table('survey_responses_nr_' . $this->surveyId . ' as nr')
    //             ->join('survey_responses_' . $this->surveyId . ' as sr', 'sr.survey_response', '=', 'nr.id')->where('nr.f' . $exploded[1], $value);

    //         // DATE FILTER
    //         if (!empty($this->start_date) && !empty($this->end_date)) {
    //             $baseQuery->whereBetween("sr.created_at", [
    //                 $this->start_date . " 00:00:00",
    //                 $this->end_date . " 23:59:59"
    //             ]);
    //         }

    //         foreach ($this->selected as $level => $selectedValue) {
    //             if (!empty($selectedValue)) {
    //                 $baseQuery->where('nr.f' . $level, $selectedValue);
    //             }
    //         }
    //         $promoterCount = (clone $baseQuery)->where('sr.' . $npsQuestion->slug, '>=', 9)->count();
    //         $passiveCount = (clone $baseQuery)->whereBetween('sr.' . $npsQuestion->slug, [7, 8])->count();
    //         $dectratorCount = (clone $baseQuery)->where('sr.' . $npsQuestion->slug, '<=', 6)->count();
    //         $totalResponses = $promoterCount + $passiveCount + $dectratorCount;
    //         $npsScore = $totalResponses > 0  ? round((($promoterCount - $dectratorCount) / $totalResponses) * 100) : 0;
    //         $this->tableResults[$key] = [
    //             'id' => $value,
    //             'value' => DB::table('filter_hierarchy_' . $this->surveyId)->where('id', $value)->value('value'),
    //             'promoterCount' => $promoterCount,
    //             'passiveCount' => $passiveCount,
    //             'dectratorCount' => $dectratorCount,
    //             'npsScore' => $npsScore
    //         ];
    //     }

    //     dump( $this->tableResults);
    // }

    public function updatedGroupFilter($value)
    {

        if (empty($value) || $value == "" || $value == null) {
            $this->isFilterSelected = 0;
            $this->resetFilters();
        } else {
            $this->isFilterSelected = 1;
            $this->tableResults = [];
            $this->hiddenLevels = [];

            $selectedLevel = (int) str_replace('filter_', '', $value);
            $this->hiddenLevels[] = $selectedLevel;

            // Get parent ids (zones/states etc.)
            $parentIds = DB::table('filter_hierarchy_' . $this->surveyId)
                ->where('level', $selectedLevel)
                ->pluck('id')
                ->toArray();

            // Get all child levels
            $childLevels = $this->getChildLevels($parentIds);
            $this->hiddenLevels = array_unique(array_merge($this->hiddenLevels, $childLevels));

            $exploded = explode('_', $value);

            // All parent level records (ex: Zones)
            $hierarchyTable = DB::table('filter_hierarchy_' . $this->surveyId)
                ->where('level', $exploded[1])
                ->pluck('id')
                ->toArray();

            // Get NPS question slug
            $npsQuestion = DB::table('questions')
                ->where('survey_id', $this->surveyId)
                ->where('type', 'nps')
                ->select('slug')
                ->first();

            $npsSlug = $npsQuestion->slug;


            // Helper function to apply common filters

            $applyCommonFilters = function ($query) {
                // DATE FILTER
                if (!empty($this->start_date) && !empty($this->end_date)) {
                    $query->whereBetween("sr.created_at", [
                        $this->start_date . " 00:00:00",
                        $this->end_date . " 23:59:59"
                    ]);
                }

                // EXTRA FILTERS
                foreach ($this->selected as $level => $selectedValue) {
                    if (!empty($selectedValue)) {
                        $query->where('nr.f' . $level, $selectedValue);
                    }
                }

                return $query;
            };


            // Helper function to calculate NPS counts

            $calculateCounts = function ($query) use ($npsSlug) {

                $promoterCount  = (clone $query)->where("sr.$npsSlug", '>=', 9)->count();
                $passiveCount   = (clone $query)->whereBetween("sr.$npsSlug", [7, 8])->count();
                $dectratorCount = (clone $query)->where("sr.$npsSlug", '<=', 6)->count();

                $totalResponses = $promoterCount + $passiveCount + $dectratorCount;

                $npsScore = $totalResponses > 0
                    ? round((($promoterCount - $dectratorCount) / $totalResponses) * 100)
                    : 0;

                return [
                    'promoterCount'  => $promoterCount,
                    'passiveCount'   => $passiveCount,
                    'dectratorCount' => $dectratorCount,
                    'npsScore'       => $npsScore
                ];
            };

            // MAIN LOOP (eg. Zone -> States -> Cities)

            foreach ($hierarchyTable as $key => $parentId) {

                // Parent Query (Zone Level)

                $parentQuery = DB::table('survey_responses_nr_' . $this->surveyId . ' as nr')
                    ->join('survey_responses_' . $this->surveyId . ' as sr', 'sr.survey_response', '=', 'nr.id')
                    ->where('nr.f' . $exploded[1], $parentId);

                $parentQuery = $applyCommonFilters($parentQuery);

                $parentCounts = $calculateCounts($parentQuery);

                $this->tableResults[$key] = [
                    'id' => $parentId,
                    'value' => DB::table('filter_hierarchy_' . $this->surveyId)
                        ->where('id', $parentId)
                        ->value('value'),

                    'promoterCount' => $parentCounts['promoterCount'],
                    'passiveCount' => $parentCounts['passiveCount'],
                    'dectratorCount' => $parentCounts['dectratorCount'],
                    'npsScore' => $parentCounts['npsScore']
                ];


                // Fetch Direct Children (eg. States under Zone)

                $stateRecords = DB::table('filter_hierarchy_' . $this->surveyId)
                    ->where('parent_id', $parentId)
                    ->select('id', 'value', 'level')
                    ->get();

                $stateSummary = [];

                foreach ($stateRecords as $state) {

                    $stateQuery = DB::table('survey_responses_nr_' . $this->surveyId . ' as nr')
                        ->join('survey_responses_' . $this->surveyId . ' as sr', 'sr.survey_response', '=', 'nr.id')
                        ->where('nr.f' . $state->level, $state->id);

                    $stateQuery = $applyCommonFilters($stateQuery);

                    $stateCounts = $calculateCounts($stateQuery);

                    // Fetch child under parent

                    $cityRecords = DB::table('filter_hierarchy_' . $this->surveyId)
                        ->where('parent_id', $state->id)
                        ->select('id', 'value', 'level')
                        ->get();

                    $citySummary = [];

                    foreach ($cityRecords as $city) {

                        $cityQuery = DB::table('survey_responses_nr_' . $this->surveyId . ' as nr')
                            ->join('survey_responses_' . $this->surveyId . ' as sr', 'sr.survey_response', '=', 'nr.id')
                            ->where('nr.f' . $city->level, $city->id);

                        $cityQuery = $applyCommonFilters($cityQuery);

                        $cityCounts = $calculateCounts($cityQuery);

                        $citySummary[] = [
                            'id' => $city->id,
                            'value' => $city->value,
                            'promoterCount' => $cityCounts['promoterCount'],
                            'passiveCount' => $cityCounts['passiveCount'],
                            'dectratorCount' => $cityCounts['dectratorCount'],
                            'npsScore' => $cityCounts['npsScore']
                        ];
                    }

                    // parent Summary + child

                    $stateSummary[] = [
                        'id' => $state->id,
                        'value' => $state->value,
                        'promoterCount' => $stateCounts['promoterCount'],
                        'passiveCount' => $stateCounts['passiveCount'],
                        'dectratorCount' => $stateCounts['dectratorCount'],
                        'npsScore' => $stateCounts['npsScore'],

                        // child inside parent
                        'childDataSummary' => $citySummary
                    ];
                }

                // Attach parent under child
                $this->tableResults[$key]['childDataSummary'] = $stateSummary;
            }
        }

    }

    public function updatedSelected()
    {
        if (!empty($this->start_date) && !empty($this->end_date)) {
            $this->applyFilters();
        }
    }

    public function updatedStartDate()
    {
        if (!empty($this->end_date)) {
            $this->applyFilters();
        }
    }

    public function updatedEndDate()
    {
        if (!empty($this->start_date)) {
            $this->applyFilters();
        }
    }

    public function getChildLevels($parentIds, &$hiddenLevels = [])
    {
        $children = DB::table('filter_hierarchy_' . $this->surveyId)->whereIn('parent_id', (array) $parentIds)->get();
        foreach ($children as $child) {
            $hiddenLevels[] = $child->level;
            $this->getChildLevels($child->id, $hiddenLevels);
        }
        return array_unique($hiddenLevels);
    }

    public function applyFilters()
    {
        $this->errorMessage = null;
        // validation: group filter must be selected
        if (empty($this->groupFilter)) {
            $this->errorMessage = "Please select Group Filter.";
            return;
        }

        // validation: both dates required
        if (empty($this->start_date) || empty($this->end_date)) {
            $this->errorMessage = "Please select Start Date and End Date.";
            return;
        }

        // validation: start date cannot be greater than end date
        if ($this->start_date > $this->end_date) {
            $this->errorMessage = "Start Date cannot be greater than End Date.";
            return;
        }

        $this->updatedGroupFilter($this->groupFilter);
    }

    public function resetFilters()
    {
        $this->reset(['groupFilter', 'selected', 'tableResults']);
        $this->hiddenLevels = [];
        $this->errorMessage = null;
        $this->isFilterSelected = 0;
    }
    public function render()
    {
        return view('livewire.filter-summary');
    }
}
