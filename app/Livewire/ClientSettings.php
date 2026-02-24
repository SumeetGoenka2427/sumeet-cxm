<?php

namespace App\Livewire;

use App\Models\VocAlert;
use Livewire\Component;
use Livewire\WithPagination;

class ClientSettings extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $showModal = false;
    public $selectedVoc = null;
    public $surveyType;
    public $category;
    public $channel;
    public $dateRange;
    public $customerId;
    public $agentName;

    public function selectVoc($id)
    {
        $this->selectedVoc = VocAlert::with(['tracker', 'customer', 'employees'])->find($id);
        $this->showModal = true;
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


    public function resetFilters()
    {
        $this->reset([
            'surveyType',
            'category',
            'channel',
            'dateRange',
            'customerId',
            'agentName',
        ]);

        $this->resetPage();
    }

    public function render()
    {
        $vocData = VocAlert::with(['tracker', 'customer', 'employees'])->where('category', 'Agent Behaviour')
            // ->whereHas('tracker', function ($q) {
            //     $q->where('category', 'Agent Behaviour');

            //     if ($this->surveyType) {
            //         $q->where('touchpoint', $this->surveyType);
            //     }

            //     if ($this->category) {
            //         $q->where('category', $this->category);
            //     }

            //     // if ($this->channel) {
            //     //     $q->where('channel', $this->channel);
            //     // }
            // })
            ->when($this->customerId, function ($q) {
                $q->whereHas('customer', function ($c) {
                    $c->where('cust_acc_no', 'like', '%' . $this->customerId . '%');
                });
            })
            ->when($this->agentName, function ($q) {
                $q->whereHas('employees', function ($e) {
                    $e->where('emp_name', 'like', '%' . $this->agentName . '%');
                });
            })
            ->when($this->dateRange, function ($q) {
                [$start, $end] = explode(' - ', $this->dateRange);
                $q->whereBetween('created_at', [$start, $end]);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.client-settings', compact('vocData'));
    }
}
