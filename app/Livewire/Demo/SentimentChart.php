<?php

namespace App\Livewire\Demo;

use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class SentimentChart extends Component
{
    public $loadPolarData = [];
    public $overallSentimentData = [];
    public $sankeyData = [];
    public $alluvialData = [];
    public $heatmapData = [];

    public function mount()
    {
        // $filePath = storage_path('app/public/excel/demo-data.xlsx');
        $filePath = public_path('excel/demo-data.xlsx');

        $data = Excel::toArray([], $filePath)[0];
        $headers = array_map('trim', $data[0]);
        $rows = array_slice($data, 1);

        $leads = collect($rows)->map(fn($row) => array_combine($headers, $row))->filter();
        $this->loadPolarData = $this->loadPolarData($leads);
        $this->overallSentimentData = $this->calculateOverallSentiment($leads);
        $this->sankeyData = $this->generateSankeyData($leads);
        $this->alluvialData = $this->generateZoneToNpsAlluvialData($leads);
        $this->heatmapData = $this->generateHeatmapData($leads);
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

    public function calculateOverallSentiment($leads)
    {
        $totalPositive = 0;
        $totalNegative = 0;
        $totalResponses = 0;

        foreach ($leads as $row) {
            $sentiment = strtolower(trim($row['Sentiments'] ?? ''));

            if ($sentiment === 'positive') $totalPositive += 1;
            elseif ($sentiment === 'negative') $totalNegative += 1;

            $totalResponses += 1;
        }

        $posPercent = $totalResponses ? ($totalPositive / $totalResponses) * 100 : 0;
        $negPercent = $totalResponses ? ($totalNegative / $totalResponses) * 100 : 0;
        $sentimentScore = (($posPercent - $negPercent) * 5) / 100;

        return [
            'score' => round($sentimentScore, 2),
            'positive_percent' => round($posPercent, 1),
            'negative_percent' => round($negPercent, 1),
            'neutral_percent' => round(100 - $posPercent - $negPercent, 1)
        ];
    }

    public function generateSankeyData($leads)
    {
        $sankeyLinks = [];

        foreach ($leads as $lead) {
            $journey = $lead['Journey'] ?? 'Unknown';
            $nps = $lead['NPS Rating'] ?? 'Unknown';
            $category = $lead['Free Text Category'] ?? 'Unknown';
            $sentiment = $lead['Sentiments'] ?? 'Unknown';

            $steps = [
                [$journey, $nps],
                [$nps, $category],
                [$category, $sentiment],
            ];

            foreach ($steps as [$source, $target]) {
                $key = $source . '|' . $target;

                if (!isset($sankeyLinks[$key])) {
                    $sankeyLinks[$key] = [
                        'source' => $source,
                        'target' => $target,
                        'value' => 0,
                    ];
                }

                $sankeyLinks[$key]['value'] += 1;
            }
        }

        return array_values($sankeyLinks);
    }

    public function generateZoneToNpsAlluvialData($leads)
    {
        $links = [];
        $nodes = [];
        $nodeIndex = [];

        foreach ($leads as $lead) {
            $zone = trim($lead['Zone'] ?? 'Unknown');
            $state = trim($lead['Lead State'] ?? 'Unknown');
            $source = trim($lead['Lead Source'] ?? 'Unknown');
            $nps = strtoupper(trim($lead['Response Type'] ?? 'Unknown')); // PROMOTER / PASSIVE / DETRACTOR

            // New flow path
            $flow = [$zone, $state, $source, $nps];

            for ($i = 0; $i < count($flow) - 1; $i++) {
                $sourceNode = $flow[$i];
                $targetNode = $flow[$i + 1];

                // Assign node index if new
                foreach ([$sourceNode, $targetNode] as $node) {
                    if (!isset($nodeIndex[$node])) {
                        $nodeIndex[$node] = count($nodes);
                        $nodes[] = $node;
                    }
                }

                $key = $sourceNode . '|' . $targetNode;
                if (!isset($links[$key])) {
                    $links[$key] = [
                        'source' => $nodeIndex[$sourceNode],
                        'target' => $nodeIndex[$targetNode],
                        'value' => 0,
                    ];
                }

                $links[$key]['value'] += 1;
            }
        }

        return [
            'nodes' => $nodes,
            'links' => array_values($links),
        ];
    }

    public function generateHeatmapData($leads)
    {
        $dataMatrix = [];
        $leadSources = [];
        $sentiments = [];

        foreach ($leads as $lead) {
            $source = trim($lead['Lead Source'] ?? 'Unknown');
            $sentiment = ucfirst(strtolower(trim($lead['Sentiments'] ?? 'Unknown'))); // Normalize

            if (!isset($dataMatrix[$sentiment])) {
                $dataMatrix[$sentiment] = [];
            }

            if (!isset($dataMatrix[$sentiment][$source])) {
                $dataMatrix[$sentiment][$source] = 0;
            }

            $dataMatrix[$sentiment][$source] += 1;

            $leadSources[$source] = true;
            $sentiments[$sentiment] = true;
        }

        $leadSources = array_keys($leadSources);
        $sentiments = array_keys($sentiments);

        // Generate z-values for heatmap
        $z = [];
        foreach ($sentiments as $sentiment) {
            $row = [];
            foreach ($leadSources as $source) {
                $row[] = $dataMatrix[$sentiment][$source] ?? 0;
            }
            $z[] = $row;
        }

        return [
            'x' => $leadSources,
            'y' => $sentiments,
            'z' => $z
        ];
    }

    public function render()
    {
        return view('livewire.demo.sentiment-chart');
    }
}
