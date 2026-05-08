<?php

namespace App\Exports;

use App\Exports\NpsSummarySheet;
use App\Exports\NpsDetailsSheet;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class NpsSummaryExport implements WithMultipleSheets
{
    protected $summaryData;
    protected $detailsData;

    public function __construct($summaryData, $detailsData)
    {
        $this->summaryData = $summaryData;
        $this->detailsData = $detailsData;
    }

    public function sheets(): array
    {
        return [
            new NpsSummarySheet($this->summaryData),
            new NpsDetailsSheet($this->detailsData),
        ];
    }
}
