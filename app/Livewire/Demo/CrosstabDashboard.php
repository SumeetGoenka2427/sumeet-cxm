<?php

namespace App\Livewire\Demo;

use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class CrosstabDashboard extends Component
{
    public $data = [];
    public $headers = [];

    public $rowField = 'Journey';
    public $columnField = 'Zone';
    public $metricType = 'NPS';
    public $crosstab = [];

    public function mount()
    {
        // $filePath = storage_path('app/public/excel/demo-data.xlsx');
        $filePath = public_path('excel/demo-data.xlsx');
        $rows = Excel::toArray([], $filePath)[0];

        $this->headers = array_map('trim', $rows[0]);
        $this->data = collect(array_slice($rows, 1))->map(function ($row) use ($rows) {
            $item = array_combine($rows[0], $row);

            if (isset($item['Created Date']) && is_numeric($item['Created Date'])) {
                $item['Created Date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($item['Created Date'])->format('Y-m-d');
            }

            return $item;
        })->filter(function ($item) {
            return isset($item['NPS Rating']) && is_numeric($item['NPS Rating']);
        });
    }

    public function generateCrosstab()
    {
        $grouped = $this->data->groupBy(function ($item) {
            return $item[$this->rowField] ?? 'Unknown';
        });

        $crosstab = [];

        foreach ($grouped as $rowValue => $group) {
            $columnGroup = collect($group)->groupBy($this->columnField);
            foreach ($columnGroup as $columnValue => $items) {
                if ($this->metricType === 'NPS') {
                    $promoters = $items->where('NPS Rating', '>=', 9)->count();
                    $detractors = $items->where('NPS Rating', '<=', 6)->count();
                    $total = $items->count();
                    $nps = $total > 0 ? (($promoters - $detractors) / $total) * 100 : null;
                    $crosstab[$rowValue][$columnValue] = $nps !== null ? round($nps, 2) : 0;
                } else {
                    $crosstab[$rowValue][$columnValue] = $items->count();
                }
            }
        }

        $this->crosstab = $crosstab;
    }

    public function render()
    {
        return view('livewire.demo.crosstab-dashboard');
    }
}
