<?php

namespace App\Livewire\Demo;

use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class InsightSelector extends Component
{
    public $questions = [];
    public $rows = [];
    public $selectedQuestion = null;
    public $answer = null;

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

    public function generateInsight($question)
    {
        $this->answer = null;
        $this->selectedQuestion = null;

        $this->selectedQuestion = $question;
        sleep(rand(1, 2));
        $this->answer = $this->computeAnswer($question);
    }


    public function computeAnswer($q)
    {
        $collection = collect($this->rows);
        $header = $collection->shift();
        $data = $collection->map(fn($row) => array_combine($header, $row))->filter();

        switch ($q) {
            case "Which states have the highest number of leads?":
                return $data->groupBy('Lead State')
                    ->map(fn($group) => $group->count())
                    ->sortDesc()
                    ->take(5)
                    ->toArray();

            case "What is the most common house type among the leads?":
                return $data->groupBy('House Type')
                    ->map(fn($group) => $group->count())
                    ->sortDesc()
                    ->take(1)
                    ->toArray();

            case "How many leads are currently in progress vs. cancelled?":
                return $data->groupBy('Lead Status')
                    ->map(fn($group) => $group->count())
                    ->toArray();

            case "What is the average site size for independent houses vs. apartments?":
                return $data->groupBy('House Type')
                    ->map(fn($group) => round($group->avg('Site Size'), 2))
                    ->toArray();

            case "Which zones (North/South/Central) have the most scheduled site visits?":
                return $data->where('Visit Status', 'Scheduled')
                    ->groupBy('Zone')
                    ->map(fn($group) => $group->count())
                    ->sortDesc()
                    ->toArray();

            case "What are the most common free-text feedback categories?":
                return $data->groupBy('Free Text Category')
                    ->map(fn($group) => $group->count())
                    ->sortDesc()
                    ->take(5)
                    ->toArray();

            case "Which feedback categories are associated with negative sentiments?":
                return $data->where('Sentiments', 'Negative')
                    ->groupBy('Free Text Category')
                    ->map(fn($group) => $group->count())
                    ->sortDesc()
                    ->take(5)
                    ->toArray();

            case "Is there a correlation between sentiment and NPS score?":
                return $data->groupBy('Sentiments')
                    ->map(fn($group) => round($group->avg('NPS Rating'), 2))
                    ->toArray();

            case "What proportion of leads fall into Promoter / Passive / Detractor based on NPS?":
                return [
                    'Promoter' => $data->where('NPS Rating', '>=', 9)->count(),
                    'Passive' => $data->whereBetween('NPS Rating', [7, 8])->count(),
                    'Detractor' => $data->where('NPS Rating', '<=', 6)->count(),
                ];

            case "What is the average NPS score by state or zone?":
                return [
                    'By State' => $data->groupBy('Lead State')->map(fn($group) => round($group->avg('NPS Rating'), 2))->sortDesc()->toArray(),
                    'By Zone' => $data->groupBy('Zone')->map(fn($group) => round($group->avg('NPS Rating'), 2))->sortDesc()->toArray()
                ];

            case "Which lead sources generate the most promoters?":
                return $data->where('NPS Rating', '>=', 9)
                    ->groupBy('Lead Source')
                    ->map(fn($group) => $group->count())
                    ->sortDesc()
                    ->toArray();

            case "Do rescheduled or cancelled visits affect NPS scores or sentiment negatively?":
                $visitTypes = ['Rescheduled', 'Cancelled'];
                return collect($visitTypes)->mapWithKeys(function ($status) use ($data) {
                    $filtered = $data->where('Visit Status', $status);
                    return [
                        $status => [
                            'Avg NPS' => round($filtered->avg('NPS Rating'), 2),
                            'Neg Sentiments' => $filtered->where('Sentiments', 'Negative')->count(),
                        ]
                    ];
                })->toArray();

            case "What journey stages are most associated with high satisfaction (positive sentiment + high NPS)?":
                return $data->where('Sentiments', 'Positive')->where('NPS Rating', '>=', 9)
                    ->groupBy('Journey')
                    ->map(fn($group) => $group->count())
                    ->sortDesc()
                    ->toArray();

            case "Which cities consistently generate high NPS scores and positive feedback?":
                return $data->where('Sentiments', 'Positive')->where('NPS Rating', '>=', 9)
                    ->groupBy('Lead City')
                    ->map(fn($group) => round($group->avg('NPS Rating'), 2))
                    ->sortDesc()
                    ->take(5)
                    ->toArray();
        }

        return null;
    }

    public function render()
    {
        return view('livewire.demo.insight-selector');
    }
}
