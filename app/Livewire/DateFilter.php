<?php

namespace App\Livewire;

use App\Models\Survey;
use Livewire\Component;

class DateFilter extends Component
{
    public $filters = [];
    public $surveys = [];
    public $selectedSurvey;
    public $startDate;
    public $endDate;
    public $selectedMonth;
    public $selectedYear;
    public $label = 'Today';

    public function mount($filters = [])
    {
        $this->filters = $filters;
        $this->surveys = Survey::where('is_published', '1')->where('id', '<', '10')
            ->select('id', 'name')->get();

        $this->startDate = now()->toDateString();
        $this->endDate = now()->toDateString();
        $this->selectedMonth = now()->format('m');
        $this->selectedYear = now()->format('Y');
    }

    public function updateSelectedSurvey($survey_id)
    {
        $this->dispatch('filters-updated', [
            'survey_id' => $survey_id,
        ]);
    }

    public function updateSelectedMonth($month)
    {
        $this->dispatch('filters-updated', [
            'month' => $month,
        ]);
    }

    public function updateSelectedYear($year)
    {
        $this->dispatch('filters-updated', [
            'year' => $year,
        ]);
    }

    public function setDateRange($range)
    {
        switch ($range) {
            case 'today':
                $this->label = 'Today';
                $this->startDate = now()->toDateString();
                $this->endDate = now()->toDateString();
                break;
            case 'yesterday':
                $this->label = 'Yesterday';
                $this->startDate = now()->subDay()->toDateString();
                $this->endDate = now()->subDay()->toDateString();
                break;
            case 'last7days':
                $this->label = 'Last 7 Days';
                $this->startDate = now()->subDays(7)->toDateString();
                $this->endDate = now()->toDateString();
                break;
            case 'last30days':
                $this->label = 'Last 30 Days';
                $this->startDate = now()->subDays(30)->toDateString();
                $this->endDate = now()->toDateString();
                break;
            case 'thisMonth':
                $this->label = 'This Month';
                $this->startDate = now()->startOfMonth()->toDateString();
                $this->endDate = now()->toDateString();
                break;
        }

        // Emit an event for Livewire 3
        $this->dispatch('filters-updated', [
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
        ]);
    }

    public function channelPerformanceNpsSummaryExcel()
    {
        $this->dispatch('channelPerformanceNpsSummaryExcelEvent');
    }

    public function render()
    {
        return view('livewire.date-filter');
    }
}
