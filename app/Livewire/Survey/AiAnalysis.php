<?php

namespace App\Livewire\Survey;

use Livewire\Component;
use App\Models\CustomerVocSummary;
use App\Models\NpsFeedback;
use App\Models\VocTracker;
use Illuminate\Support\Facades\DB;

class AiAnalysis extends Component
{
    public $surveyId;
    public $allTickets;

    public $totalResponses = 0;
    public $emotionRows = [];

    public $sentimentPercent = [
        'Positive' => 0,
        'Neutral' => 0,
        'Negative' => 0,
    ];

    public $overallSentimentLabel = 'Positive';

    public $totalThemes = 0;
    public $totalPainPoints = 0;
    public $totalRecommendations = 0;
    public $openTheme = null;
    public $themeCards = [];
    public $themeCardCategory = [];
    public $painPointCards = [];
    public $highlightCards = [];
    public $recommendationCards = [];
    public $negativeThemes = [];
    public $positiveThemes = [];
    public $showThemesModal = false;
    public $showPainPointsModal = false;
    public $showRecommendationsModal = false;

    public function openRecommendationsModal()
    {
        $this->showRecommendationsModal = true;
    }

    public function closeRecommendationsModal()
    {
        $this->showRecommendationsModal = false;
    }

    public function openPainPointsModal()
    {
        $this->showPainPointsModal = true;
    }

    public function closePainPointsModal()
    {
        $this->showPainPointsModal = false;
    }

    public function feedBackThemes()
    {
        $this->showThemesModal = true;
    }

    public function closeThemesModal()
    {
        $this->showThemesModal = false;
    }

    public function mount($surveyId = null)
    {
        $this->surveyId = $surveyId;
        $this->loadData();
    }

    public function loadData()
    {
        $this->totalResponses = NpsFeedback::count();

        $sentimentCount = NpsFeedback::select(
            'sentiment',
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('sentiment')
            ->pluck('total', 'sentiment')
            ->toArray();

        foreach (['Positive', 'Neutral', 'Negative'] as $s) {
            $this->sentimentPercent[$s] = $this->totalResponses
                ? round(($sentimentCount[$s] ?? 0) / $this->totalResponses * 100)
                : 0;
        }

        $this->overallSentimentLabel = collect($this->sentimentPercent)
            ->sortDesc()
            ->keys()
            ->first();

        // $this->totalThemes = CustomerVocSummary::distinct('category')->count('category');
        $this->totalThemes = CustomerVocSummary::select('sentiment')
            ->selectRaw('COUNT(DISTINCT category) as total')
            ->whereIn('sentiment', ['Positive', 'Negative'])
            ->groupBy('sentiment')
            ->pluck('total', 'sentiment');
        // dd($this->totalThemes);
        $this->totalPainPoints = NpsFeedback::where('sentiment', 'Negative')->where('priority', 'High')->count();
        $this->totalRecommendations = CustomerVocSummary::count();
        $this->allTickets = VocTracker::whereIn('instance_count', [2, 5, 10])->count();

        $this->themeCards = CustomerVocSummary::select(
            'category',
            'main_observation',
            DB::raw('GROUP_CONCAT(keywords SEPARATOR ",") as keywords'),
            DB::raw('MAX(sentiment) as sentiment'),
            DB::raw('SUM(total_vocs) as mentions')
        )
            ->groupBy('category', 'main_observation')
            ->orderByDesc('mentions')
            ->get()
            ->toArray();



        /* ---------------- EMOTION DISTRIBUTION ---------------- */

        // group by emotion + sentiment
        $emotionRaw = NpsFeedback::select(
            'emotion',
            'sentiment',
            DB::raw('COUNT(*) as total')
        )
            ->whereNotNull('emotion')
            ->groupBy('emotion', 'sentiment')
            ->get()
            ->groupBy('emotion');

        // prepare EXACT 3 rows for UI
        $this->emotionRows = $emotionRaw
            ->map(function ($rows, $emotion) {
                $total = max($rows->sum('total'), 1);

                return [
                    'emotion'  => $emotion,
                    'positive' => round($rows->where('sentiment', 'Positive')->sum('total') / $total * 100),
                    'neutral'  => round($rows->where('sentiment', 'Neutral')->sum('total') / $total * 100),
                    'negative' => round($rows->where('sentiment', 'Negative')->sum('total') / $total * 100),
                ];
            })
            ->values()
            ->take(3)   // EXACTLY 3 rows (matches design)
            ->toArray();

        $this->painPointCards = NpsFeedback::where('sentiment', 'Negative')
            ->where('priority', 'High')
            ->orderByDesc('confidence_score')
            // ->limit(3)
            ->get()
            ->toArray();
        $this->highlightCards = NpsFeedback::where('sentiment', 'Positive')
            ->orderByDesc('nps')
            ->limit(4)
            ->get()
            ->toArray();

        $this->recommendationCards = CustomerVocSummary::select('main_recommendation', 'category')
            ->where('sentiment', 'Negative')
            // ->limit(3)
            ->orderByDesc('total_vocs')
            ->get()
            ->toArray();

        $themes = CustomerVocSummary::select('category', 'sentiment', 'main_observation', 'total_vocs')
            ->get()
            ->groupBy('category');

        $formattedThemes = $themes->map(function ($rows, $category) {
            $totalVal = $rows->sum('total_vocs');

            $posCount = $rows->where('sentiment', 'Positive')->sum('total_vocs');
            $negCount = $rows->where('sentiment', 'Negative')->sum('total_vocs');

            $posPercent = $totalVal > 0 ? ($posCount / $totalVal) * 100 : 0;
            $negPercent = $totalVal > 0 ? ($negCount / $totalVal) * 100 : 0;

            $sentimentScore = round(($posPercent - $negPercent) * 5 / 100, 1);

            return [
                'category'        => $category,
                'sentiment_score' => $sentimentScore,
                'mentions'        => $totalVal,
                'children'        => $rows->map(fn($r) => [
                    'label'     => $r->main_observation,
                    'sentiment' => $r->sentiment,
                    'mentions'  => $r->total_vocs,
                ])->values(),
            ];
        });

        $this->positiveThemes = $formattedThemes->filter(fn($t) => $t['sentiment_score'] > 0)
            ->sortByDesc('mentions')
            ->take(5)
            ->values();

        $this->negativeThemes = $formattedThemes->filter(fn($t) => $t['sentiment_score'] < 0)
            ->sortByDesc('mentions')
            ->take(5)
            ->values();
    }

    public function toggleTheme($index)
    {
        $this->openTheme = $this->openTheme === $index ? null : $index;
    }
    
    public function render()
    {
        return view('livewire.survey.ai-analysis');
    }
}
