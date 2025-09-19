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
    public $selectedFeedback = '';
    public $selectedScore = '';
    public $showModal = false;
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
    public function showFeedback($data)
    {
        [$text, $score] = $data; 
        $this->selectedFeedback = $text;
        $this->selectedScore = $score;
        $this->showModal = true;
    }
    public function closeModal()
    {
        $this->showModal = false;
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
            ['score' => 10, 'text' => "Opened my savings account in just 10 minutes. Great efficiency!"],
            ['score' => 1,  'text' => "Couldn't access net banking for days, no proper help received."],
            ['score' => 10, 'text' => "Loan approval was seamless and completely digital. Impressed!"],
            ['score' => 10, 'text' => "Mobile app is intuitive and works without lag."],
            ['score' => 10, 'text' => "Customer care resolved my complaint on first call."],
            ['score' => 1,  'text' => "ATM near my branch is always out of cash."],
            ['score' => 1,  'text' => "Had to visit the branch 3 times just to update KYC."],
            ['score' => 10, 'text' => "Bank manager personally helped with loan queries. Appreciated!"],
            ['score' => 9,  'text' => "Took some time to reach support but service was good."],
            ['score' => 1,  'text' => "Online fund transfer failed multiple times today."],
            ['score' => 10, 'text' => "Very easy to block and reissue ATM card online."],
            ['score' => 10, 'text' => "Super fast UPI setup and instant payments."],
            ['score' => 10, 'text' => "Staff at the branch were polite and knowledgeable."],
            ['score' => 9,  'text' => "Loan documentation took longer than expected."],
            ['score' => 10, 'text' => "Net banking has improved a lot lately."],
            ['score' => 1,  'text' => "Account was frozen without notice due to system error."],
            ['score' => 1,  'text' => "Cash deposit machine was not working on two visits."],
            ['score' => 10, 'text' => "Re-issued debit card arrived in 3 days — excellent turnaround!"],
            ['score' => 9,  'text' => "SMS alerts are useful, but a bit too frequent."],
            ['score' => 10, 'text' => "Loan tracking on the app is a great feature!"],
            ['score' => 9,  'text' => "Branch staff was courteous and explained charges clearly."],
            ['score' => 1,  'text' => "Still waiting for account statement request after 4 days."],
        ];

        shuffle($feedbackWithScores);
        $selected = array_slice($feedbackWithScores, 0, 7);

        return $selected;
    }

    public function wordCloud()
    {
        $feedbackWithScores = [
            ['text' => "Account opening was super fast and paperless", 'customer' => 'Cust 104', 'state' => 'Delhi', 'score' => 10],
            ['text' => "Customer care put me on hold for 20 minutes", 'customer' => 'Cust 205', 'state' => 'Maharashtra', 'score' => 1],
            ['text' => "The mobile app is smooth and user-friendly", 'customer' => 'Cust 312', 'state' => 'Karnataka', 'score' => 10],
            ['text' => "ATM near my home is always out of service", 'customer' => 'Cust 406', 'state' => 'Tamil Nadu', 'score' => 2],
            ['text' => "Loan disbursement was very quick", 'customer' => 'Cust 478', 'state' => 'Gujarat', 'score' => 9],
            ['text' => "I couldn’t reset my password — kept getting errors", 'customer' => 'Cust 531', 'state' => 'Punjab', 'score' => 1],
            ['text' => "Branch executive was polite and gave proper information", 'customer' => 'Cust 589', 'state' => 'Kerala', 'score' => 10],
            ['text' => "Net banking blocked my login even after correct credentials", 'customer' => 'Cust 634', 'state' => 'West Bengal', 'score' => 3],
            ['text' => "Good experience overall, staff was welcoming", 'customer' => 'Cust 703', 'state' => 'Rajasthan', 'score' => 9],
            ['text' => "Mobile notifications are very prompt", 'customer' => 'Cust 745', 'state' => 'Haryana', 'score' => 10],
            ['text' => "Unable to generate account statement on portal", 'customer' => 'Cust 804', 'state' => 'Uttar Pradesh', 'score' => 4],
            ['text' => "Staff helped me close my loan early without charges", 'customer' => 'Cust 879', 'state' => 'Odisha', 'score' => 10],
            ['text' => "App is nice but could use dark mode", 'customer' => 'Cust 902', 'state' => 'Bihar', 'score' => 8],
            ['text' => "Had to submit documents twice for credit card", 'customer' => 'Cust 938', 'state' => 'Assam', 'score' => 5],
            ['text' => "Call center was quick and helpful", 'customer' => 'Cust 997', 'state' => 'Chhattisgarh', 'score' => 10],
        ];

        $groups = [
            'promoter' => [],
            'passive' => [],
            'detractor' => [],
        ];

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
