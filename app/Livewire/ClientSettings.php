<?php

namespace App\Livewire;

use App\Models\MasterCategory;
use App\Models\ModelCategory;
use App\Models\Survey;
use App\Models\VocAlert;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class ClientSettings extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $showModal = false;
    public $selectedVoc = null;
    public $surveyType;
    public $surveys = [];
    public $categories = [];
    public $subCategories = [];
    public $category;
    public $subCategory;
    public $startDate;
    public $endDate;
    public $activeTab = 'customer';

    public function selectVoc($id)
    {
        $this->selectedVoc = VocAlert::with([
            'tracker',
            'customer',
            'employees',
            'notificationLogs' => function ($q) {
                $q->latest();
            }
        ])->findOrFail($id);

        $this->showModal = true;
    }
    public function updatedStartDate()
    {
        $this->filterDate();
    }

    public function updatedEndDate()
    {
        $this->filterDate();
    }


    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedVoc = null;
    }

    public function applyFilters()
    {
        $this->resetPage();
    }
    public function mount()
    {
        $this->surveys = Survey::where('is_published', '1')
            ->pluck('name', 'id')
            ->toArray();

        $this->categories = MasterCategory::where('is_active', 1)
            ->pluck('name', 'id')
            ->toArray();

        $this->startDate = now()->startOfMonth()->format('Y-m-d');

        $this->endDate = now()->format('Y-m-d');
    }
    public function updatedCategory($value)
    {
        $this->subCategories = ModelCategory::where('parent_id', $value)
            ->where('is_active', 1)
            ->pluck('name', 'id')
            ->toArray();
    }
    public function resetFilters()
    {
        $this->reset([
            'surveyType',
            'category',
            'subCategory',
        ]);

        $this->startDate = now()->startOfMonth()->format('Y-m-d');

        $this->endDate = now()->format('Y-m-d');

        $this->subCategories = [];

        $this->resetPage();
    }
    public function render()
    {
        $category = MasterCategory::with('subCategories')->find($this->category);
        $subCategory = $category?->subCategories()->find($this->subCategory);

        $vocData = VocAlert::with([
            'tracker',
            'customer',
            'employees',
            'notificationLogs'
        ])

            ->where('category', 'Agent Behaviour')

            ->when($this->surveyType, function ($q) {
                $q->where('survey_id', $this->surveyType);
            })

            ->when($category, function ($q) use ($category) {
                $q->where('category', $category->name);
            })

            ->when($this->subCategory, function ($q) use ($subCategory) {
                $q->where('sub_category', $subCategory->name);
            })

            ->when($this->startDate && $this->endDate, function ($q) {

                $start = Carbon::parse($this->startDate)->startOfDay();

                $end = Carbon::parse($this->endDate)->endOfDay();

                $q->whereBetween('created_at', [$start, $end]);
            })

            ->whereHas('notificationLogs', function ($q) {
                $q->where('recipient_type', $this->activeTab);
            })

            ->latest()

            ->paginate(10);

        return view('livewire.client-settings', compact('vocData'));
    }
}
