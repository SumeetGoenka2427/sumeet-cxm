<?php

namespace App\Livewire;

use App\Models\MasterCategory;
use App\Models\VocAlert;
use App\Models\VocTracker;
use Livewire\Component;
use Livewire\WithPagination;

class Ticket extends Component
{
    public $activeTab = 'autoTabs';
    public $campaignId = null;
    public $priority = '';
    public $status = '';
    public $category = '';
    public $categories = [];
    protected $queryString = [
        'priority' => ['except' => ''],
        'status' => ['except' => ''],
        'category' => ['except' => ''],
        'activeTab' => ['except' => 'autoTabs'], // 👈 add this
    ];
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public function mount()
    {
        $this->categories = MasterCategory::select('id', 'name')->get();
    }
    public function updatingPriority()
    {

        $this->resetPage();
    }
    public function updatingStatus()
    {
        $this->resetPage();
    }
    public function updatingCategory()
    {
        $this->resetPage();
    }
    public function clearFilters()
    {
        $this->priority = '';
        $this->status = '';
        $this->category = '';
        $this->resetPage();
    }
    public function render()
    {
        $role = strtolower(getAuthRole());
        $vocDataAuto = VocAlert::with([
            'assignedUsers',
            'customer'
        ])
            ->when($role !== 'admin', function ($query) {
                $query->whereHas('assignedUsers', function ($q) {
                    $q->where('user_id', auth()->id());
                })
                    ->where(function ($q) {
                        $q->whereNull('picked_by')
                            ->orWhere('picked_by', auth()->id());
                    });
            })->where('is_auto', 1)
            ->where('status', '!=', 0)

            ->when($this->priority, function ($q) {
                $q->where('priority_level', $this->priority);
            })

            ->when($this->status, function ($q) {
                $q->where('status', $this->status);
            })

            ->when($this->category, function ($q) {
                $q->where('category', $this->category);
            })

            ->orderByDesc('created_at')
            ->paginate(10);
        $vocDataManual = VocAlert::with([
            'assignedUsers',
            'customer'
        ])
            ->when($role !== 'admin', function ($query) {
                $query->whereHas('assignedUsers', function ($q) {
                    $q->where('user_id', auth()->id());
                })
                    ->where(function ($q) {
                        $q->whereNull('picked_by')
                            ->orWhere('picked_by', auth()->id());
                    });
            })->where('is_auto', 0)
            ->where('status', '!=', 0)

            ->when($this->priority, function ($q) {
                $q->where('priority_level', $this->priority);
            })

            ->when($this->status, function ($q) {
                $q->where('status', $this->status);
            })

            ->when($this->category, function ($q) {
                $q->where('category', $this->category);
            })

            ->orderByDesc('created_at')
            ->paginate(10);

        $baseQuery = VocAlert::query();

        if ($role !== 'admin') {
            $baseQuery->whereHas('assignedUsers', function ($q) {
                $q->where('user_id', auth()->id());
            })
                ->where(function ($q) {
                    $q->whereNull('picked_by')
                        ->orWhere('picked_by', auth()->id());
                });
        }

        $baseQuery->where('status', '!=', 0);

        $openCount = (clone $baseQuery)->where('status', 1)->count();
        $inProgressCount = (clone $baseQuery)->where('status', 2)->count();
        $closedCount = (clone $baseQuery)->where('status', 3)->count();
        $allTickets = $openCount + $inProgressCount + $closedCount;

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
