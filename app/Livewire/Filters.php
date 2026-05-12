<?php

namespace App\Livewire;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use App\Traits\CampaignSurveyService;

class Filters extends Component
{
    use CampaignSurveyService;

    public $start_date;
    public $end_date;
    public $campaignId;
    public $filters = [];
    public $selected = [];
    public $meta;
    protected $listeners = ['filtersApplied' => 'handleFilters'];

    public function mount($campaignId)
    {
        // $this->start_date = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->start_date = Carbon::now()->startOfMonth()->format('Y-01-d');
        $this->end_date   = Carbon::now()->format('Y-m-d');
        $this->campaignId = $campaignId;

        $data = CampaignSurveyService::getSurveyDataOrFail($campaignId);

        $surveyData = $data['surveyData'];
        $this->meta = $data['meta'];

        for ($i = 1; $i <= 10; $i++) {
            $filterKey = "filter_$i";
            if (!empty($this->meta->$filterKey)) {
                $values = DB::table('filter_hierarchy_' . $surveyData->survey_id)->where('level', $i)->whereNull('parent_id')->pluck('value', 'id');
                $this->filters[$i] = ['label' => $this->meta->$filterKey, 'level' => $i, 'values' => $values];
            }
        }

        $this->applyFilters();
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
        $this->dispatch('filtersApplied', [
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'filters' => $this->selected,
            'all_filters' => $this->filters
        ]);
    }

    public function resetFilters()
    {
        $this->reset(['start_date', 'end_date', 'selected']);
        $this->mount($this->campaignId); // reload filters
        $this->dispatch('filtersApplied', []);
    }

    public function render()
    {
        return view('livewire.filters');
    }

    // private function sortFilters() {
    private function sortFilters()
    {
        ksort($this->filters);
    }
}
