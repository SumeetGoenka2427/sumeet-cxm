<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\MetadataField;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;
use Carbon\Carbon;
use App\Exports\DeepDiveNpsSummaryExport;
use Maatwebsite\Excel\Facades\Excel;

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


    // MOUNT

    public function mount($campaignId)
    {
        $this->start_date = Carbon::now()->startOfYear()->format('Y-m-d');
        $this->end_date   = Carbon::now()->format('Y-m-d');

        $this->campaignId = $campaignId;
        $surveyData = DB::table('campaign_survey')
            ->where('campaign_id', $campaignId)
            ->where('is_filter', 1)
            ->first();

        $this->surveyId = $surveyData->survey_id;

        $this->meta = DB::table('metadata_fields')
            ->where('survey_id', $surveyData->survey_id)
            ->first();

        if (!$this->meta) return;

        $fdata =   $this->getParentFilters();


        for ($i = 1; $i <= 10; $i++) {
            $filterKey = "filter_$i";

            if (!empty($this->meta->$filterKey)) {
                $values = DB::table('filter_hierarchy_' . $surveyData->survey_id)
                    ->where('level', $i)
                    // ->whereNull('parent_id')
                    ->pluck('value', 'id');

                $this->filters[$i] = [
                    'label' => $this->meta->$filterKey,
                    'level' => $i,
                    'values' => $values
                ];
            }
        }
    }


    // LIVEWIRE LIFECYCLE HOOKS

    public function updatedGroupFilter($value)
    {
        if (empty($value) || $value == "" || $value == null) {
            $this->isFilterSelected = 0;
            $this->resetFilters();
            return;
        }

        $this->isFilterSelected = 1;
        $this->tableResults = [];
        $this->hiddenLevels = [];

        // Selected group level (example: filter_1 => 1)
        $selectedLevel = (int) str_replace('filter_', '', $value);
        $this->hiddenLevels[] = $selectedLevel;

        // Get parent ids (top level)
        $parentIds = DB::table('filter_hierarchy_' . $this->surveyId)
            ->where('level', $selectedLevel)
            ->pluck('id')
            ->toArray();

        // Get all child levels
        $childLevels = $this->getChildLevels($parentIds);
        $this->hiddenLevels = array_unique(array_merge($this->hiddenLevels, $childLevels));

        $exploded = explode('_', $value);

        // Get all ids of selected group level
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

        // Apply common filters
        $applyCommonFilters = function ($query) {
            // Date filter
            if (!empty($this->start_date) && !empty($this->end_date)) {
                $query->whereBetween("sr.created_at", [
                    $this->start_date . " 00:00:00",
                    $this->end_date . " 23:59:59"
                ]);
            }

            // Extra filters
            foreach ($this->selected as $level => $selectedValue) {
                if (!empty($selectedValue)) {
                    $query->where('nr.f' . $level, $selectedValue);
                }
            }

            return $query;
        };

        // Calculate counts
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

        // MAIN LOOP (only parent data)
        foreach ($hierarchyTable as $key => $parentId) {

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
                'npsScore' => $parentCounts['npsScore'],

                // ✅ lazy loading fields
                'childDataSummary' => null,
                'childLoaded' => false
            ];
        }
    }

    public function loadChildData($parentId, $index)
    {
        if (!isset($this->tableResults[$index])) return;

        // if already loaded then skip
        if ($this->tableResults[$index]['childLoaded'] === true) {
            return;
        }

        $npsSlug = DB::table('questions')
            ->where('survey_id', $this->surveyId)
            ->where('type', 'nps')
            ->value('slug');

        $applyCommonFilters = function ($query) {
            if (!empty($this->start_date) && !empty($this->end_date)) {
                $query->whereBetween("sr.created_at", [
                    $this->start_date . " 00:00:00",
                    $this->end_date . " 23:59:59"
                ]);
            }

            foreach ($this->selected as $level => $selectedValue) {
                if (!empty($selectedValue)) {
                    $query->where('nr.f' . $level, $selectedValue);
                }
            }

            return $query;
        };

        $calculateCounts = function ($query) use ($npsSlug) {
            $promoterCount  = (clone $query)->where("sr.$npsSlug", '>=', 9)->count();
            $passiveCount   = (clone $query)->whereBetween("sr.$npsSlug", [7, 8])->count();
            $dectratorCount = (clone $query)->where("sr.$npsSlug", '<=', 6)->count();

            $totalResponses = $promoterCount + $passiveCount + $dectratorCount;

            $npsScore = $totalResponses > 0
                ? round((($promoterCount - $dectratorCount) / $totalResponses) * 100)
                : 0;

            return [
                'promoterCount' => $promoterCount,
                'passiveCount' => $passiveCount,
                'dectratorCount' => $dectratorCount,
                'npsScore' => $npsScore
            ];
        };

        // fetch states under parent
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

            // fetch cities under state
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

            $stateSummary[] = [
                'id' => $state->id,
                'value' => $state->value,
                'promoterCount' => $stateCounts['promoterCount'],
                'passiveCount' => $stateCounts['passiveCount'],
                'dectratorCount' => $stateCounts['dectratorCount'],
                'npsScore' => $stateCounts['npsScore'],
                'childDataSummary' => $citySummary
            ];
        }

        // attach child data
        $this->tableResults[$index]['childDataSummary'] = $stateSummary;
        $this->tableResults[$index]['childLoaded'] = true;
    }

    public function updatedSelected($value, $key)
    {
        // $key = level number (like 2,3,4)
        $currentLevel = (int) $key;

        // if user cleared selection
        if (empty($value)) {
            // reset all lower levels selections
            for ($i = $currentLevel + 1; $i <= 10; $i++) {
                unset($this->selected[$i]);
            }

            // reload full dropdown options (default)
            $this->reloadAllFilters();
            return;
        }

        // get child records for selected value
        $children = DB::table('filter_hierarchy_' . $this->surveyId)
            ->where('parent_id', $value)
            ->get();

        if ($children->isEmpty()) {
            return;
        }

        // group children by their level
        $grouped = $children->groupBy('level');

        foreach ($grouped as $level => $items) {

            // clear old selected values for next level
            unset($this->selected[$level]);

            // update dropdown values for that level
            if (isset($this->filters[$level])) {
                $this->filters[$level]['values'] = $items->pluck('value', 'id');
            }
        }

        // clear all levels after updated ones
        for ($i = $currentLevel + 2; $i <= 10; $i++) {
            unset($this->selected[$i]);
        }
    }

    private function reloadAllFilters()
    {
        for ($i = 1; $i <= 10; $i++) {
            $filterKey = "filter_$i";

            if (!empty($this->meta->$filterKey)) {
                $values = DB::table('filter_hierarchy_' . $this->surveyId)
                    ->where('level', $i)
                    ->pluck('value', 'id');

                $this->filters[$i]['values'] = $values;
            }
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


    // MAIN METHODS

    public function applyFilters()
    {
        $this->errorMessage = null;

        if (empty($this->groupFilter)) {
            $this->errorMessage = "Please select Group Filter.";
            return;
        }

        if (empty($this->start_date) || empty($this->end_date)) {
            $this->errorMessage = "Please select Start Date and End Date.";
            return;
        }

        if ($this->start_date > $this->end_date) {
            $this->errorMessage = "Start Date cannot be greater than End Date.";
            return;
        }

        $this->updatedGroupFilter($this->groupFilter);
    }

    public function resetFilters()
    {
        $this->reset(['groupFilter', 'selected', 'tableResults']);
        $this->reloadAllFilters();
        $this->hiddenLevels = [];
        $this->errorMessage = null;
        $this->isFilterSelected = 0;
    }


    // HELPER METHODS

    public function getParentFilters()
    {
        $filterLevels = DB::table('filter_hierarchy_' . $this->surveyId)
            ->whereNull('parent_id')
            ->groupBy('level')
            ->pluck('level')
            ->toArray();

        $filterData = MetadataField::where('survey_id', $this->surveyId)->first()->toArray();

        $this->filterData = collect($filterData)->filter(function ($value, $key) use ($filterLevels) {
            if (
                str_starts_with($key, 'filter_') &&
                !str_contains($key, 'validation') &&
                !is_null($value) &&
                $value !== ''
            ) {
                $level = (int) str_replace('filter_', '', $key);
                return in_array($level, $filterLevels);
            }

            return false;
        })->toArray();

        return $this->filterData;
    }

    public function getChildLevels($parentIds, &$hiddenLevels = [])
    {
        $children = DB::table('filter_hierarchy_' . $this->surveyId)
            ->whereIn('parent_id', (array) $parentIds)
            ->get();

        foreach ($children as $child) {
            $hiddenLevels[] = $child->level;
            $this->getChildLevels($child->id, $hiddenLevels);
        }

        return array_unique($hiddenLevels);
    }

    public function downloadDeepDiveNpsSummaryExcel()
    {
        if (!$this->isFilterSelected) {
            $this->errorMessage = "Please apply filters first.";
            return;
        }

        // Load full summary (parent -> child -> city)
        $fullSummary = $this->getFullDeepDiveSummaryData();

        $fileName = "Deep_Dive_NPS_Summary_" . now()->format('Y-m-d_H-i-s') . ".xlsx";

        return Excel::download(new DeepDiveNpsSummaryExport($fullSummary), $fileName);
    }

    // private function getFullDeepDiveSummaryData()
    // {
    //     $value = $this->groupFilter;

    //     if (empty($value)) {
    //         return [];
    //     }

    //     $selectedLevel = (int) str_replace('filter_', '', $value);

    //     $exploded = explode('_', $value);

    //     $hierarchyTable = DB::table('filter_hierarchy_' . $this->surveyId)
    //         ->where('level', $exploded[1])
    //         ->pluck('id')
    //         ->toArray();

    //     $npsSlug = DB::table('questions')
    //         ->where('survey_id', $this->surveyId)
    //         ->where('type', 'nps')
    //         ->value('slug');

    //     $applyCommonFilters = function ($query) {
    //         if (!empty($this->start_date) && !empty($this->end_date)) {
    //             $query->whereBetween("sr.created_at", [
    //                 $this->start_date . " 00:00:00",
    //                 $this->end_date . " 23:59:59"
    //             ]);
    //         }

    //         foreach ($this->selected as $level => $selectedValue) {
    //             if (!empty($selectedValue)) {
    //                 $query->where('nr.f' . $level, $selectedValue);
    //             }
    //         }

    //         return $query;
    //     };

    //     $calculateCounts = function ($query) use ($npsSlug) {

    //         $promoterCount  = (clone $query)->where("sr.$npsSlug", '>=', 9)->count();
    //         $passiveCount   = (clone $query)->whereBetween("sr.$npsSlug", [7, 8])->count();
    //         $dectratorCount = (clone $query)->where("sr.$npsSlug", '<=', 6)->count();

    //         $totalResponses = $promoterCount + $passiveCount + $dectratorCount;

    //         $npsScore = $totalResponses > 0
    //             ? round((($promoterCount - $dectratorCount) / $totalResponses) * 100)
    //             : 0;

    //         return [
    //             'promoterCount'  => $promoterCount,
    //             'passiveCount'   => $passiveCount,
    //             'dectratorCount' => $dectratorCount,
    //             'npsScore'       => $npsScore
    //         ];
    //     };

    //     $tableResults = [];

    //     foreach ($hierarchyTable as $key => $parentId) {

    //         // Parent Query
    //         $parentQuery = DB::table('survey_responses_nr_' . $this->surveyId . ' as nr')
    //             ->join('survey_responses_' . $this->surveyId . ' as sr', 'sr.survey_response', '=', 'nr.id')
    //             ->where('nr.f' . $exploded[1], $parentId);

    //         $parentQuery = $applyCommonFilters($parentQuery);
    //         $parentCounts = $calculateCounts($parentQuery);

    //         $parentValue = DB::table('filter_hierarchy_' . $this->surveyId)
    //             ->where('id', $parentId)
    //             ->value('value');

    //         $stateRecords = DB::table('filter_hierarchy_' . $this->surveyId)
    //             ->where('parent_id', $parentId)
    //             ->select('id', 'value', 'level')
    //             ->get();

    //         $stateSummary = [];

    //         foreach ($stateRecords as $state) {

    //             $stateQuery = DB::table('survey_responses_nr_' . $this->surveyId . ' as nr')
    //                 ->join('survey_responses_' . $this->surveyId . ' as sr', 'sr.survey_response', '=', 'nr.id')
    //                 ->where('nr.f' . $state->level, $state->id);

    //             $stateQuery = $applyCommonFilters($stateQuery);
    //             $stateCounts = $calculateCounts($stateQuery);

    //             $cityRecords = DB::table('filter_hierarchy_' . $this->surveyId)
    //                 ->where('parent_id', $state->id)
    //                 ->select('id', 'value', 'level')
    //                 ->get();

    //             $citySummary = [];

    //             foreach ($cityRecords as $city) {

    //                 $cityQuery = DB::table('survey_responses_nr_' . $this->surveyId . ' as nr')
    //                     ->join('survey_responses_' . $this->surveyId . ' as sr', 'sr.survey_response', '=', 'nr.id')
    //                     ->where('nr.f' . $city->level, $city->id);

    //                 $cityQuery = $applyCommonFilters($cityQuery);
    //                 $cityCounts = $calculateCounts($cityQuery);

    //                 $citySummary[] = [
    //                     'id' => $city->id,
    //                     'value' => $city->value,
    //                     'promoterCount' => $cityCounts['promoterCount'],
    //                     'passiveCount' => $cityCounts['passiveCount'],
    //                     'dectratorCount' => $cityCounts['dectratorCount'],
    //                     'npsScore' => $cityCounts['npsScore']
    //                 ];
    //             }

    //             $stateSummary[] = [
    //                 'id' => $state->id,
    //                 'value' => $state->value,
    //                 'promoterCount' => $stateCounts['promoterCount'],
    //                 'passiveCount' => $stateCounts['passiveCount'],
    //                 'dectratorCount' => $stateCounts['dectratorCount'],
    //                 'npsScore' => $stateCounts['npsScore'],
    //                 'childDataSummary' => $citySummary
    //             ];
    //         }

    //         $tableResults[] = [
    //             'id' => $parentId,
    //             'value' => $parentValue,
    //             'promoterCount' => $parentCounts['promoterCount'],
    //             'passiveCount' => $parentCounts['passiveCount'],
    //             'dectratorCount' => $parentCounts['dectratorCount'],
    //             'npsScore' => $parentCounts['npsScore'],
    //             'childDataSummary' => $stateSummary
    //         ];
    //     }

    //     return $tableResults;
    // }

    private function getFullDeepDiveSummaryData()
    {
        $value = $this->groupFilter;

        if (empty($value)) {
            return [
                'applied_filters' => [],
                'summary' => []
            ];
        }

        $exploded = explode('_', $value);

        $groupByLevel = (int) $exploded[1];

        // ✅ Build Applied Filters Text
        $appliedFilters = [];

        $appliedFilters[] = [
            'label' => 'Start Date',
            'value' => $this->start_date
        ];

        $appliedFilters[] = [
            'label' => 'End Date',
            'value' => $this->end_date
        ];

        $appliedFilters[] = [
            'label' => 'Group By',
            'value' => $this->filters[$groupByLevel]['label'] ?? ('Filter ' . $groupByLevel)
        ];

        // ✅ Selected child filters show in excel
        foreach ($this->selected as $level => $selectedId) {
            if (!empty($selectedId)) {

                $filterLabel = $this->filters[$level]['label'] ?? ('Filter ' . $level);

                $selectedValue = DB::table('filter_hierarchy_' . $this->surveyId)
                    ->where('id', $selectedId)
                    ->value('value');

                $appliedFilters[] = [
                    'label' => $filterLabel,
                    'value' => $selectedValue
                ];
            }
        }

        // ----------------------------
        // SUMMARY DATA SAME AS BEFORE
        // ----------------------------
        $hierarchyTable = DB::table('filter_hierarchy_' . $this->surveyId)
            ->where('level', $groupByLevel)
            ->pluck('id')
            ->toArray();

        $npsSlug = DB::table('questions')
            ->where('survey_id', $this->surveyId)
            ->where('type', 'nps')
            ->value('slug');

        $applyCommonFilters = function ($query) {
            if (!empty($this->start_date) && !empty($this->end_date)) {
                $query->whereBetween("sr.created_at", [
                    $this->start_date . " 00:00:00",
                    $this->end_date . " 23:59:59"
                ]);
            }

            foreach ($this->selected as $level => $selectedValue) {
                if (!empty($selectedValue)) {
                    $query->where('nr.f' . $level, $selectedValue);
                }
            }

            return $query;
        };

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

        $tableResults = [];

        foreach ($hierarchyTable as $key => $parentId) {

            $parentQuery = DB::table('survey_responses_nr_' . $this->surveyId . ' as nr')
                ->join('survey_responses_' . $this->surveyId . ' as sr', 'sr.survey_response', '=', 'nr.id')
                ->where('nr.f' . $groupByLevel, $parentId);

            $parentQuery = $applyCommonFilters($parentQuery);
            $parentCounts = $calculateCounts($parentQuery);

            $parentValue = DB::table('filter_hierarchy_' . $this->surveyId)
                ->where('id', $parentId)
                ->value('value');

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

                $stateSummary[] = [
                    'id' => $state->id,
                    'value' => $state->value,
                    'promoterCount' => $stateCounts['promoterCount'],
                    'passiveCount' => $stateCounts['passiveCount'],
                    'dectratorCount' => $stateCounts['dectratorCount'],
                    'npsScore' => $stateCounts['npsScore'],
                    'childDataSummary' => $citySummary
                ];
            }

            $tableResults[] = [
                'id' => $parentId,
                'value' => $parentValue,
                'promoterCount' => $parentCounts['promoterCount'],
                'passiveCount' => $parentCounts['passiveCount'],
                'dectratorCount' => $parentCounts['dectratorCount'],
                'npsScore' => $parentCounts['npsScore'],
                'childDataSummary' => $stateSummary
            ];
        }

        return [
            'applied_filters' => $appliedFilters,
            'summary' => $tableResults
        ];
    }


    // RENDER

    public function render()
    {
        return view('livewire.filter-summary');
    }
}
