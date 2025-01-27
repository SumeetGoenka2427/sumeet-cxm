<div>
    <div class="dashboardMain" style="padding-top:76px">
        <div class="container-fluid">
            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center gap-3 mb-3 border-bottom pb-2">
                    <h3 class="fw-semibold mb-0 fs-6">Trend Chart</h3>
                </div>
                <div id="trendChart"></div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script>
        $(document).ready(function() {

            var npsData = @json($npsData);

            if (npsData && Object.keys(npsData).length) {
                var seriesData = Object.keys(npsData).map(surveyName => {
                    return {
                        name: surveyName,
                        data: Object.values(npsData[surveyName])
                    };
                });

                var months = Object.values(npsData).reduce((acc, data) => {
                    return acc.concat(Object.keys(data));
                }, []);
                var uniqueMonths = Array.from(new Set(months)).sort();

                var monthNames = {
                    '01': 'Jan',
                    '02': 'Feb',
                    '03': 'Mar',
                    '04': 'Apr',
                    '05': 'May',
                    '06': 'Jun',
                    '07': 'Jul',
                    '08': 'Aug',
                    '09': 'Sep',
                    '10': 'Oct',
                    '11': 'Nov',
                    '12': 'Dec'
                };

                var xAxisCategories = uniqueMonths.map(month => monthNames[month.slice(-2)]);

                Highcharts.chart('trendChart', {
                    chart: {
                        type: 'spline'
                    },
                    title: {
                        text: null
                    },
                    xAxis: {
                        categories: xAxisCategories,
                        accessibility: {
                            description: 'Months of the year'
                        }
                    },
                    yAxis: {
                        title: {
                            text: 'NPS'
                        },
                        labels: {
                            format: '{value}'
                        }
                    },
                    tooltip: {
                        crosshairs: true,
                        shared: true
                    },
                    plotOptions: {
                        spline: {
                            marker: {
                                radius: 4,
                                lineColor: '#666666',
                                lineWidth: 1
                            }
                        }
                    },
                    series: seriesData
                });

                $('.highcharts-credits').hide();
            }
        });
    </script>


</div>
