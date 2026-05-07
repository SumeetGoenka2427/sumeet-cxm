<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class NpsDetailsSheet implements FromArray, WithHeadings, WithStyles, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function headings(): array
    {
        return ['Type', 'Question', 'Parent Reason', 'Sub Reason', 'Count', 'Percentage'];
    }

    public function array(): array
    {
        return $this->data;
    }

    public function title(): string
    {
        return "NPS Details";
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();

        // ✅ Bold heading row
        $sheet->getStyle('A1:F1')->getFont()->setBold(true);

        // ✅ Add borders to all cells
        $sheet->getStyle("A1:F{$highestRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);

        // ✅ Apply background color based on type
        for ($row = 2; $row <= $highestRow; $row++) {

            $type = $sheet->getCell("A{$row}")->getValue();

            if ($type == 'Detractor(0-6)') {
                $color = 'FECACA'; // red
            } elseif ($type == 'Passive(7-8)') {
                $color = 'FEF9C3'; // yellow
            } elseif ($type == 'Promoter(9-10)') {
                $color = 'BBF7D0'; // green
            } else {
                $color = null;
            }

            if ($color) {
                $sheet->getStyle("A{$row}:F{$row}")
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB($color);
            }
        }

        return [];
    }
}
