<?php

namespace App\Livewire\Demo;

use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class InsightSelector extends Component
{
    public $questions = [];
    public $selectedQuestions = [];
    public $answers = [];
    public $rows = [];
    public $showAnswers = false;

    public function mount()
    {
        $filePath = storage_path('app/public/excel/demo-data.xlsx');
        $this->rows = Excel::toArray([], $filePath)[0];
        $this->questions = [
            "Which states have the highest number of leads?",
            "What is the most common house type among the leads?",
            "How many leads are currently in progress vs. cancelled?",
            "What is the average site size for independent houses vs. apartments?",
            "Which zones (North/South/Central) have the most scheduled site visits?",
            "What are the most common free-text feedback categories?",
            "Which feedback categories are associated with negative sentiments?",
            "Is there a correlation between sentiment and NPS score?",
            "What proportion of leads fall into Promoter / Passive / Detractor based on NPS?",
            "What is the average NPS score by state or zone?",
            "Which lead sources generate the most promoters?",
            "Do rescheduled or cancelled visits affect NPS scores or sentiment negatively?",
            "What journey stages are most associated with high satisfaction (positive sentiment + high NPS)?",
            "Which cities consistently generate high NPS scores and positive feedback?"
        ];
    }

    public function generateInsights()
    {
        $this->showAnswers = true;
    }

    public function clearSelection()
    {
        $this->selectedQuestions = [];
        $this->showAnswers = false;
        $this->answers = [];
    }

    public function computeAnswers()
    {
        $collection = collect($this->rows);
        $header = $collection->shift();
        $data = $collection->map(fn($row) => array_combine($header, $row))->filter();

        $answers = [];

        foreach ($this->selectedQuestions as $q) {
            switch ($q) {
                case "Which states have the highest number of leads?":
                    $answers[$q] = $data->groupBy('Lead State')
                        ->map(fn($group) => $group->count())
                        ->sortDesc()
                        ->take(5);
                    break;

                case "What is the most common house type among the leads?":
                    $answers[$q] = $data->groupBy('House Type')
                        ->map(fn($group) => $group->count())
                        ->sortDesc()
                        ->take(1);
                    break;

                case "How many leads are currently in progress vs. cancelled?":
                    $answers[$q] = $data->groupBy('Lead Status')
                        ->map(fn($group) => $group->count());
                    break;

                case "What is the average site size for independent houses vs. apartments?":
                    $answers[$q] = $data->groupBy('House Type')
                        ->map(fn($group) => round($group->avg('Site Size'), 2));
                    break;

                case "Which zones (North/South/Central) have the most scheduled site visits?":
                    $answers[$q] = $data->where('Visit Status', 'Scheduled')
                        ->groupBy('Zone')
                        ->map(fn($group) => $group->count())
                        ->sortDesc();
                    break;

                case "What are the most common free-text feedback categories?":
                    $answers[$q] = $data->groupBy('Free Text Category')
                        ->map(fn($group) => $group->count())
                        ->sortDesc()
                        ->take(5);
                    break;

                case "Which feedback categories are associated with negative sentiments?":
                    $answers[$q] = $data->where('Sentiments', 'Negative')
                        ->groupBy('Free Text Category')
                        ->map(fn($group) => $group->count())
                        ->sortDesc()
                        ->take(5);
                    break;

                case "Is there a correlation between sentiment and NPS score?":
                    $answers[$q] = $data->groupBy('Sentiments')
                        ->map(fn($group) => round($group->avg('NPS Rating'), 2));
                    break;

                case "What proportion of leads fall into Promoter / Passive / Detractor based on NPS?":
                    $categories = [
                        'Promoter' => $data->where('NPS Rating', '>=', 9),
                        'Passive' => $data->whereBetween('NPS Rating', [7, 8]),
                        'Detractor' => $data->where('NPS Rating', '<=', 6),
                    ];
                    $answers[$q] = collect($categories)->map(fn($group) => $group->count());
                    break;

                case "What is the average NPS score by state or zone?":
                    $answers[$q] = [
                        'By State' => $data->groupBy('Lead State')->map(fn($group) => round($group->avg('NPS Rating'), 2))->sortDesc(),
                        'By Zone' => $data->groupBy('Zone')->map(fn($group) => round($group->avg('NPS Rating'), 2))->sortDesc()
                    ];
                    break;

                case "Which lead sources generate the most promoters?":
                    $answers[$q] = $data->where('NPS Rating', '>=', 9)
                        ->groupBy('Lead Source')
                        ->map(fn($group) => $group->count())
                        ->sortDesc();
                    break;

                case "Do rescheduled or cancelled visits affect NPS scores or sentiment negatively?":
                    $visitTypes = ['Rescheduled', 'Cancelled'];
                    $answers[$q] = collect($visitTypes)->mapWithKeys(function ($status) use ($data) {
                        $filtered = $data->where('Visit Status', $status);
                        return [
                            $status => [
                                'Avg NPS' => round($filtered->avg('NPS Rating'), 2),
                                'Neg Sentiments' => $filtered->where('Sentiments', 'Negative')->count(),
                            ]
                        ];
                    });
                    break;

                case "What journey stages are most associated with high satisfaction (positive sentiment + high NPS)?":
                    $filtered = $data->where('Sentiments', 'Positive')->where('NPS Rating', '>=', 9);
                    $answers[$q] = $filtered->groupBy('Journey')
                        ->map(fn($group) => $group->count())
                        ->sortDesc();
                    break;

                case "Which cities consistently generate high NPS scores and positive feedback?":
                    $filtered = $data->where('Sentiments', 'Positive')->where('NPS Rating', '>=', 9);
                    $answers[$q] = $filtered->groupBy('Lead City')
                        ->map(fn($group) => round($group->avg('NPS Rating'), 2))
                        ->sortDesc()
                        ->take(5);
                    break;
            }
        }
        return $answers;
    }

    public function render()
    {
        return view('livewire.demo.insight-selector');
    }
}
