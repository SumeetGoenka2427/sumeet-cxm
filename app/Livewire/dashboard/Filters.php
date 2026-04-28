<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Filters extends Component
{
    public $selectedSurvey = null;
    public $month1;
    public $month2;
    public $category = null;

    public function mount($campaignId)
    {
        $this->campaignId = $campaignId;
        $this->month2 = Carbon::now()->format('Y-m');
        $this->month1 = Carbon::now()->subMonth()->format('Y-m');
        $surveyData = DB::table('campaign_survey')->where('campaign_id', $campaignId)->where('is_filter', 1)->first();
        $this->meta = DB::table('metadata_fields')->where('survey_id', $surveyData->survey_id)->first();
        if (!$this->meta) return;
        for ($i = 1; $i <= 10; $i++) {
            $filterKey = "filter_$i";
            if (!empty($this->meta->$filterKey)) {
                $values = DB::table('filter_hierarchy_' . $surveyData->survey_id)->where('level', $i)->whereNull('parent_id')->pluck('value', 'id');
                $this->filters[$i] = ['label' => $this->meta->$filterKey, 'level' => $i, 'values' => $values];
            }
        }
    }

    public function updatedSelected($value, $key)
    {
        $surveyData = DB::table('campaign_survey')->where('campaign_id', $this->campaignId)->where('is_filter', 1)->first();
        $children = DB::table('filter_hierarchy_' . $surveyData->survey_id)->where('parent_id', $value)->get();
        if ($children->isEmpty()) {
            return;
        }
        $grouped = $children->groupBy('level');
        foreach ($grouped as $level => $items) {
            unset($this->selected[$level]);
            if (isset($this->filters[$level])) {
                $this->filters[$level]['values'] = $items->pluck('value', 'id');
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
        ]);
    }

    public function render()
    {
        return view('livewire.dashboard.filters');
    }
}
