<?php

namespace App\Livewire\Charts;

use Livewire\Component;
use Asantibanez\LivewireCharts\Models\PieChartModel;

class NpsChart extends Component
{
    public $npsData;

    public function mount($npsData)
    {
        $this->npsData = $npsData;
    }

    public function render()
    {
        $chart = (new PieChartModel())
            ->setTitle('State-wise CSAT Score')
            ->setAnimated(true);

        foreach ($this->npsData as $data) {
            $chart->addSlice(
                $data['state'],
                $data['csat_score'],
                $this->getHeatmapColor($data['csat_score'])
            );
        }

        return view('livewire.charts.nps-chart', [
            'chart' => $chart,
        ]);
    }

    private function getHeatmapColor($nps)
    {
        if ($nps >= 3.5) return '#008000'; // Green
        if ($nps >= 2) return '#FFA500'; // Orange
        return '#FF0000'; // Red
    }
}
