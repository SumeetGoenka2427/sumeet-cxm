<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Filters extends Component {
    public $start_date;
    public $end_date;
    public $campaignId;
    public $filters = [];
    public $selected = [];
    public $meta;

    public function mount($campaignId) {
        $this->campaignId = $campaignId;
        $surveyData = DB::table('campaign_survey')->where('campaign_id', $campaignId)->where('is_filter', 1)->first();
        $this->meta = DB::table('metadata_fields')->where('survey_id', $surveyData->survey_id)->first();
        if (!$this->meta) return;
        for ($i = 1; $i <= 10; $i++) {
            $filterKey = "filter_$i";
            if (!empty($this->meta->$filterKey)) {
                $values = DB::table('filter_hierarchy_'.$surveyData->survey_id)->where('level', $i)->whereNull('parent_id')->pluck('value', 'id');
                $this->filters[$i] = ['label' => $this->meta->$filterKey, 'level' => $i, 'values' => $values ];
            }
        }
    }

    public function updatedSelected($value, $key) {
        $level = (int) $key;
        $surveyData = DB::table('campaign_survey')->where('campaign_id', $this->campaignId)->where('is_filter', 1)->first();
        $nextLevel = $level + 1;
        unset($this->selected[$nextLevel]);
        $children = DB::table('filter_hierarchy_'.$surveyData->survey_id)->where('level', $nextLevel)->where('parent_id', $value)->pluck('value', 'id');
        if ($children->count()) {
            if (isset($this->filters[$nextLevel])) {
                $this->filters[$nextLevel]['values'] = $children;
            }
        } else {
            if (isset($this->filters[$nextLevel])) {
                $this->filters[$nextLevel]['values'] = collect([]);
            }
        }
    }

    public function applyFilters() {
        $this->dispatch('filtersApplied', [
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'filters' => $this->selected
        ]);
    }

    public function resetFilters() {
        $this->reset(['start_date', 'end_date', 'selected']);
        $this->mount($this->campaignId); // reload filters
        $this->dispatch('filtersApplied', []);
    }

    public function render() {
        return view('livewire.filters');
    }

    private function sortFilters() {
        ksort($this->filters); 
    }
}