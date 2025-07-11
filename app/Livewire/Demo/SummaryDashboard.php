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
    public $wordCloudData = [];
    public $npsData = [];
    public $promoterWords = [];
    public $passiveWords = [];
    public $detractorWords = [];
    public $feedbacks = [];

    public function mount()
    {
        // $filePath = storage_path('app/public/excel/demo-data.xlsx');
        // $data = Excel::toArray([], $filePath)[0];
        // $headers = array_map('trim', $data[0]);
        // $rows = array_slice($data, 1);

        // $leads = collect($rows)->map(fn($row) => array_combine($headers, $row))->filter();

        $this->wordCloudData = $this->wordCloud();
        $this->feedbacks = $this->marqeeText();

        $this->promoterWords = $this->wordCloudData['promoter'];
        $this->passiveWords = $this->wordCloudData['passive'];
        $this->detractorWords = $this->wordCloudData['detractor'];

        // $this->surveyNps = $this->calculateNps($leads, 'Journey');
        // $this->stateNps = $this->calculateNps($leads, 'Lead State')->sortByDesc('nps')->take(5)->values();
        // $this->leadSourceNps = $this->calculateNps($leads, 'Lead Source')->sortByDesc('nps')->values();
        // $this->projectDescriptionNps = $this->calculateNps($leads, 'Project Description')->sortByDesc('nps')->values();
        // $this->npsData = $this->npsData($leads);
        // $this->wordCloud = $this->generateWordCloud($leads);
        // $this->sentimentScores = $leads->groupBy('Sentiments')->map(fn($g) => $g->count())->toArray();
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

    public function marqeeText()
    {
        $feedbackWithScores = [
            ['score' => 10, 'text' => "It was pretty quick and easy to place my order."],
            ['score' => 1, 'text' => "My location wasn’t recognized on the delivery app, had to enter a nearby area."],
            ['score' => 10, 'text' => "Super fast service — I ordered and the food was at my table in minutes. Impressive!"],
            ['score' => 10, 'text' => "Excellent online ordering interface, very user-friendly."],
            ['score' => 10, 'text' => "Food came out really quick and was steaming hot!"],
            ['score' => 1, 'text' => "I visited yesterday and no one attended me for a long time."],
            ['score' => 1, 'text' => "Didn’t receive the OTP for confirming my reservation."],
            ['score' => 10, 'text' => "The staff was very polite and understanding of my dietary needs."],
            ['score' => 1, 'text' => "Wanted a 9 PM dinner reservation, but they shut early at 8:30 PM."],
            ['score' => 9, 'text' => "I didn’t get any response after placing an order online for over 6 hours."],
            ['score' => 10, 'text' => "Ajay was excellent — helped me pick the right thali combo."],
            ['score' => 1, 'text' => "Earliest table was only available next day — quite frustrating."],
            ['score' => 10, 'text' => "Responsive staff and quick service. Very satisfied!"],
            ['score' => 9, 'text' => "Another cafe gave more food at the same price."],
            ['score' => 10, 'text' => "The server explained everything on the menu — very helpful."],
            ['score' => 1, 'text' => "We waited over 2 hours even after our scheduled table booking."],
            ['score' => 1, 'text' => "We were just 15 mins late but they refused to hold our table."],
            ['score' => 10, 'text' => "Really quick service — got my food instantly after I placed the order."],
            ['score' => 9, 'text' => "A bit pricier compared to similar South Indian cafes nearby."],
            ['score' => 9, 'text' => "Why do I need to pay in advance for just reserving a table?"],
            ['score' => 10, 'text' => "Fast and easy ordering experience."],
            ['score' => 10, 'text' => "Menu was clear and food details were nicely explained."],
            ['score' => 10, 'text' => "Shaynaya, our server, was very informative and helpful throughout."],
            ['score' => 10, 'text' => "Loved the interactive menu — choosing items was fun!"],
            ['score' => 9, 'text' => "The chefs did an excellent job — way beyond expectations."],
            ['score' => 10, 'text' => "The entire dining experience was timely and professional. Kudos to the team!"],
        ];


        shuffle($feedbackWithScores);
        $selected = array_slice($feedbackWithScores, 0, 7);

        return $selected;
    }

    public function wordCloud()
    {
        // Sample feedback with scores
        $feedbackWithScores = [
            ['text' => "Service was quick and ordering was very smooth", 'customer' => 'Cust 47', 'state' => 'Uttar Pradesh', 'score' => 10],
            ['text' => "My table wasn't cleaned properly when I arrived", 'customer' => 'Cust 259', 'state' => 'Telangana', 'score' => 1],
            ['text' => "Loved how quickly I got my filter coffee and dosa! Great staff too.", 'customer' => 'Cust 351', 'state' => 'Telangana', 'score' => 10],
            ['text' => "Website was easy to navigate for advance table booking", 'customer' => 'Cust 368', 'state' => 'Maharashtra', 'score' => 10],
            ['text' => "Food arrived super fast, piping hot!", 'customer' => 'Cust 372', 'state' => 'Delhi', 'score' => 9],
            ['text' => "I waited over 30 mins and no one came to take the order", 'customer' => 'Cust 379', 'state' => 'Delhi', 'score' => 1],
            ['text' => "Didn't receive OTP for online order confirmation", 'customer' => 'Cust 458', 'state' => 'Maharashtra', 'score' => 3],
            ['text' => "The waiter was very polite and helped me choose the right dishes", 'customer' => 'Cust 587', 'state' => 'Telangana', 'score' => 10],
            ['text' => "I wanted a late dinner slot, but the kitchen closed by 9 PM", 'customer' => 'Cust 728', 'state' => 'Telangana', 'score' => 6],
            ['text' => "Placed an order online, but didn’t get any confirmation call", 'customer' => 'Cust 730', 'state' => 'Gujarat', 'score' => 4],
            ['text' => "Ravi, the server, was extremely helpful and gave great suggestions", 'customer' => 'Cust 778', 'state' => 'Karnataka', 'score' => 10],
            ['text' => "They told me the earliest dine-in slot is next day, I was disappointed", 'customer' => 'Cust 822', 'state' => 'West Bengal', 'score' => 2],
            ['text' => "Very responsive staff. Loved the hospitality!", 'customer' => 'Cust 913', 'state' => 'Delhi', 'score' => 10],
            ['text' => "They suggested the perfect dishes for my family. Really thoughtful!", 'customer' => 'Cust 1008', 'state' => 'Delhi', 'score' => 10],
            ['text' => "The staff explained all the ingredients very clearly. Felt cared for.", 'customer' => 'Cust 1031', 'state' => 'Rajasthan', 'score' => 9],
            ['text' => "Had to wait 20 mins even after reserving a table. Frustrating!", 'customer' => 'Cust 1044', 'state' => 'Gujarat', 'score' => 3],
            ['text' => "We asked the waiter to hold the table for 10 mins, but he declined", 'customer' => 'Cust 1126', 'state' => 'Telangana', 'score' => 4],
            ['text' => "Great experience — from taking the order to serving — all very quick", 'customer' => 'Cust 1129', 'state' => 'Tamil Nadu', 'score' => 10],
            ['text' => "Food is great but pricing is higher than similar cafes nearby", 'customer' => 'Cust 1138', 'state' => 'Maharashtra', 'score' => 6],
            ['text' => "Not comfortable paying in advance for a dine-in reservation", 'customer' => 'Cust 1141', 'state' => 'Maharashtra', 'score' => 5],
            ['text' => "Ordering was very easy and staff was helpful", 'customer' => 'Cust 1143', 'state' => 'Maharashtra', 'score' => 9],
            ['text' => "Well-prepared and flavorful food", 'customer' => 'Cust 1154', 'state' => 'Maharashtra', 'score' => 10],
            ['text' => "Shreya, the server, was super friendly and guided me well", 'customer' => null, 'state' => 'Karnataka', 'score' => 10],
            ['text' => "Loved the food selection game to choose my meal — fun experience", 'customer' => null, 'state' => 'Tamil Nadu', 'score' => 9],
            ['text' => "The chefs did an amazing job — food was authentic and delicious", 'customer' => null, 'state' => 'Maharashtra', 'score' => 10],
            ['text' => "We finished dinner 15 minutes early, and staff even packed leftovers nicely", 'customer' => null, 'state' => 'Karnataka', 'score' => 10],
        ];


        $groups = [
            'promoter' => [],
            'passive' => [],
            'detractor' => [],
        ];

        // Categorize feedback
        foreach ($feedbackWithScores as $entry) {
            $score = $entry['score'];
            $text = $entry['text'];

            if ($score >= 9) {
                $groups['promoter'][] = $text;
            } elseif ($score >= 7) {
                $groups['passive'][] = $text;
            } else {
                $groups['detractor'][] = $text;
            }
        }

        $result = [];

        foreach ($groups as $type => $texts) {
            $keywords = [];

            foreach ($texts as $sentence) {
                $words = array_filter(
                    explode(' ', strtolower(preg_replace('/[^\w\s]/', '', $sentence)))
                );

                foreach ($words as $word) {
                    if (strlen($word) > 3) {
                        if (!isset($keywords[$word])) {
                            $keywords[$word] = ['weight' => 1, 'sentences' => [$sentence]];
                        } else {
                            $keywords[$word]['weight']++;
                            if (!in_array($sentence, $keywords[$word]['sentences'])) {
                                $keywords[$word]['sentences'][] = $sentence;
                            }
                        }
                    }
                }
            }

            $wordCloudData = [];
            foreach ($keywords as $word => $data) {
                $wordCloudData[] = [
                    'name' => ucfirst($word),
                    'weight' => $data['weight'],
                    'sentences' => $data['sentences']
                ];
            }

            $result[$type] = $wordCloudData;
        }

        return $result;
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

    public function render()
    {
        return view('livewire.demo.summary-dashboard');
    }
}
