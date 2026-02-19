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
        $vocDataAuto = VocTracker::with(['vocAlerts.customer', 'employees'])
            ->whereIn('instance_count', [2, 5, 10])
            ->whereHas('vocAlerts', function ($query) {
                $query->where('priority_level', 'Low');
            })
            ->latest()
            ->paginate(10);

        $vocDataManual = VocTracker::with(['vocAlerts.customer', 'employees'])
            ->whereIn('instance_count', [2, 5, 10])
            ->whereHas('vocAlerts', function ($query) {
                $query->whereIn('priority_level', ['Medium', 'High', 'Critical']);
            })
            ->latest()
            ->paginate(10);

        $allTickets = VocTracker::whereIn('instance_count', [ 2, 5, 10])->count();
        $openCount = VocTracker::where('action_status', 'OPEN')->where('instance_count', '>', 1)->count();
        $inProgressCount = VocTracker::where('action_status', 'IN_PROGRESS')->where('instance_count', '>', 1)->count();
        $closedCount = VocTracker::where('action_status', 'CLOSED')->where('instance_count', '>', 1)->count();

        return view('livewire.ticket', compact(
            'vocDataAuto',
            'vocDataManual',
            'openCount',
            'inProgressCount',
            'closedCount',
            'allTickets'
        ));
    }
}
