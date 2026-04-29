<?php

namespace App\Livewire\dashboard;

use Livewire\Component;
use App\Models\Campaign;
use App\Models\Survey;
use App\Models\VocAlert;
use Illuminate\Support\Str;

class SentimentAnalysis extends Component
{
    public $campaignId = null;
    public $campaignSentimentsByTouchpoint = null;
    public $campaignSentimentsByProduct = null;
    public $selectedSentiment = 'Positive';
    public $sentimentScore = [
        'positive' => 0,
        'neutral' => 0,
        'negative' => 0,
    ];
    public $surveyData = [];
    public $emotionData = [];
    public $categoryData = [];
    public $categoryDataAll = [];
    public $surveysIds = null;
    public $sentimentIndex = 0;

    public function mount($campaignId = null)
    {
        $this->campaignId = $campaignId;
        $campaign = Campaign::with('surveys')->find($this->campaignId);

        $surveys = $campaign?->surveys
            ->where('is_published', '1')
            ->map(fn($s) => [
                'id' => $s->id,
                'name' => $s->name,
                'type' => $s->type,
            ])
            ->values()
            ->toArray() ?? [];
        $this->surveysIds = array_column($surveys, 'id');

        $this->loadSentimentData();
    }

    private function loadSentimentData()
    {
        $data = VocAlert::with('survey')
            ->whereIn('survey_id', $this->surveysIds)
            ->whereNotNull('sentiment')
            ->get();

        $total = $data->count();

        $positive = $data->filter(
            fn($item) =>
            Str::contains(strtolower($item->sentiment), 'positive')
        )->count();

        $neutral = $data->filter(
            fn($item) =>
            Str::contains(strtolower($item->sentiment), 'neutral')
        )->count();

        $negative = $data->filter(
            fn($item) =>
            Str::contains(strtolower($item->sentiment), 'negative')
        )->count();

        $this->sentimentScore = [
            'positive' => $total ? round(($positive / $total) * 100) : 0,
            'neutral'  => $total ? round(($neutral / $total) * 100) : 0,
            'negative' => $total ? round(($negative / $total) * 100) : 0,
        ];

        $this->sentimentIndex = $total ? round(
            $data->map(fn($item) => match ($item->sentiment) {
                'Positive' => 5,
                'Neutral'  => 0,
                'Negative' => -5,
                default    => 0
            })->avg(),
            1
        ) : 0;

        $groupFormat = function ($collection, $groupByField, $labelCallback = null) {
            return $collection
                ->filter(fn($i) => !empty($i->$groupByField)) // remove nulls
                ->groupBy($groupByField)
                ->map(function ($items, $key) use ($labelCallback) {

                    $total = $items->count();

                    return [
                        'name' => $labelCallback ? $labelCallback($items, $key) : ($key ?: 'Unknown'),

                        'positive' => $total ? round(($items->where('sentiment', 'Positive')->count() / $total) * 100) : 0,
                        'neutral'  => $total ? round(($items->where('sentiment', 'Neutral')->count() / $total) * 100) : 0,
                        'negative' => $total ? round(($items->where('sentiment', 'Negative')->count() / $total) * 100) : 0,

                        'score' => $total ? round(
                            $items->map(fn($i) => match ($i->sentiment) {
                                'Positive' => 5,
                                'Neutral'  => 0,
                                'Negative' => -5,
                                default    => 0
                            })->avg(),
                            1
                        ) : 0,

                        'mentions' => $total
                    ];
                })
                ->values();
        };

        $this->surveyData = $groupFormat($data, 'survey_id', function ($items) {
            return optional($items->first()->survey)->name ?? 'Unknown Survey';
        })->toArray();

        $this->emotionData = $groupFormat($data, 'emotions')
            ->take(3)
            ->values()
            ->toArray();

        $this->categoryData = $groupFormat($data, 'category')
            ->take(3)
            ->values()
            ->toArray();
        if($this->selectedSentiment == 'Positive') {
            $this->categoryDataAll = $groupFormat($data, 'category')
            ->take(5)
            ->sortByDesc('negative')
            ->values()
            ->toArray();
        } else {
            $this->categoryDataAll = $groupFormat($data, 'category')
            ->take(3)
            ->sortByDesc('negative')
            ->values()
            ->toArray();
        }
        
    }

    public function render()
    {
        $this->loadSentimentData();
        return view('livewire.dashboard.sentiment-analysis');
    }

    public function setSentiment($type) {
        $this->selectedSentiment = $type;
    }
}
