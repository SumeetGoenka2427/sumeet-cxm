<?php

namespace App\Livewire\Charts;

use Livewire\Component;
use Asantibanez\LivewireCharts\Models\PieChartModel;
use Asantibanez\LivewireCharts\Models\ColumnChartModel;
use Asantibanez\LivewireCharts\Models\LineChartModel;
use Asantibanez\LivewireCharts\Models\AreaChartModel;
use Asantibanez\LivewireCharts\Models\RadarChartModel;
use Asantibanez\LivewireCharts\Models\TreeMapChartModel;

class ChartComponent extends Component
{
    public $chartData;
    public $chartType;
    public $title;
    public $lable;
    public $score;
    public $seriesKey;


    public function mount($chartData, $chartType, $title, $lable = 'lable', $score = 'score', $seriesKey = 'series')
    {
        $this->chartData = $chartData;
        $this->chartType = $chartType;
        $this->title = $title;
        $this->lable = $lable;
        $this->score = $score;
        $this->seriesKey = $seriesKey;
    }

    public function changeChartType($type)
    {
        $this->dispatch('chart-updated', [
            $this->chartType = $type,
        ]);
    }

    public function render()
    {
        $chart = null;

        switch ($this->chartType) {
            case 'pie':
                $chart = $this->getPieChart();
                break;
            case 'column':
                $chart = $this->getColumnChart();
                break;
            case 'line':
                $chart = $this->getMultiLineChart();
                break;
            case 'area':
                $chart = $this->getAreaChart();
                break;
            case 'radar':
                $chart = $this->getRadarChart();
                break;
            case 'treemap':
                $chart = $this->getTreeMapChart();
                break;
            default:
                $chart = $this->getColumnChart();
                break;
        }

        return view('livewire.charts.chart-component', [
            'chart' => $chart
        ]);
    }


    private function getRadarChart()
    {
        $radarChart = (new RadarChartModel())
            ->setTitle($this->title)
            ->setAnimated(true)
            ->withOnPointClickEvent('onRadarPointClick');

        foreach ($this->chartData as $data) {
            $color = $this->getNpsColor($data[$this->score]);

            $radarChart->addSeries(
                $data[$this->lable],
                $data[$this->lable],
                $data[$this->score],
                [
                    'data-label' => $data[$this->lable],
                    'color' => $color
                ]
            );
        }

        return $radarChart;
    }

    private function getNpsColor($score)
    {
        if ($score >= 60) {
            return '#008000';
        } elseif ($score >= 50) {
            return '#FFA500';
        }
        return '#FF0000';
    }



    private function getTreeMapChart()
    {
        $treeMapChart = (new TreeMapChartModel())
            ->setTitle($this->title)
            ->setAnimated(true)
            ->setDistributed(true)
            ->withOnBlockClickEvent('onTreeMapBlockClick');

        foreach ($this->chartData as $data) {
            $color = $this->getNpsColor($data[$this->score]);

            $treeMapChart->addSeriesBlock(
                $data[$this->lable],
                $data[$this->lable],
                $data[$this->score],
                [
                    'data-label' => $data[$this->lable],
                    'color' => $color
                ]
            );
        }

        return $treeMapChart;
    }


    private function getPieChart()
    {
        $pieChart = (new PieChartModel())
            ->setTitle($this->title)
            ->setAnimated(true);

        foreach ($this->chartData as $data) {
            $pieChart->addSlice(
                $data[$this->lable],
                $data[$this->score],
                $this->getNpsColor($data[$this->score])
            );
        }

        return $pieChart;
    }


    private function getColumnChart()
    {
        $columnChart = (new ColumnChartModel())
            ->setTitle($this->title)
            ->setAnimated(true);

        foreach ($this->chartData as $data) {
            $columnChart->addColumn(
                $data[$this->lable],
                $data[$this->score],
                $this->getHeatmapColor($data[$this->score])
            );
        }

        return $columnChart;
    }

    private function getMultiLineChart()
    {
        $lineChart = (new LineChartModel())
            ->multiLine()
            ->setTitle($this->title)
            ->setAnimated(true)
            ->withLegend();

        $groupedData = [];


        foreach ($this->chartData as $data) {
            $series = $data[$this->seriesKey];
            $lable = $data[$this->lable];
            $score = $data[$this->score];

            $groupedData[$series][$lable] = $score;
        }


        foreach ($groupedData as $seriesName => $points) {
            foreach ($points as $lable => $score) {
                $lineChart->addSeriesPoint($seriesName, $lable, $score);
            }
        }

        return $lineChart;
    }

    private function getLineChart()
    {
        $lineChart = (new LineChartModel())
            ->setTitle($this->title)
            ->setAnimated(true);

        foreach ($this->chartData as $data) {
            $lineChart->addPoint(
                $data[$this->lable],
                $data[$this->score],
                $this->getHeatmapColor($data[$this->score])
            );
        }

        return $lineChart;
    }


    private function getAreaChart()
    {
        $areaChart = (new AreaChartModel())
            ->setTitle($this->title)
            ->setAnimated(true);

        foreach ($this->chartData as $data) {
            $areaChart->addPoint(
                $data[$this->lable],
                $data[$this->score],
                $this->getHeatmapColor($data[$this->score])
            );
        }

        return $areaChart;
    }


    private function getSliceColor($value)
    {
        if ($value >= 4) return '#008000';
        if ($value >= 3) return '#FFA500';
        return '#FF0000';
    }


    private function getHeatmapColor($value)
    {
        if ($value >= 60) return '#008000';
        if ($value >= 50) return '#FFA500';
        return '#FF0000';
    }
}
