<?php

namespace App\Livewire\Demo;

use App\Models\Survey;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AddCampaign extends Component
{
    public $campaign_name;
    public $survey_id;
    public $status = 'active';

    public $surveys = [];
    public $campaigns = [];

    public $campaign_id;
    public $isEdit = false;

    public function mount()
    {
        $this->surveys = Survey::where('client_id', Auth::id())
            ->pluck('name', 'id')
            ->toArray();

        $this->loadCampaigns();
    }

    public function loadCampaigns()
    {
        $this->campaigns = DB::table('campaigns')
            ->where('campaigns.client_id', Auth::id())
            ->join('surveys', 'campaigns.survey_id', '=', 'surveys.id')
            ->select('campaigns.*', 'surveys.name as survey_name')
            ->orderByDesc('campaigns.id')
            ->get();
    }

    public function save()
    {
        $this->validate([
            'campaign_name' => 'required|string|max:255',
            'survey_id' => 'required|exists:surveys,id',
        ]);

        $name = $this->campaign_name; // store before reset

        DB::table('campaigns')->insert([
            'campaign_name' => $this->campaign_name,
            'survey_id' => $this->survey_id,
            'status' => $this->status,
            'client_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->resetForm();
        $this->loadCampaigns();
    }

    public function edit($id)
    {
        $campaign = DB::table('campaigns')
            ->where('id', $id)
            ->where('client_id', Auth::id())
            ->first();

        if (!$campaign) return;

        $this->campaign_id = $campaign->id;
        $this->campaign_name = $campaign->campaign_name;
        $this->survey_id = $campaign->survey_id;
        $this->status = $campaign->status;

        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate([
            'campaign_name' => 'required|string|max:255',
            'survey_id' => 'required|exists:surveys,id',
        ]);

        DB::table('campaigns')
            ->where('id', $this->campaign_id)
            ->where('client_id', Auth::id()) // security fix
            ->update([
                'campaign_name' => $this->campaign_name,
                'survey_id' => $this->survey_id,
                'status' => $this->status,
                'updated_at' => now(),
            ]);

        $this->resetForm();
        $this->loadCampaigns();
    }

    public function resetForm()
    {
        $this->campaign_id = null;
        $this->campaign_name = '';
        $this->survey_id = '';
        $this->status = 'active';
        $this->isEdit = false;
    }

    public function render()
    {
        return view('livewire.demo.add-campaign');
    }
}
