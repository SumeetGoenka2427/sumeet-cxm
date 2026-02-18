<?php

namespace App\Livewire\Demo;

use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class SocialMediaTabs extends Component
{
        public $tab = 'Instagram';
        public $data = [];
        public $categorySentimentScores = [];
        public $platformSummaryScores = [];
        public $overallSummary = [];
        public $selectedPlatform = null;
        public $sentimentScores = [];

        public function mount()
        {
            $this->loadExcelData();
        }

    public function selectPlatform($platform)
    {
        $this->selectedPlatform = $platform;
        $this->sentimentScores = $this->categorySentimentScores[$platform] ?? [];
    }

    public function loadExcelData()
    {
        // $array = Excel::toArray([], storage_path('app/public/excel/birla-social.csv'));
        $array = Excel::toArray([], public_path('excel/birla-social.csv'));

        $rows = collect($array[0]);

        $headers = array_map('trim', $rows->shift());
        $rows = $rows->map(function ($row) use ($headers) {
            return collect($headers)->combine($row)->map(fn($val) => trim((string) $val));
        });

        $grouped = $rows->groupBy('Platform');
        $totalAll = $positiveAll = $negativeAll = $neutralAll = 0;

        foreach ($grouped as $platform => $items) {
            $this->data[$platform] = $items;

            $categories = $items->groupBy('Categories');
            $categoryScores = [];

            $platformPositive = 0;
            $platformNegative = 0;
            $platformNeutral = 0;
            $platformTotal = 0;

            foreach ($categories as $category => $categoryItems) {
                $total = $categoryItems->count();
                $positive = $categoryItems->where('Sentiments', 'Positive')->count();
                $neutral = $categoryItems->where('Sentiments', 'Neutral')->count();
                $negative = $categoryItems->where('Sentiments', 'Negative')->count();

                $posPercent = $total ? ($positive / $total) * 100 : 0;
                $negPercent = $total ? ($negative / $total) * 100 : 0;

                $score = (($posPercent - $negPercent) * 5) / 100;

                $categoryScores[] = [
                    'category' => $category,
                    'score' => round($score, 2),
                    'positive' => $positive,
                    'neutral' => $neutral,
                    'negative' => $negative,
                    'total' => $total,
                ];

                $platformTotal += $total;
                $platformPositive += $positive;
                $platformNeutral += $neutral;
                $platformNegative += $negative;
            }

            $posPercent = $platformTotal ? ($platformPositive / $platformTotal) * 100 : 0;
            $negPercent = $platformTotal ? ($platformNegative / $platformTotal) * 100 : 0;
            $score = (($posPercent - $negPercent) * 5) / 100;

            $this->categorySentimentScores[$platform] = $categoryScores;
            $this->platformSummaryScores[$platform] = [
                'score' => round($score, 2),
                'positive' => $platformPositive,
                'neutral' => $platformNeutral,
                'negative' => $platformNegative,
                'total' => $platformTotal,
            ];

            $totalAll += $platformTotal;
            $positiveAll += $platformPositive;
            $neutralAll += $platformNeutral;
            $negativeAll += $platformNegative;
        }

        $posPercent = $totalAll ? ($positiveAll / $totalAll) * 100 : 0;
        $negPercent = $totalAll ? ($negativeAll / $totalAll) * 100 : 0;
        $score = (($posPercent - $negPercent) * 5) / 100;

        $this->overallSummary = [
            'score' => round($score, 2),
            'positive' => $positiveAll,
            'neutral' => $neutralAll,
            'negative' => $negativeAll,
            'total' => $totalAll,
        ];
    }

    public function setTab($platform)
    {
        $this->tab = $platform;
    }

    public function render()
    {
        $platformData = $this->data[$this->tab] ?? collect();
        $sentimentScores = $this->categorySentimentScores[$this->tab] ?? [];
        return view('livewire.demo.social-media-tabs', compact('platformData', 'sentimentScores'));
    }
}
