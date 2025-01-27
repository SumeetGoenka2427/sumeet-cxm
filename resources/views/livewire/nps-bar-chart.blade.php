<div>
    <div class="dashboardMain" style="padding-top:76px">
        <div class="container-fluid">
            <div id="nps-bar-chart" style="height: 400px;"></div>

            <div style="font-size: 0.9em;">
                <p>
                    <span style="color: red;">*</span> Data shown above is from open source. This may not be an accurate
                    comparison
                    however will give you a fair idea on where are we.
                </p>

                <p>
                    <span style="color: red;">*</span> The numbers will get changed every quarter basis the available
                    data.
                </p>

                <p>
                    <span style="color: red;">*</span> The average NPS of 5 other brands shown is 62.
                </p>
            </div>
        </div>
    </div>

    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Highcharts.chart('nps-bar-chart', {
                chart: {
                    type: 'bar',
                    plotBorderWidth: 1
                },
                title: {
                    text: 'NPS Scores by Brand'
                },
                xAxis: {
                    categories: ['QDegrees', 'Brand A', 'Brand B', 'Brand C', 'Brand D', 'Brand E'],
                    title: {
                        text: null
                    },
                    labels: {
                        style: {
                            fontSize: '14px'
                        }
                    }
                },
                yAxis: {
                    title: {
                        text: 'NPS Score'
                    },
                    labels: {
                        style: {
                            fontSize: '14px'
                        }
                    }
                },
                tooltip: {
                    headerFormat: '<span style="font-size:10px">{point.key}</span><br/>',
                    pointFormat: '<b>{point.y}</b> NPS Score'
                },
                plotOptions: {
                    bar: {
                        dataLabels: {
                            enabled: true,
                            color: '#FFFFFF',
                            style: {
                                textShadow: '0 0 3px black'
                            }
                        },
                        colorByPoint: true,
                        colors: ['#1f77b4', '#ff7f0e', '#2ca02c', '#d62728', '#9467bd', '#8c564b']
                    }
                },
                series: [{
                    name: 'NPS Score',
                    data: [85, 85, 81, 67, 55, 22]
                }]
            });
            $('.highcharts-credits').hide();
        });
    </script>

</div>
