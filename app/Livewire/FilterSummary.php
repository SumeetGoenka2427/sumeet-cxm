<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\MetadataField;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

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


    public function mount($campaignId)
    {
        $this->campaignId = $campaignId;
        $surveyData = DB::table('campaign_survey')->where('campaign_id', $campaignId)->where('is_filter', 1)->first();
        $this->surveyId = $surveyData->survey_id;
        $this->meta = DB::table('metadata_fields')->where('survey_id', $surveyData->survey_id)->first();
        if (!$this->meta) return;
        $this->getParentFilters();
        for ($i = 1; $i <= 10; $i++) {
            $filterKey = "filter_$i";
            if (!empty($this->meta->$filterKey)) {
                $values = DB::table('filter_hierarchy_' . $surveyData->survey_id)->where('level', $i)->whereNull('parent_id')->pluck('value', 'id');
                $this->filters[$i] = ['label' => $this->meta->$filterKey, 'level' => $i, 'values' => $values];
            }
        }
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

    public function updatedGroupFilter($value)
    {
        // dd($value);
        //  $this->start_date = $data['start_date'] ?? null;

        $this->tableResults = [];
        $this->hiddenLevels = [];
        $selectedLevel = (int) str_replace('filter_', '', $value);
        $this->hiddenLevels[] = $selectedLevel;
        $parentIds = DB::table('filter_hierarchy_' . $this->surveyId)->where('level', $selectedLevel)->pluck('id')->toArray();
        $childLevels = $this->getChildLevels($parentIds);
        $this->hiddenLevels = array_unique(array_merge($this->hiddenLevels, $childLevels));
        $exploded = explode('_', $value);
        $hierarchyTable = DB::table('filter_hierarchy_' . $this->surveyId)->where('level', $exploded[1])->pluck('id')->toArray();
        $npsQuestion = DB::table('questions')->where('survey_id', $this->surveyId)->where('type', 'nps')->select('slug')->first();
        foreach ($hierarchyTable as $key => $value) {
            $baseQuery = DB::table('survey_responses_nr_' . $this->surveyId . ' as nr')
                ->join('survey_responses_' . $this->surveyId . ' as sr', 'sr.survey_response', '=', 'nr.id')->where('nr.f' . $exploded[1], $value);
            foreach ($this->selected as $level => $selectedValue) {
                if (!empty($selectedValue)) {
                    $baseQuery->where('nr.f' . $level, $selectedValue);
                }
            }
            $promoterCount = (clone $baseQuery)->where('sr.' . $npsQuestion->slug, '>=', 9)->count();
            $passiveCount = (clone $baseQuery)->whereBetween('sr.' . $npsQuestion->slug, [7, 8])->count();
            $dectratorCount = (clone $baseQuery)->where('sr.' . $npsQuestion->slug, '<=', 6)->count();
            $totalResponses = $promoterCount + $passiveCount + $dectratorCount;
            $npsScore = $totalResponses > 0  ? round((($promoterCount - $dectratorCount) / $totalResponses) * 100) : 0;
            $this->tableResults[$key] = [
                'id' => $value,
                'value' => DB::table('filter_hierarchy_' . $this->surveyId)->where('id', $value)->value('value'),
                'promoterCount' => $promoterCount,
                'passiveCount' => $passiveCount,
                'dectratorCount' => $dectratorCount,
                'npsScore' => $npsScore
            ];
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
        $this->updatedGroupFilter($this->groupFilter);
    }

    public function resetFilters()
    {
        $this->reset(['groupFilter', 'selected', 'tableResults']);
    }
    public function render()
    {
        return view('livewire.filter-summary');
    }
}
