<?php

namespace App\Livewire;

use App\Models\ActionPlanningRule;
use Livewire\Component;
use Livewire\WithPagination;

class ActionPlaningListing extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public function render()
    {
        $actionPlanningData = ActionPlanningRule::where('status', 1)
            ->latest()
            ->paginate(10);

        return view('livewire.action-planing-listing', compact('actionPlanningData'));
    }
}
