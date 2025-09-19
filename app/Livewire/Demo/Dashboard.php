<?php

namespace App\Livewire\Demo;

use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class Dashboard extends Component
{
    public $npsData = [];
    public $cityNpsMap = [];
    public $leadSourceNps = [];
    public $leadDetailsData = [];

    public function mount()
    {
        // $filePath = storage_path('app/public/excel/demo-data.xlsx');
        $filePath = public_path('excel/demo-data.xlsx');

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
        // $filePath = storage_path('app/public/excel/demo-data.xlsx');
        $filePath = public_path('excel/demo-data.xlsx');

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
        $this->leadSourceNps = [];
        $this->leadDetailsData = [];

        $this->dispatch('contentChanged');
    }

    public function leadSource($survey, $city)
    {
        // $filePath = storage_path('app/public/excel/demo-data.xlsx');
        $filePath = public_path('excel/demo-data.xlsx');

        $data = Excel::toArray([], $filePath)[0];
        $headers = array_map('trim', $data[0]);
        $rows = array_slice($data, 1);

        $leads = collect($rows)->map(function ($row) use ($headers) {
            return array_combine($headers, $row);
        })->filter();

        $filteredLeads = $leads->where('Journey', $survey)->where('Lead City', $city);

        $groupedByLeadSource = $filteredLeads->groupBy('Lead Source');

        $result = [];

        foreach ($groupedByLeadSource as $leadSource => $entries) {
            $promoters = $entries->where('NPS Rating', '>=', 9)->count();
            $detractors = $entries->where('NPS Rating', '<=', 6)->count();
            $total = $entries->count();

            $npsScore = $total > 0 ? round((($promoters - $detractors) / $total) * 100, 2) : 0;

            $result[] = [
                'lead_source' => $leadSource,
                'survey' => $survey,
                'state' => $entries->first()['Lead State'] ?? 'N/A',
                'city' => $entries->first()['Lead City'] ?? 'N/A',
                'nps' => $npsScore,
                'responses' => $total,
            ];
        }
        $this->leadSourceNps = $result;
        $this->leadDetailsData = [];
        $this->dispatch('contentChanged');
    }

    public function leadDetails($leadSource, $city, $survey)
    {
        // $filePath = storage_path('app/public/excel/demo-data.xlsx');
        $filePath = public_path('excel/demo-data.xlsx');

        $data = Excel::toArray([], $filePath)[0];
        $headers = array_map('trim', $data[0]);
        $rows = array_slice($data, 1);

        $leads = collect($rows)->map(function ($row) use ($headers) {
            return array_combine($headers, $row);
        })->filter();

        $filteredLeads = $leads->where('Journey', $survey)
            ->where('Lead City', $city)
            ->where('Lead Source', $leadSource);

        $this->leadDetailsData = $filteredLeads->map(function ($lead) {
            return [
                'lead_id' => $lead['Lead ID'] ?? '',
                'pin_code' => $lead['Lead Pin Code'] ?? '',
                'status' => $lead['Lead Status'] ?? '',
                'visit_date' => $lead['Site Visit Date'] ?? '',
                'visit_status' => $lead['Visit Status'] ?? '',
                'nps' => $lead['NPS Rating'] ?? '',
            ];
        })->values()->all();
        $this->dispatch('contentChanged');
    }

    public function render()
    {
        return view('livewire.demo.dashboard');
    }
}
