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
            ['score' => 10, 'text' => "Its was pretty quick & easy"],
            ['score' => 1, 'text' => "My pin code is not reflecting, had to enter another pin code"],
            ['score' => 10, 'text' => "Birla Opus is really fast in service, barely 15 min I put a request on website and I got a call for fixing an appointment for site survey. The representative visited today itself. Great going!"],
            ['score' => 10, 'text' => "Excellent website"],
            ['score' => 10, 'text' => "Super fast"],
            ['score' => 1, 'text' => "I had registered yesterday and still havent received any call"],
            ['score' => 1, 'text' => "I didn’t get the OTP"],
            ['score' => 10, 'text' => "The executive was very polite & understanding"],
            ['score' => 1, 'text' => "I wanted a late evening time slot but was told that last slot is at 5:00 pm"],
            ['score' => 9, 'text' => "I didn’t get any call, have been waiting for over 6 hours"],
            ['score' => 10, 'text' => "Ajay was very helpful and gave all the info I needed"],
            ['score' => 1, 'text' => "Earliest slot available was tomorrow"],
            ['score' => 10, 'text' => "Very good service .. Responsive"],
            ['score' => 9, 'text' => "Berger measured our house and told us the paintable area was 900."],
            ['score' => 10, 'text' => "Opus executive was very helpful and explained everything in detail"],
            ['score' => 1, 'text' => "We had to wait for 2 hours after the scheduled time, whats the point of taking an appointment"],
            ['score' => 1, 'text' => "We were on our way and requested Ashish to wait for 15 min, but he denied and said will have to reschedule the visit"],
            ['score' => 10, 'text' => "Its was really quick, instantly after the call ended"],
            ['score' => 9, 'text' => "The costing received is almost 25% expensive than Berger"],
            ['score' => 9, 'text' => "Why should I pay advance even before the work starts?"],
            ['score' => 10, 'text' => "Quick & easy"],
            ['score' => 10, 'text' => "Pretty detailed"],
            ['score' => 10, 'text' => "Shaynaya was very informative and addressed all my queries"],
            ['score' => 10, 'text' => "Love the exercise, it was fun choosing the colours"],
            ['score' => 9, 'text' => "Excellent work by the painters, better than what we had imagined"],
            ['score' => 10, 'text' => "The project was delivered well within time committed .. Kudos to Team Birla Opus"],
        ];

        shuffle($feedbackWithScores);
        $selected = array_slice($feedbackWithScores, 0, 7);

        return $selected;
    }

    public function wordCloud()
    {
        // Sample feedback with scores
        $feedbackWithScores = [
            ['text' => "Its was pretty quick & easy", 'customer' => 'Cust 47', 'state' => 'Uttar Pradesh', 'score' => 10],
            ['text' => "My pin code is not reflecting, had to enter another pin code", 'customer' => 'Cust 259', 'state' => 'Telangana', 'score' => 1],
            ['text' => "Birla Opus is really fast in service, barely 15 min I put a request on website and I got a call for fixing an appointment for site survey. The representative visited today itself. Great going!", 'customer' => 'Cust 351', 'state' => 'Telangana', 'score' => 1],
            ['text' => "Excellent website", 'customer' => 'Cust 368', 'state' => 'Maharashtra', 'score' => 10],
            ['text' => "Super fast", 'customer' => 'Cust 372', 'state' => 'Delhi', 'score' => 1],
            ['text' => "I had registered yesterday and still havent received any call", 'customer' => 'Cust 379', 'state' => 'Delhi', 'score' => 9],
            ['text' => "I didn’t get the OTP", 'customer' => 'Cust 458', 'state' => 'Maharashtra', 'score' => 10],
            ['text' => "The executive was very polite & understanding", 'customer' => 'Cust 587', 'state' => 'Telangana', 'score' => 1],
            ['text' => "I wanted a late evening time slot but was told that last slot is at 5:00 pm", 'customer' => 'Cust 728', 'state' => 'Telangana', 'score' => 10],
            ['text' => "I didn’t get any call, have been waiting for over 6 hours", 'customer' => 'Cust 730', 'state' => 'Gujarat', 'score' => 9],
            ['text' => "Ajay was very helpful and gave all the info I needed", 'customer' => 'Cust 778', 'state' => 'Karnataka', 'score' => 10],
            ['text' => "Earliest slot available was tomorrow", 'customer' => 'Cust 822', 'state' => 'West Bengal', 'score' => 1],
            ['text' => "Very good service .. Responsive", 'customer' => 'Cust 913', 'state' => 'Delhi', 'score' => 1],
            ['text' => "Berger measured our house and told us the paintable area was 900.", 'customer' => 'Cust 1008', 'state' => 'Delhi', 'score' => 10],
            ['text' => "Opus executive was very helpful and explained everything in detail", 'customer' => 'Cust 1031', 'state' => 'Rajasthan', 'score' => 9],
            ['text' => "We had to wait for 2 hours after the scheduled time, whats the point of taking an appointment", 'customer' => 'Cust 1044', 'state' => 'Gujarat', 'score' => 9],
            ['text' => "We were on our way and requested Ashish to wait for 15 min, but he denied and said will have to reschedule the visit", 'customer' => 'Cust 1126', 'state' => 'Telangana', 'score' => 10],
            ['text' => "Its was really quick, instantly after the call ended", 'customer' => 'Cust 1129', 'state' => 'Tamil Nadu', 'score' => 10],
            ['text' => "The costing received is almost 25% expensive than Berger", 'customer' => 'Cust 1138', 'state' => 'Maharashtra', 'score' => 10],
            ['text' => "Why should I pay advance even before the work starts?", 'customer' => 'Cust 1141', 'state' => 'Maharashtra', 'score' => 10],
            ['text' => "Quick & easy", 'customer' => 'Cust 1143', 'state' => 'Maharashtra', 'score' => 9],
            ['text' => "Pretty detailed", 'customer' => 'Cust 1154', 'state' => 'Maharashtra', 'score' => 10],
            ['text' => "Shaynaya was very informative and addressed all my queries", 'customer' => null, 'state' => 'Karnataka', 'score' => null],
            ['text' => "Love the exercise, it was fun choosing the colours", 'customer' => null, 'state' => 'Tamil Nadu', 'score' => null],
            ['text' => "Excellent work by the painters, better than what we had imagined", 'customer' => null, 'state' => 'Maharashtra', 'score' => null],
            ['text' => "The project was delivered well within time committed .. Kudos to Team Birla Opus", 'customer' => null, 'state' => 'Karnataka', 'score' => null],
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
