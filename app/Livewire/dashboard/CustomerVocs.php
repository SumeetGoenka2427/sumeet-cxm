<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\VocAlert;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class CustomerVocs extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $sort = 'DESC';
    public $category;
    public $selectedCategory = null;
    public $selectedSubCategory = null;
    public $campaignId = null;

    public $start_date = null;
    public $end_date = null;

    public $showModal = false;
    public $actionType = 'task';
    public $oldestDate = null;
    public $surveyIds = [];
    public $selectedSentiment = null;

    public function mount($campaignId = null)
    {
        $this->campaignId = $campaignId;
        $this->surveyIds = DB::table('campaign_survey')
            ->where('campaign_id', $this->campaignId)
            ->where('is_filter', 1)
            ->pluck('survey_id')
            ->toArray();

        $this->oldestDate = VocAlert::whereIn('survey_id', $this->surveyIds)
            ->min(DB::raw('DATE(created_at)'));

        $this->start_date = $this->oldestDate
            ? date('Y-m-d', strtotime($this->oldestDate))
            : now()->format('Y-m-d');

        $this->end_date = now()->format('Y-m-d');
    }

    public function sortChanged($value)
    {
        $this->sort = in_array($value, ['ASC', 'DESC']) ? $value : 'ASC';
        $this->resetPage();
    }

    public function updatedStartDate()
    {
        $this->resetPage();
    }

    public function updatedEndDate()
    {
        $this->resetPage();
    }

    public function getVocCategorySubcategoryCombinations()
    {
        $this->category = DB::table('voc_alerts')
            ->when(!empty($this->surveyIds), function ($q) {
                $q->whereIn('survey_id', $this->surveyIds);
            })
            ->select(
                'category',
                'sub_category',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('category', 'sub_category')
            ->orderBy('category')
            ->get()
            ->groupBy('category');
    }


    public function getCustomerVocs()
    {
        return VocAlert::with('customer')

            // if no surveyIds then return empty result
            ->when(empty($this->surveyIds), function ($q) {
                $q->whereRaw("1=0");
            })

            // if surveyIds exist then filter
            ->when(!empty($this->surveyIds), function ($q) {
                $q->whereIn('voc_alerts.survey_id', $this->surveyIds);
            })

            ->when($this->selectedCategory, function ($q) {
                $q->where('voc_alerts.category', $this->selectedCategory);
            })
            ->when($this->selectedSubCategory, function ($q) {
                $q->where('voc_alerts.sub_category', $this->selectedSubCategory);
            })
            ->when($this->selectedSentiment, function ($q) {
                $q->where('voc_alerts.sentiment', $this->selectedSentiment);
            })
            ->when($this->start_date, function ($q) {
                $q->whereDate('voc_alerts.created_at', '>=', $this->start_date);
            })
            ->when($this->end_date, function ($q) {
                $q->whereDate('voc_alerts.created_at', '<=', $this->end_date);
            })
            ->orderBy('voc_alerts.created_at', $this->sort)
            ->paginate(10);
    }

    public function filterBy($category)
    {
        $this->selectedCategory = $category;
        $this->selectedSubCategory = null;
        $this->resetPage();
    }

    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function setAction($type)
    {
        $this->actionType = $type;
    }

    public function updatingSelectedSentiment()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->selectedCategory = null;
        $this->selectedSubCategory = null;
        $this->start_date = $this->oldestDate;
        $this->end_date = now()->format('Y-m-d');
        $this->sort = 'DESC';
        $this->selectedSentiment = null;

        $this->resetPage();
    }

    public function render()
    {
        $this->getVocCategorySubcategoryCombinations();
        $customerVocs = $this->getCustomerVocs();

        return view('livewire.dashboard.customer-vocs', [
            'customerVocs' => $customerVocs
        ]);
    }
}
