<div>
    <div class="dashboardMain">
        <div class="profileHeader">
            <div class="d-flex align-items-center gap-2">
                <span id="greeting"></span>
            </div>
            <livewire:date-filter :filters="['survey', 'year', 'dateRange']" />
        </div>
        <div class="container-fluid">

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Sentiment Score Gauge</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-12 px-md-2">
                        <div class="border rounded-3 p-3">
                            <div id="sentiment-score-meter" style="height: 200px;"></div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info mt-4" role="alert">
                    Categories and sentiments basis the customer free text can be analyzed including % of each segment
                </div>

            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Sentiment Distribution</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-12 px-md-2">
                        <div class="border rounded-3 p-3">
                            <div id="sentiment-bar-chart" style="height: 300px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Sentiment vs NPS Analysis by Category (Parallel Coordinates Chart)</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-12 px-md-2">
                        <div class="border rounded-3 p-3">
                            <div id="parallel-coordinates-chart" style="height: 500px; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Sentiment vs NPS Analysis by Category (Spider Web Chart)</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-12 px-md-2">
                        <div class="border rounded-3 p-3">
                            <div style="width: 800px; height: 600px; margin: 0 auto;">
                                <canvas id="spiderChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Sentiment vs NPS Analysis by Category (Sankey Chart)</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-12 px-md-2">
                        <div class="border rounded-3 p-3">
                            <div id="sankeyContainer" style="width: 800px; height: 500px; margin: 0 auto;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Zone → State → Lead Source → NPS Rating (Alluvial Chart)</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-12 px-md-2">
                        <div class="border rounded-3 p-3">
                            <div id="alluvialChart2" style="width: 900px; height: 500px; margin: 0 auto;"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Lead Source vs Sentiment Heatmap</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-12 px-md-2">
                        <div class="border rounded-3 p-3">
                            <div id="heatmapChart" style="width: 900px; height: 500px; margin: 0 auto;"></div>
                        </div>
                    </div>
                </div>
            </div> --}}

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script src="https://code.highcharts.com/modules/wordcloud.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.highcharts.com/modules/sankey.js"></script>
    <script src="https://cdn.plot.ly/plotly-latest.min.js"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sentimentData = @json($overallSentimentData);

            Highcharts.chart('sentiment-score-meter', {
                chart: {
                    type: 'bar',
                    backgroundColor: '#f8f9fa',
                    height: 200
                },
                title: {
                    text: 'Sentiment Score (-5 to +5)',
                    align: 'left',
                    style: {
                        fontSize: '16px'
                    }
                },
                xAxis: {
                    categories: ['Score'],
                    visible: false
                },
                yAxis: {
                    min: -5,
                    max: 5,
                    tickInterval: 1,
                    title: {
                        text: null
                    },
                    plotBands: [{
                        from: -5,
                        to: 0,
                        color: 'rgba(255, 99, 132, 0.2)',
                        label: {
                            text: 'Negative',
                            align: 'left',
                            style: {
                                color: '#c00'
                            }
                        }
                    }, {
                        from: 0,
                        to: 5,
                        color: 'rgba(76, 175, 80, 0.2)',
                        label: {
                            text: 'Positive',
                            align: 'right',
                            style: {
                                color: '#0a0'
                            }
                        }
                    }],
                    plotLines: [{
                        color: '#000',
                        width: 3,
                        value: sentimentData.score,
                        zIndex: 5,
                        label: {
                            text: `Score: ${sentimentData.score.toFixed(2)}`,
                            align: 'center',
                            y: -10,
                            style: {
                                fontWeight: 'bold',
                                color: '#000'
                            }
                        }
                    }]
                },
                series: [{
                    name: 'Range',
                    data: [10], // Full length
                    color: 'transparent',
                    borderWidth: 0,
                    showInLegend: false
                }],
                tooltip: {
                    enabled: false
                },
                credits: {
                    enabled: false
                }
            });
        });
    </script>


    <script>
        const parallelData = @json($loadPolarData);
        const categories = ['Sentiment Score', 'NPS Rating'];

        Highcharts.chart('parallel-coordinates-chart', {
            chart: {
                polar: true,
                type: 'line',
                backgroundColor: '#f8f9fa'
            },
            title: {
                text: '<b>Sentiment (-5 to +5) vs NPS (0–100)</b>',
                style: {
                    fontSize: '16px'
                }
            },
            pane: {
                size: '85%'
            },
            xAxis: {
                categories: categories,
                tickmarkPlacement: 'on',
                lineWidth: 0,
                labels: {
                    style: {
                        fontWeight: 'bold'
                    }
                }
            },
            yAxis: {
                gridLineInterpolation: 'polygon',
                lineWidth: 1,
                min: -5, // Sentiment minimum
                max: 100, // NPS maximum
                tickPositions: [-5, 0, 25, 50, 75, 100], // Explicit ticks for clarity
                labels: {
                    formatter: function() {
                        // Label Sentiment (-5 to +5) and NPS (0–100) clearly
                        return this.value === -5 ? '-5 (Negative)' :
                            this.value === 0 ? '0 (Neutral)' :
                            this.value === 100 ? '100 (Max NPS)' : this.value;
                    }
                },
                plotBands: [{
                    from: -5,
                    to: 0,
                    color: 'rgba(255, 100, 100, 0.1)', // Negative sentiment
                    label: {
                        text: 'Negative Sentiment',
                        align: 'center'
                    }
                }, {
                    from: 0,
                    to: 50,
                    color: 'rgba(255, 212, 96, 0.1)', // Low NPS
                    label: {
                        text: 'Low NPS',
                        align: 'center'
                    }
                }, {
                    from: 50,
                    to: 100,
                    color: 'rgba(100, 255, 100, 0.1)', // High NPS
                    label: {
                        text: 'High NPS',
                        align: 'center'
                    }
                }]
            },
            tooltip: {
                shared: true,
                pointFormat: '<span style="color:{series.color}">●</span> {series.name}: ' +
                    '<b>{point.y}</b> (' +
                    (this.x === 'Sentiment Score' ?
                        (point.y > 0 ? '+' : '') + '{point.y}' :
                        '{point.y}') +
                    ')<br/>'
            },
            series: parallelData.map((item, i) => ({
                name: item.category,
                data: [
                    item.sentiment,
                    item.nps
                ],
                color: Highcharts.getOptions().colors[i % 10],
                dashStyle: i % 2 === 0 ? 'Solid' : 'Dash'
            })),
            plotOptions: {
                series: {
                    pointPlacement: 'on',
                    marker: {
                        enabled: true,
                        radius: 4
                    },
                    states: {
                        hover: {
                            lineWidthPlus: 2
                        }
                    }
                }
            },
            legend: {
                align: 'right',
                verticalAlign: 'middle'
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const parallelData = @json($loadPolarData);

            // Extract categories, sentiment, and nps values
            const categories = parallelData.map(item => item.category);
            const sentimentData = parallelData.map(item => item.sentiment);
            const npsData = parallelData.map(item => item.nps);

            const ctx = document.getElementById('spiderChart').getContext('2d');
            const spiderChart = new Chart(ctx, {
                type: 'radar',
                data: {
                    labels: categories,
                    datasets: [{
                            label: 'Sentiment Score',
                            data: sentimentData,
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 2,
                            pointBackgroundColor: 'rgba(54, 162, 235, 1)'
                        },
                        {
                            label: 'NPS Score',
                            data: npsData,
                            backgroundColor: 'rgba(255, 99, 132, 0.2)',
                            borderColor: 'rgba(255, 99, 132, 1)',
                            borderWidth: 2,
                            pointBackgroundColor: 'rgba(255, 99, 132, 1)'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            angleLines: {
                                display: true
                            },
                            min: -100,
                            max: 100,
                            ticks: {
                                stepSize: 20,
                                callback: function(value) {
                                    // Show both scales on the ticks
                                    if (value === -100) return '-100 (NPS)\n-5 (Sentiment)';
                                    if (value === -50) return '-50\n-2.5';
                                    if (value === 0) return '0\n0';
                                    if (value === 50) return '50\n2.5';
                                    if (value === 100) return '100 (NPS)\n5 (Sentiment)';
                                    return value;
                                },
                                font: {
                                    size: 12,
                                    weight: 'bold'
                                }
                            },
                            pointLabels: {
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                color: '#333'
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    return `${label}: ${context.raw.toFixed(2)}`;
                                }
                            }
                        },
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: true,
                            text: 'Sentiment (-5 to 5) and NPS (-100 to 100) Analysis by Category',
                            font: {
                                size: 16
                            }
                        }
                    }
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sentimentData = @json($overallSentimentData); // Blade variable

            Highcharts.chart('sentiment-bar-chart', {
                chart: {
                    type: 'bar',
                    backgroundColor: '#f8f9fa'
                },
                title: {
                    text: 'Sentiment Positive vs Negative %',
                    style: {
                        fontSize: '16px'
                    }
                },
                xAxis: {
                    categories: ['Sentiment'],
                    title: {
                        text: null
                    },
                    labels: {
                        style: {
                            fontWeight: 'bold'
                        }
                    }
                },
                yAxis: {
                    min: 0,
                    max: 100,
                    title: {
                        text: 'Percentage',
                        align: 'high'
                    },
                    labels: {
                        overflow: 'justify',
                        format: '{value}%'
                    }
                },
                tooltip: {
                    valueSuffix: '%'
                },
                plotOptions: {
                    series: {
                        stacking: 'normal',
                        dataLabels: {
                            enabled: true,
                            format: '{y}%',
                            style: {
                                fontWeight: 'bold'
                            }
                        }
                    }
                },
                legend: {
                    reversed: true
                },
                credits: {
                    enabled: false
                },
                series: [{
                    name: 'Negative',
                    data: [sentimentData.negative_percent],
                    color: '#f44336'
                }, {
                    name: 'Neutral',
                    data: [sentimentData.neutral_percent],
                    color: '#ff9800'
                }, {
                    name: 'Positive',
                    data: [sentimentData.positive_percent],
                    color: '#4caf50'
                }]
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sankeyData = @json($sankeyData);
            Highcharts.chart('sankeyContainer', {
                title: {
                    text: 'Sankey: Journey → NPS → Category → Sentiment'
                },
                chart: {
                    height: 500
                },
                series: [{
                    keys: ['from', 'to', 'weight'],
                    data: sankeyData.map(link => [link.source, link.target, link.value]),
                    type: 'sankey',
                    name: 'Lead Flow',
                    nodes: [{
                            id: 'Positive',
                            color: '#28a745'
                        },
                        {
                            id: 'Neutral',
                            color: '#ffc107'
                        },
                        {
                            id: 'Negative',
                            color: '#dc3545'
                        }
                    ]
                }]
            });
        });
    </script>

    <!-- Alluvial Chart Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const data2 = @json($alluvialData);
            const plotlyData2 = {
                type: "sankey",
                orientation: "h",
                node: {
                    pad: 15,
                    thickness: 20,
                    line: {
                        color: "black",
                        width: 0.5
                    },
                    label: data2.nodes
                },
                link: {
                    source: data2.links.map(link => link.source),
                    target: data2.links.map(link => link.target),
                    value: data2.links.map(link => link.value)
                }
            };

            const layout2 = {
                title: "Zone to NPS Alluvial Flow",
                font: {
                    size: 12
                }
            };

            Plotly.newPlot('alluvialChart2', [plotlyData2], layout2);
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const heatmapData = @json($heatmapData); // controller must pass this

            const trace = {
                x: heatmapData.x,
                y: heatmapData.y,
                z: heatmapData.z,
                type: 'heatmap',
                colorscale: 'YlOrRd',
                hoverongaps: false
            };

            const layout = {
                title: 'Sentiment by Lead Source',
                xaxis: {
                    title: 'Lead Source'
                },
                yaxis: {
                    title: 'Sentiments'
                }
            };

            Plotly.newPlot('heatmapChart', [trace], layout);
        });
    </script>

</div>
