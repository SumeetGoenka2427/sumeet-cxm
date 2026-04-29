<?php

namespace App\Livewire\dashboard;

use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Filters extends Component
{
    public $selectedSurvey = null;
    public $month1;
    public $month2;
    public $category = null;
    public $campaignId = null;
    public $meta = null;

    public $filters = [];
    public $selected = [];

    protected $surveyData;

    public function mount($campaignId)
    {
        $this->campaignId = $campaignId;

        $this->month2 = Carbon::now()->format('Y-m');
        $this->month1 = Carbon::now()->subMonth()->format('Y-m');

        $this->surveyData = DB::table('campaign_survey')
            ->where('campaign_id', $campaignId)
            ->where('is_filter', 1)
            ->first();

        if (!$this->surveyData) return;

        $this->meta = DB::table('metadata_fields')
            ->where('survey_id', $this->surveyData->survey_id)
            ->first();

        if (!$this->meta) return;

        for ($i = 1; $i <= 10; $i++) {
            $filterKey = "filter_$i";

            if (!empty($this->meta->$filterKey)) {

                $values = DB::table('filter_hierarchy_' . $this->surveyData->survey_id)
                    ->where('level', $i)
                    ->whereNull('parent_id')
                    ->pluck('value', 'id');

                $this->filters[$i] = [
                    'label' => $this->meta->$filterKey,
                    'level' => $i,
                    'values' => $values
                ];
            }
        }
    }

    public function updatedSelected($value, $key)
    {
        if (!$value || !$this->surveyData) return;

        $level = (int) $key;

        foreach ($this->filters as $lvl => $filter) {
            if ($lvl > $level) {
                unset($this->selected[$lvl]);
            }
        }

        $children = DB::table('filter_hierarchy_' . $this->surveyData->survey_id)
            ->where('parent_id', $value)
            ->get();

        if ($children->isEmpty()) return;

        $grouped = $children->groupBy('level');

        foreach ($grouped as $lvl => $items) {
            if (isset($this->filters[$lvl])) {
                $this->filters[$lvl]['values'] = $items->pluck('value', 'id');
            }
        }
    }

    public function applyFilters()
    {
        $this->dispatch('filtersUpdated', [
            'survey' => $this->selectedSurvey,
            'month1' => $this->month1,
            'month2' => $this->month2,
            'category' => $this->category,
            'filters' => $this->selected
        ]);
    }

    public function render()
    {
        return view('livewire.dashboard.filters');
    }
}
