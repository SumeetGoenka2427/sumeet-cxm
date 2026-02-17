<?php

namespace App\Livewire\Demo;

use Livewire\Component;
use Illuminate\Support\Collection;

class ResponseAnalysis extends Component
{
    // Context Filters
    public string $selectedSector = 'Fintech'; // Default
    public string $timeRange = 'last_30_days';

    // Dashboard Data Properties
    public array $aiStatus = ['active' => true];
    public array $aiInsight = [];
    public Collection $channelPerformance;
    public Collection $timeZoneDistribution;
    public Collection $hourlyHeatmap;
    public Collection $abandonmentFunnel;
    public Collection $devicePerformance;

    // Calculated Metric
    public $goldenHour = null;

    public function mount()
    {
        $this->generateAiInsight();
        $this->loadChannelPerformance();
        // $this->loadTimeZoneData();
        $this->generateHourlyHeatmap();
        $this->loadOperationalMetrics();
    }

    /**
     * 1. AI Insight Logic: Simulates an algorithmic recommendation
     */
    private function generateAiInsight()
    {
        // In a real app, this would query an ML model or complex SQL query
        $this->aiInsight = [
            'title' => 'Optimization Insight',
            'message' => 'Trigger surveys via <strong>WhatsApp</strong> between <strong>10:00 AM - 11:00 AM</strong> (User Local Time).<br>Responses collected during this window show a <strong>+16 NPS</strong>',
            'type' => 'opportunity' // or 'risk'
        ];
    }

    public $dropOffInsights = [
        [
            'label' => 'Survey feels too long',
            'description' => 'Users abandon after 5–6 questions with no progress feedback.',
            'impact' => 28,
            'severity_color' => 'danger',
        ],
        [
            'label' => 'Unclear question wording',
            'description' => 'High hesitation time before exit on matrix-style questions.',
            'impact' => 19,
            'severity_color' => 'warning',
        ],
    ];


    public $responseLatency = [
        [
            'bucket' => '0–5 min',
            'responses' => 420,
            'nps' => 64,
            'intent' => 'High Intent',
            'status' => 'success',
        ],
        [
            'bucket' => '5–15 min',
            'responses' => 310,
            'nps' => 55,
            'intent' => 'Positive',
            'status' => 'primary',
        ],
        [
            'bucket' => '15–60 min',
            'responses' => 180,
            'nps' => 42,
            'intent' => 'Neutral',
            'status' => 'warning',
        ],
        [
            'bucket' => '1+ hour',
            'responses' => 90,
            'nps' => 28,
            'intent' => 'Low Intent',
            'status' => 'danger',
        ],
    ];


    /**
     * 2. Channel Performance: Adds Velocity and Volume metrics
     */
    private function loadChannelPerformance()
    {
        $this->channelPerformance = collect([
            [
                'name' => 'WhatsApp',
                'icon' => 'whatsapp', // Maps to bi-whatsapp
                'color' => 'success',
                'volume_count' => 1240,
                'volume_percentage' => 75, // For progress bar width
                'nps' => 58,
                'best_time' => '10am - 11am',
                'velocity' => '2.5 mins', // Avg time to open & complete
                'alert' => false
            ],
            [
                'name' => 'Email',
                'icon' => 'envelope',
                'color' => 'primary',
                'volume_count' => 850,
                'volume_percentage' => 45,
                'nps' => 42,
                'best_time' => '2pm - 4pm',
                'velocity' => '4.1 hours', // Slower velocity
                'alert' => false
            ],
            [
                'name' => 'SMS',
                'icon' => 'chat-dots',
                'color' => 'secondary',
                'volume_count' => 320,
                'volume_percentage' => 20,
                'nps' => 28,
                'best_time' => '6pm - 7pm',
                'velocity' => '15 mins',
                'alert' => true,
                'insight' => 'High Opt-out Rate'
            ]
        ]);
    }

    /**
     * 4. Heatmap Logic: Generates 24h Grid with Colors
     */
    private function generateHourlyHeatmap()
    {
        $hours = [];
        $data = [
            '06:00' => ['nps' => 20, 'count' => 45],
            '07:00' => ['nps' => 35, 'count' => 78],
            '08:00' => ['nps' => 42, 'count' => 110],
            '09:00' => ['nps' => 55, 'count' => 180],
            '10:00' => ['nps' => 72, 'count' => 260],
            '11:00' => ['nps' => 65, 'count' => 300],
            '12:00' => ['nps' => 58, 'count' => 210],
            '13:00' => ['nps' => 45, 'count' => 160],
            '14:00' => ['nps' => 40, 'count' => 130],
            '15:00' => ['nps' => 25, 'count' => 90],
            '16:00' => ['nps' => 15, 'count' => 60],
            '17:00' => ['nps' => 10, 'count' => 35],
        ];

        $this->goldenHour = null;

        foreach ($data as $time => $metrics) {

            $nps   = $metrics['nps'];
            $count = $metrics['count'];

            /** Color intensity logic */
            $bgColor = '#ffebee'; // Low
            if ($nps > 40) $bgColor = '#fff3e0';
            if ($nps > 50) $bgColor = '#e8f5e9';
            if ($nps > 60) $bgColor = '#c8e6c9';

            $isPeak = $nps > 60;

            if ($isPeak && !$this->goldenHour) {
                $this->goldenHour = $time;
            }

            $hours[] = [
                'time'      => $time,
                'nps'       => $nps,
                'count'     => $count,
                'bg_color'  => $bgColor,
                'is_peak'   => $isPeak,
            ];
        }

        $this->hourlyHeatmap = collect($hours);
    }

    /**
     * 5. Operational Metrics: Abandonment & Devices
     */
    private function loadOperationalMetrics()
    {
        // Funnel Data
        $this->abandonmentFunnel = collect([
            [
                'step_name' => 'Survey Opened',
                'retention_rate' => 100,
                'drop_rate' => 0,
                'is_drop_off_point' => false
            ],
            [
                'step_name' => 'First Question Answered',
                'retention_rate' => 85,
                'drop_rate' => 15,
                'is_drop_off_point' => false
            ],
            [
                'step_name' => 'Rating Selected',
                'retention_rate' => 60,
                'drop_rate' => 25, // Biggest drop
                'is_drop_off_point' => true // Flags Red in UI
            ],
            [
                'step_name' => 'Comment Submitted',
                'retention_rate' => 45,
                'drop_rate' => 15,
                'is_drop_off_point' => false
            ]
        ]);
    }

    public function exportChannelData()
    {
        // Placeholder for CSV export logic
        $this->dispatch('notify', 'Export started...');
    }
    
    public function render()
    {
        return view('livewire.demo.response-analysis');
    }
}
