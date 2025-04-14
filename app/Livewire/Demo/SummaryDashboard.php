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
