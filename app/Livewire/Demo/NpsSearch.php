<?php

namespace App\Livewire\Demo;

use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class NpsSearch extends Component
{
    public $data = [];
    public $filtered = [];

    public $search = [
        'lead_id' => '',
        'state' => '',
        'city' => '',
        'source' => '',
        'status' => '',
        'project' => '',
        'nps_rating' => '',
    ];

    public $currentPage = 1;
    public $perPage = 10;

    public function mount()
    {
        // $filePath = storage_path('app/public/excel/demo-data.xlsx');
        $filePath = public_path('excel/demo-data.xlsx');

        $rows = Excel::toArray([], $filePath)[0];

        $headers = array_map('trim', $rows[0]);
        $this->data = collect(array_slice($rows, 1))->map(fn($row) => array_combine($headers, $row))->toArray();
        $this->filterData();
    }

    public function searchNow()
    {
        $this->currentPage = 1;
        $this->filterData();
    }

    public function updatedSearch()
    {
        $this->currentPage = 1;
        $this->filterData();
    }

    public function filterData()
    {
        $this->filtered = array_filter($this->data, function ($item) {
            return (!$this->search['lead_id'] || stripos($item['Lead ID'], $this->search['lead_id']) !== false)
                && (!$this->search['state'] || stripos($item['Lead State'], $this->search['state']) !== false)
                && (!$this->search['city'] || stripos($item['Lead City'], $this->search['city']) !== false)
                && (!$this->search['source'] || stripos($item['Lead Source'], $this->search['source']) !== false)
                && (!$this->search['nps_rating'] || $item['NPS Rating'] == $this->search['nps_rating']);
        });
    }

    public function nextPage()
    {
        if ($this->currentPage < $this->getTotalPages()) {
            $this->currentPage++;
        }
    }

    public function prevPage()
    {
        if ($this->currentPage > 1) {
            $this->currentPage--;
        }
    }

    public function getTotalPages()
    {
        return ceil(count($this->filtered) / $this->perPage);
    }

    public function getPaginatedData()
    {
        $offset = ($this->currentPage - 1) * $this->perPage;
        return array_slice($this->filtered, $offset, $this->perPage);
    }

    public function render()
    {
        return view('livewire.demo.nps-search', [
            'results' => $this->getPaginatedData(),
            'totalPages' => $this->getTotalPages(),
        ]);
    }
}
