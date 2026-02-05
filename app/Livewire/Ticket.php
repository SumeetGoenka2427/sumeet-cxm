<?php

namespace App\Livewire;

use App\Models\VocAlert;
use App\Models\VocTracker;
use Livewire\Component;
use Livewire\WithPagination;

class Ticket extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $vocData = VocTracker::with(['vocAlerts.customer', 'employees'])
            ->whereIn('instance_count', [2, 5, 10])
            ->latest()
            ->paginate(10);

        $openCount = VocTracker::where('action_status', 'OPEN')->count();
        $inProgressCount = VocTracker::where('action_status', 'IN_PROGRESS')->count();
        $closedCount = VocTracker::where('action_status', 'CLOSED')->count();

        return view('livewire.ticket', compact(
            'vocData',
            'openCount',
            'inProgressCount',
            'closedCount'
        ));
    }
}
