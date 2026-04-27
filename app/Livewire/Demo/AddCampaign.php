<?php

namespace App\Livewire\Demo;

use App\Models\Campaign;
use App\Models\CampaignSurvey;
use App\Models\Survey;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AddCampaign extends Component
{
    public $campaign_name;
    public $status = 'active';
    public $selectedSurveys = []; // Store as [id => name]
    public $searchTerm = '';
    public $campaigns = [];
    public $surveys = [];
    public $selectedCampaignSurveys = [];
    public $tempSelectedSurveys = [];
    public $selectedFilterSurvey = null;
    public $campaign_id;
    public $surveyType;
    public $isEdit = false;
    public $showModal = false;

    public function openModal($camId)
    {
        $this->campaign_id = $camId;

        $campaignData = Campaign::find($camId);

        $this->selectedSurveys = CampaignSurvey::where('campaign_id', $camId)
            ->pluck('survey_id')
            ->toArray();

        $this->tempSelectedSurveys = $this->selectedSurveys;

        $assignedSurveyIds = CampaignSurvey::where('campaign_id', '!=', $camId)
            ->pluck('survey_id')
            ->toArray();

        $query = Survey::where('client_id', Auth::id())
            ->where('is_published', '1')
            ->whereNotIn('id', $assignedSurveyIds);

        if (strtolower($campaignData->type) !== 'journey') {
            $query->whereHas('questions', function ($q) use ($campaignData) {
                $q->where('type', strtolower($campaignData->type));
            });
        }
        $this->selectedFilterSurvey = CampaignSurvey::where('campaign_id', $camId)
            ->where('is_filter', 1)
            ->value('survey_id');
        // dd($this->selectedFilterSurvey);
        $this->surveys = $query->pluck('name', 'id')->toArray();

        $this->showModal = true;
    }
    public function closeModal()
    {
        $this->showModal = false;
        $this->searchTerm = '';
    }

    public function mount()
    {

        $this->loadCampaigns();
    }

    public function getSurveysProperty()
    {
        $query = Survey::where('client_id', Auth::id());

        if ($this->searchTerm) {
            $query->where('name', 'like', '%' . $this->searchTerm . '%');
        }

        $assignedSurveyIds = DB::table('campaign_survey')
            ->pluck('survey_id')
            ->toArray();

        if ($this->isEdit && $this->campaign_id) {
            $currentCampaignSurveyIds = DB::table('campaign_survey')
                ->where('campaign_id', $this->campaign_id)
                ->pluck('survey_id')
                ->toArray();

            $assignedSurveyIds = array_diff($assignedSurveyIds, $currentCampaignSurveyIds);
        }

        $selectedIds = array_keys($this->selectedSurveys);
        $excludeIds = array_merge($assignedSurveyIds, $selectedIds);

        if (!empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        return $query->pluck('name', 'id')->toArray();
    }

    public function addSurvey($id)
    {
        if (!isset($this->selectedSurveys[$id])) {
            $this->selectedSurveys[$id] = $id;
        }
    }

    public function saveSurveys()
    {
        $this->validate([
            'campaign_name' => 'required|string|max:255',
        ]);

        $campaign = Campaign::create([
            'campaign_name' => $this->campaign_name,
            'status' => $this->status,
            'type' => $this->surveyType,
            'client_id' => Auth::id(),
        ]);

        $this->js("toastr.success('Campaign created successfully.')");

        $this->resetForm();
        $this->loadCampaigns();
    }

    public function loadCampaigns()
    {
        $this->campaigns = Campaign::where('client_id', Auth::id())
            ->orderByDesc('id')
            ->get();
    }

    public function save()
    {
        try {
            CampaignSurvey::where('campaign_id', $this->campaign_id)->delete();

            if (!empty($this->tempSelectedSurveys)) {
                $insertData = [];

                foreach ($this->tempSelectedSurveys as $surveyId) {
                    $insertData[] = [
                        'campaign_id' => $this->campaign_id,
                        'survey_id' => $surveyId,
                        'is_filter' => $this->selectedFilterSurvey == $surveyId ? 1 : 0,

                    ];
                }

                CampaignSurvey::insert($insertData);
            }

            $this->js("toastr.success('Campaign updated successfully.')");

            $this->resetForm();
            $this->closeModal();
            $this->loadCampaigns();
        } catch (\Exception $e) {
            session()->flash('error', 'Error: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $campaign = Campaign::where('id', $id)
            ->where('client_id', Auth::id())
            ->first();

        if (!$campaign) return;

        $this->campaign_id = $campaign->id;
        $this->campaign_name = $campaign->campaign_name;
        $this->surveyType = $campaign->type;
        $this->status = $campaign->status;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate([
            'campaign_name' => 'required|string|max:255',
        ]);
        try {
            $campaign = Campaign::where('id', $this->campaign_id)
                ->where('client_id', Auth::id())
                ->first();

            if ($campaign) {
                $campaign->update([
                    'campaign_name' => $this->campaign_name,
                    'status' => $this->status,
                    'type' => $this->surveyType,
                ]);

                $this->js("toastr.success('Campaign updated successfully.')");
            }

            $this->resetForm();
            $this->loadCampaigns();
        } catch (\Exception $e) {
            session()->flash('error', 'Error updating campaign: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $campaign = Campaign::where('id', $id)
                ->where('client_id', Auth::id())
                ->first();

            if ($campaign) {
                // Delete relationships (cascade will handle this)
                DB::table('campaign_survey')
                    ->where('campaign_id', $id)
                    ->delete();

                $campaign->delete();

                session()->flash('message', 'Campaign deleted successfully.');
                $this->loadCampaigns();
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Error deleting campaign: ' . $e->getMessage());
        }
    }
    public function toggleSurvey($id)
    {
        $selected = collect($this->tempSelectedSurveys ?? []);

        if ($selected->contains($id)) {
            $this->tempSelectedSurveys = $selected
                ->reject(fn($item) => $item == $id)
                ->values()
                ->toArray();

            // ✅ reset filter if removed
            if ($this->selectedFilterSurvey == $id) {
                $this->selectedFilterSurvey = null;
            }
        } else {
            $this->tempSelectedSurveys = $selected
                ->push($id)
                ->unique()
                ->values()
                ->toArray();
        }
    }
    public function removeSurveyFromCampaign($campaignId, $surveyId)
    {
        try {
            DB::table('campaign_survey')
                ->where('campaign_id', $campaignId)
                ->where('survey_id', $surveyId)
                ->delete();

            session()->flash('message', 'Survey removed from campaign.');
            $this->loadCampaigns();
        } catch (\Exception $e) {
            session()->flash('error', 'Error removing survey: ' . $e->getMessage());
        }
    }

    public function resetForm()
    {
        $this->campaign_id = null;
        $this->campaign_name = '';
        $this->status = 'active';
        $this->surveyType = '';
        $this->isEdit = false;
        $this->selectedSurveys = [];
        $this->searchTerm = '';
    }

    public function render()
    {
        return view('livewire.demo.add-campaign');
    }
}
