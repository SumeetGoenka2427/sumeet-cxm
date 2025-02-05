<?php

namespace App\Livewire\Charts;

use Livewire\Component;
use Asantibanez\LivewireCharts\Models\LineChartModel;

class MultiLineChartComponent extends Component
{
    public function render()
    {
        $multiLineChart = (new LineChartModel())
            ->multiLine()
            ->setTitle('Sales Performance Over Time')
            ->addSeriesPoint('Product A', 'Jan', 150)
            ->addSeriesPoint('Product A', 'Feb', 200)
            ->addSeriesPoint('Product A', 'Mar', 250)
            ->addSeriesPoint('Product B', 'Jan', 180)
            ->addSeriesPoint('Product B', 'Feb', 220)
            ->addSeriesPoint('Product B', 'Mar', 270)
            ->addSeriesPoint('Product C', 'Jan', 130)
            ->addSeriesPoint('Product C', 'Feb', 180)
            ->addSeriesPoint('Product C', 'Mar', 210)
            ->setAnimated(true)
            ->withLegend();

        return view('livewire.multi-line-chart-component', compact('multiLineChart'));
    }
}
