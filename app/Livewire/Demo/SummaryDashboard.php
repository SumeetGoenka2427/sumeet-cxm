<?php

namespace App\Livewire\Demo;

use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class SummaryDashboard extends Component
{
    public $surveyNps = [];
    public $stateNps = [];
    public $leadSourceNps = [];
    public $projectDescriptionNps = [];
    public $wordCloud = [];
    public $freeTextGrouped = [];
    public $sentimentScores = [];
    public $loadPolarData = [];
    public $npsData = [];

    public function mount()
    {
        $filePath = storage_path('app/public/excel/demo-data.xlsx');
        $data = Excel::toArray([], $filePath)[0];
        $headers = array_map('trim', $data[0]);
        $rows = array_slice($data, 1);

        $leads = collect($rows)->map(fn($row) => array_combine($headers, $row))->filter();

        $this->surveyNps = $this->calculateNps($leads, 'Journey');
        $this->stateNps = $this->calculateNps($leads, 'Lead State')->sortByDesc('nps')->take(5)->values();
        $this->leadSourceNps = $this->calculateNps($leads, 'Lead Source')->sortByDesc('nps')->values();
        $this->projectDescriptionNps = $this->calculateNps($leads, 'Project Description')->sortByDesc('nps')->values();
        $this->npsData = $this->npsData($leads);
        $this->wordCloud = $this->generateWordCloud($leads);
        $this->loadPolarData = $this->loadPolarData($leads);
        $this->sentimentScores = $leads->groupBy('Sentiments')->map(fn($g) => $g->count())->toArray();
    }

    public function calculateNps($leads, $groupBy)
    {
        return $leads->groupBy($groupBy)->map(function ($group, $key) use ($groupBy) {
            $ratings = $group->pluck('NPS Rating')->filter()->map(fn($r) => (int)$r);
            $total = $ratings->count();
            if ($total === 0) return ['parameter' => $key, 'nps' => 0, 'responses' => 0];

            $promoters = $ratings->filter(fn($v) => $v >= 9)->count();
            $detractors = $ratings->filter(fn($v) => $v <= 6)->count();
            $nps = round((($promoters - $detractors) / $total) * 100);

            return [
                'parameter' => $key,
                'nps' => $nps,
                'responses' => $total,
                'promoters' => $promoters,
                'detractors' => $detractors,
                'passives' => $total - $promoters - $detractors
            ];
        })->values();
    }

    public function npsData($leads)
    {
        $promoters = 0;
        $passives = 0;
        $detractors = 0;

        foreach ($leads as $row) {
            $nps = intval($row['NPS Rating'] ?? 0);

            if ($nps >= 9) {
                $promoters++;
            } elseif ($nps >= 7) {
                $passives++;
            } else {
                $detractors++;
            }
        }

        $responseCount = $leads->count();
        $totalTrigger = $responseCount + 1330;
        $responsePercentage = $responseCount > 0 ? ($responseCount / $totalTrigger) * 100 : 0;

        $npsScore = $responseCount > 0
            ? (($promoters - $detractors) / $responseCount) * 100
            : 0;

        $npsData = [
            'nps_score' => round($npsScore, 2),
            'response_count' => $responseCount,
            'triggered_count' => $totalTrigger,
            'response_percentage' => round($responsePercentage, 2),
        ];

        return $npsData;
    }

    public function generateWordCloud($leads)
    {
        $texts = $leads->pluck('Free Text Category')->filter()->implode(' ');
        $words = str_word_count(strtolower($texts), 1);
        $filtered = array_filter($words, fn($word) => strlen($word) > 3);
        $counts = array_count_values($filtered);
        arsort($counts);
        return array_slice($counts, 0, 50);
    }

    public function loadPolarData($leads)
    {
        $grouped = [];
        foreach ($leads as $row) {
            $category = $row['Free Text Category'] ?? 'Unknown';
            $sentiment = strtolower(trim($row['Sentiments'] ?? ''));
            $nps = intval($row['NPS Rating'] ?? 0);

            if (!isset($grouped[$category])) {
                $grouped[$category] = [
                    'nps_total' => 0,
                    'nps_count' => 0,
                    'positive' => 0,
                    'negative' => 0,
                    'total' => 0,
                ];
            }

            $grouped[$category]['nps_total'] += $nps;
            $grouped[$category]['nps_count'] += 1;

            if ($sentiment === 'positive') $grouped[$category]['positive'] += 1;
            elseif ($sentiment === 'negative') $grouped[$category]['negative'] += 1;

            $grouped[$category]['total'] += 1;
        }

        $polarData = [];

        foreach ($grouped as $category => $data) {
            $avgNps = $data['nps_count'] ? ($data['nps_total'] / $data['nps_count']) * 10 : 0;
            $posPercent = $data['total'] ? ($data['positive'] / $data['total']) * 100 : 0;
            $negPercent = $data['total'] ? ($data['negative'] / $data['total']) * 100 : 0;
            $sentimentScore = (($posPercent - $negPercent) * 5) / 100;

            $polarData[] = [
                'category' => $category,
                'sentiment' => round($sentimentScore, 2),
                'nps' => round($avgNps, 2),
            ];
        }
        return $polarData;
    }

    public function render()
    {
        return view('livewire.demo.summary-dashboard');
    }
}
