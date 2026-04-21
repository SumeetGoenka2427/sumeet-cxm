<?php

namespace App\Livewire\Demo;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CampaingnSummary extends Component
{
    public $campaigns = [];

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->campaigns = DB::table('campaigns')
            ->where('campaigns.client_id', Auth::id())
            ->leftJoin('surveys', 'campaigns.survey_id', '=', 'surveys.id')
            ->select(
                'campaigns.id',
                'campaigns.campaign_name',
                'surveys.name as survey_name'
            )
            ->orderByDesc('campaigns.id')
            ->get()
            ->map(function ($item) {
                $item->total_triggered = 12500;
                $item->total_response = 3420;

                $item->response_rate = round(
                    ($item->total_response / $item->total_triggered) * 100,
                    1
                );

                return $item;
            });
    }

    public function render()
    {
        return view('livewire.demo.campaingn-summary');
    }
}
