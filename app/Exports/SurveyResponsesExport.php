<?php


namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SurveyResponsesExport implements FromCollection, WithHeadings, WithStyles
{
    protected $tableName;

    public function __construct($tableName)
    {
        $this->tableName = $tableName;
    }

    public function collection()
    {
        return DB::table($this->tableName)
            ->select(
                'id',
                'name',
                'number',
                DB::raw("CASE WHEN is_click = 0 THEN '0' ELSE '1' END as is_click"),
                'survey_link',
                'tokken',
                'created_at'
            )
            ->get();
    }


    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Number',
            'Is Click',
            'Survey Link',
            'Token',
            'Created At'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // First row (headings) bold + background color
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '769ace'], // green background
                ]
            ],
        ];
    }
}
