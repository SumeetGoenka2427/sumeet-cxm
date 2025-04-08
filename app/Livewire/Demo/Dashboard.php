<?php

namespace App\Livewire\Demo;

use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class Dashboard extends Component
{
    public $npsData = [];
    public $cityNpsMap = [];

    public function mount()
    {
        $filePath = storage_path('app/public/excel/demo-data.xlsx');

        $data = Excel::toArray([], $filePath)[0];
        $headers = array_map('trim', $data[0]);
        $rows = array_slice($data, 1);

        $leads = collect($rows)->map(function ($row) use ($headers) {
            return array_combine($headers, $row);
        })->filter();

        $groupedBySurvey = $leads->groupBy('Journey');

        $npsData = [];

        foreach ($groupedBySurvey as $survey => $surveyLeads) {
            $groupedByZone = $surveyLeads->groupBy('Zone');

            foreach (['all', 'North', 'South', 'East', 'West', 'Central'] as $zone) {
                if ($zone === 'all') {
                    $npsData[$zone][] = [
                        'survey' => $survey,
                        'data' => $this->calculateNpsByState($surveyLeads, $survey),
                    ];
                } elseif ($groupedByZone->has($zone)) {
                    $npsData[$zone][] = [
                        'survey' => $survey,
                        'data' => $this->calculateNpsByState($groupedByZone[$zone], $survey),
                    ];
                }
            }
        }

        $this->npsData = $npsData;
    }

    protected function calculateNpsByState($leads, $surveyName)
    {
        return $leads
            ->groupBy('Lead State')
            ->map(function ($group, $state) use ($surveyName) {
                $total = $group->count();

                $promoters = $group->filter(function ($lead) {
                    return (int) ($lead['NPS Rating'] ?? 0) >= 9;
                })->count();

                $detractors = $group->filter(function ($lead) {
                    return (int) ($lead['NPS Rating'] ?? 0) <= 6;
                })->count();

                $npsScore = $total > 0
                    ? round((($promoters - $detractors) / $total) * 100)
                    : 0;

                return [
                    'survey' => $surveyName,
                    'region' => $state,
                    'nps' => $npsScore,
                    'responses' => $total,
                ];
            })
            ->sortByDesc(function ($item) {
                return [$item['responses'], $item['nps']];
            })
            ->values()
            ->toArray();
    }

    public function fetchCityNps($survey, $state)
    {
        $filePath = storage_path('app/public/excel/demo-data.xlsx');
        $data = Excel::toArray([], $filePath)[0];
        $headers = array_map('trim', $data[0]);
        $rows = array_slice($data, 1);

        $leads = collect($rows)->map(fn($row) => array_combine($headers, $row))->filter();

        $filtered = $leads->filter(
            fn($lead) =>
            $lead['Journey'] === $survey &&
                $lead['Lead State'] === $state
        );

        $grouped = $filtered->groupBy('Lead City')->map(function ($group, $city) use ($survey) {
            $total = $group->count();
            $promoters = $group->filter(fn($lead) => (int) ($lead['NPS Rating'] ?? 0) >= 9)->count();
            $detractors = $group->filter(fn($lead) => (int) ($lead['NPS Rating'] ?? 0) <= 6)->count();

            $npsScore = $total > 0 ? round((($promoters - $detractors) / $total) * 100) : 0;

            return [
                'survey' => $survey,
                'city' => $city,
                'nps' => $npsScore,
                'responses' => $total,
            ];
        })->values()->toArray();

        $this->cityNpsMap = $grouped;
    }

    public function render()
    {
        return view('livewire.demo.dashboard');
    }
}
