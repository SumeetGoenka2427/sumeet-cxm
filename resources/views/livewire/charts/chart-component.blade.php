<div>
    @if ($chart)
        <!-- Render the chart model dynamically based on the chart type -->
        @if ($chart instanceof Asantibanez\LivewireCharts\Models\ColumnChartModel)
            <div style="height: 300px; width: 100%;">
                <livewire:livewire-column-chart :column-chart-model="$chart" />
            </div>
        @elseif ($chart instanceof Asantibanez\LivewireCharts\Models\PieChartModel)
            <div style="height: 300px; width: 100%;">
                <livewire:livewire-pie-chart :pie-chart-model="$chart" />
            </div>
        @elseif ($chart instanceof Asantibanez\LivewireCharts\Models\LineChartModel)
            <div style="height: 300px; width: 100%;">
                <livewire:livewire-line-chart key="{{ $chart->reactiveKey() }}" :line-chart-model="$chart" />
            </div>
        @elseif ($chart instanceof Asantibanez\LivewireCharts\Models\MultiColumnChartModel)
            <div style="height: 300px; width: 100%;">
                <livewire:livewire-multi-column-chart :multi-column-chart-model="$chart" />
            </div>
        @elseif ($chart instanceof Asantibanez\LivewireCharts\Models\MultiLineChartModel)
            <div style="height: 300px; width: 100%;">
                <livewire:livewire-multi-line-chart :multi-line-chart-model="$chart" />
            </div>
        @elseif ($chart instanceof Asantibanez\LivewireCharts\Models\AreaChartModel)
            <div style="height: 300px; width: 100%;">
                <livewire:livewire-area-chart :area-chart-model="$chart" />
            </div>
        @elseif ($chart instanceof Asantibanez\LivewireCharts\Models\RadarChartModel)
            <div style="height: 300px; width: 100%;">
                <livewire:livewire-radar-chart :radar-chart-model="$chart" />
            </div>
        @elseif ($chart instanceof Asantibanez\LivewireCharts\Models\TreeMapChartModel)
            <div style="height: 300px; width: 100%;">
                <livewire:livewire-tree-map-chart :tree-map-chart-model="$chart" />
            </div>
        @elseif ($chart instanceof Asantibanez\LivewireCharts\Models\RadialChartModel)
            <div style="height: 300px; width: 100%;">
                <livewire:livewire-radial-chart :radial-chart-model="$chart" />
            </div>
        @else
            <p>Chart type not supported</p>
        @endif
    @else
        <p>No chart data available</p>
    @endif
</div>
