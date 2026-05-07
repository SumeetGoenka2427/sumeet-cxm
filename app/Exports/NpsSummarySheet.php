<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class NpsSummarySheet implements FromArray, WithHeadings, WithStyles, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function headings(): array
    {
        return ['Type', 'Question', 'Reason', 'Count', 'Percentage'];
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->data as $type => $items) {
            foreach ($items as $item) {
                $rows[] = [
                    $type,
                    $item['question'],
                    $item['option'],
                    $item['response_count'],
                    $item['response_percentage'],
                ];
            }
        }

        return $rows;
    }


    public function title(): string
    {
        return "NPS Summary";
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();

        // Bold heading
        $sheet->getStyle('A1:E1')->getFont()->setBold(true);

        // Borders
        $sheet->getStyle("A1:E{$highestRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ]);

        // Row background color based on type
        for ($row = 2; $row <= $highestRow; $row++) {

            $type = $sheet->getCell("A{$row}")->getValue();

            if ($type == 'Detractor(0-6)') {
                $color = 'FECACA';
            } elseif ($type == 'Passive(7-8)') {
                $color = 'FEF9C3';
            } elseif ($type == 'Promoter(9-10)') {
                $color = 'BBF7D0';
            } else {
                $color = null;
            }

            if ($color) {
                $sheet->getStyle("A{$row}:E{$row}")->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB($color);
            }
        }

        return [];
    }
}
