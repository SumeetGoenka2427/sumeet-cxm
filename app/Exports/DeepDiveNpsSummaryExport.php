<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DeepDiveNpsSummaryExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $rows = [];

        // =========================
        // Applied Filters Section
        // =========================
        $filters = $this->data['applied_filters'] ?? [];

        if (!empty($filters)) {

            $rows[] = [
                'parent' => 'Applied Filters',
                'child' => '',
                'city' => '',
                'promoter' => '',
                'passive' => '',
                'detractor' => '',
                'nps' => '',
            ];

            foreach ($filters as $filter) {
                $rows[] = [
                    'parent' => ($filter['label'] ?? '') . ' : ' . ($filter['value'] ?? ''),
                    'child' => '',
                    'city' => '',
                    'promoter' => '',
                    'passive' => '',
                    'detractor' => '',
                    'nps' => '',
                ];
            }

            // blank row
            $rows[] = [
                'parent' => '',
                'child' => '',
                'city' => '',
                'promoter' => '',
                'passive' => '',
                'detractor' => '',
                'nps' => '',
            ];
        }

        // =========================
        // Summary Data Section
        // =========================
        $summaryData = $this->data['summary'] ?? [];

        foreach ($summaryData as $parent) {

            // Parent row
            $rows[] = [
                'parent' => $parent['value'] ?? '',
                'child' => '',
                'city' => '',
                'promoter' => isset($parent['promoterCount']) ? (string) $parent['promoterCount'] : "0",
                'passive' => isset($parent['passiveCount']) ? (string) $parent['passiveCount'] : "0",
                'detractor' => isset($parent['dectratorCount']) ? (string) $parent['dectratorCount'] : "0",
                'nps' => isset($parent['npsScore']) ? (string) $parent['npsScore'] : "0",
            ];

            // Child rows
            foreach ($parent['childDataSummary'] ?? [] as $child) {

                $rows[] = [
                    'parent' => '',
                    'child' => $child['value'] ?? '',
                    'city' => '',
                    'promoter' => isset($child['promoterCount']) ? (string) $child['promoterCount'] : "0",
                    'passive' => isset($child['passiveCount']) ? (string) $child['passiveCount'] : "0",
                    'detractor' => isset($child['dectratorCount']) ? (string) $child['dectratorCount'] : "0",
                    'nps' => isset($child['npsScore']) ? (string) $child['npsScore'] : "0",
                ];

                // City rows
                foreach ($child['childDataSummary'] ?? [] as $city) {

                    $rows[] = [
                        'parent' => '',
                        'child' => '',
                        'city' => $city['value'] ?? '',
                        'promoter' => isset($city['promoterCount']) ? (string) $city['promoterCount'] : "0",
                        'passive' => isset($city['passiveCount']) ? (string) $city['passiveCount'] : "0",
                        'detractor' => isset($city['dectratorCount']) ? (string) $city['dectratorCount'] : "0",
                        'nps' => isset($city['npsScore']) ? (string) $city['npsScore'] : "0",
                    ];
                }
            }

            // blank row after each parent block
            $rows[] = [
                'parent' => '',
                'child' => '',
                'city' => '',
                'promoter' => '',
                'passive' => '',
                'detractor' => '',
                'nps' => '',
            ];
        }

        return collect($rows);
    }

    public function headings(): array
    {
        return [
            'Parent',
            'Child',
            'City',
            'Promoter Count',
            'Passive Count',
            'Detractor Count',
            'NPS Score',
        ];
    }

    public function map($row): array
    {
        return [
            $row['parent'] ?? '',
            $row['child'] ?? '',
            $row['city'] ?? '',
            $row['promoter'] ?? '',
            $row['passive'] ?? '',
            $row['detractor'] ?? '',
            $row['nps'] ?? '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
