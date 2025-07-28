@extends('demo.app')
<link href="{{ asset('dashboard-css/story/360-style.css') }}" rel="stylesheet">
@section('content')
    <div class="dashboardMain " style="padding-top: 50px !important;">
        <section class="main-dash-sec mainCreateSec bg-white">
            <div class="container-fluid">
                <div class="selectAccountName d-flex align-items-center">
                    <label> A/c Name </label>
                    <select class="form-control">
                        <option>Acct No. 1101</option>
                        <option>Acct No. 1105</option>
                        <option>Acct No. 1113</option>
                        <option>Acct No. 1144</option>
                        <option>Acct No. 1195</option>
                    </select>
                </div>
                <div class="d-flex flex-wrap selectBoxRow">
                    <div class="selectBoxDiv">
                        <div class="orangeBG h-100">
                            <div class="form-group mb-2">
                                <label for=""> Touchpoints </label>
                                <select class="form-control">
                                    <option value="">Branch Visit</option>
                                    <option value="">Customer Support</option>
                                    <option value="">Policy Renewal</option>

                                </select>
                            </div>
                            <div class="form-group">
                                <label for=""> Date </label>
                                <input type="text" class="form-control inputcalendar" id="datepicker"
                                    placeholder="DD-MM-YYYY" />
                            </div>
                        </div>
                    </div>
                    <div class="selectBoxDiv">
                        <div class="orangeBG h-100">
                            <div class="form-group mb-2">
                                <label for=""> Customer type </label>
                                <select class="form-control">
                                    <option>NRI</option>
                                    <option>Retail</option>
                                    <option>HNI</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for=""> Product Category </label>
                                <select class="form-control">
                                    <option>A</option>
                                    <option>B</option>
                                    <option>C</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="viewType">
                        <span>360<b>View</b></span>
                    </div>
                    <div class="selectBoxDiv">
                        <div class="orangeBG h-100">
                            <div class="form-group mb-2">
                                <label for=""> States/ Cities </label>
                                <select class="form-control">
                                    <option>Delhi</option>
                                    <option>Mumbai</option>
                                    <option>Pune</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for=""> Information Source:- </label>
                                <select class="form-control">
                                    <option>Social Media</option>
                                    <option>Print Media</option>
                                    <option>Referrals</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="selectBoxDiv">
                        <div class="orangeBG h-100">
                            <div class="form-group mb-2">
                                <label for="">
                                    Triggering Point:-
                                </label>
                                <select class="form-control">
                                    <option>Claims</option>
                                    <option>New Account</option>
                                    <option>Closure</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">
                                    Institution:-
                                </label>
                                <select class="form-control">
                                    <option>A</option>
                                    <option>B</option>
                                    <option>C</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bankDetailSection">
                    <div class="stepsBox step1">
                        <a href="">
                            <div class="countnumber">1</div>
                            <i><img src="{{ asset('images/scoreicon.png') }}" alt="NPS score" width="20"
                                    height="20" /></i>
                            <strong>NPS Score</strong>
                            <b>75</b>
                            <div class="row">
                                <div class="col">
                                    <span>Survey Trigerred <b>30</b></span>
                                </div>
                                <div class="col">
                                    <span>Survey Count <b>25</b></span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="stepsBox step2">
                        <a href="">
                            <div class="countnumber">2</div>
                            <i><img src="{{ asset('images/csat.svg') }}" alt="CSAT" width="20" height="20" /></i>
                            <strong>CSAT</strong>
                            <b>75</b>
                            <span class="d-flex justify-content-between align-items-center">Applying Personal Loan
                                <b>10</b></span>
                            <span class="d-flex justify-content-between align-items-center">During Loan Disbursal
                                <b>25</b></span>
                            <span class="d-flex justify-content-between align-items-center">Interacting with sales
                                executive <b>20</b></span>
                        </a>
                    </div>
                    <div class="stepsBox step3">
                        <a href="">
                            <div class="countnumber">3</div>
                            <i><img src="{{ asset('images/ticketmanagement.png') }}" alt="Ticket Management" width="20"
                                    height="20" /></i>
                            <strong>Ticket Management</strong>
                            <b>75</b>
                            <div class="row">
                                <div class="col">
                                    <span>Opened <b>30</b></span>
                                </div>
                                <div class="col">
                                    <span>Closed <b>25</b></span>
                                </div>
                                <div class="col">
                                    <span>Root Cause Anelysis </span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="stepsBox step4">
                        <a href="">
                            <div class="countnumber">4</div>
                            <i><img src="{{ asset('images/loyalty.png') }}" alt="Loyalty Shift" width="20"
                                    height="20" /></i>
                            <strong>Loyalty Shift</strong>
                            <b>75</b>
                            <span class="d-flex align-items-center"><img class="me-1"
                                    src="{{ asset('images/poitiveimg.svg') }}" alt="img" width="13"
                                    height="13" />
                                Positive
                                <b class="ms-auto">10
                                    <small class="text-danger bi bi-arrow-down"></small></b></span>
                            <span class="d-flex align-items-center"><img class="me-1"
                                    src="{{ asset('images/neutralsicon.svg') }}" alt="img" width="13"
                                    height="13" />
                                Neutrals
                                <b class="ms-auto">25
                                    <small class="text-success bi bi-arrow-up"></small></b></span>
                            <span class="d-flex align-items-center"><img class="me-1"
                                    src="{{ asset('images/negativeicon.svg') }}" alt="img" width="13"
                                    height="13" />
                                Negative
                                <b class="ms-auto">20
                                    <small class="text-success bi bi-arrow-up"></small></b></span>
                        </a>
                    </div>
                    <div class="stepsBox step5">
                        <a href="">
                            <div class="countnumber">5</div>
                            <i><img src="{{ asset('images/sentiment.svg') }}" alt="Sentiment Score" width="20"
                                    height="20" /></i>
                            <strong>Sentiment Score</strong>
                            <b>75</b>
                        </a>
                    </div>
                    <div class="stepsBox step6">
                        <a href="">
                            <div class="countnumber">6</div>
                            <i><img src="{{ asset('images/financial.svg') }}" alt="bank/financial" width="20"
                                    height="20" /></i>
                            <strong>Bank/ Financial Institution Inquired</strong>
                            <b>75</b>
                        </a>
                    </div>
                    <div class="stepsBox step7">
                        <a href="">
                            <div class="countnumber">7</div>
                            <i><img src="{{ asset('images/detractorsicon.svg') }}" alt="No. of Detractors"
                                    width="20" height="20" /></i>
                            <strong>No. of Detractors</strong>
                            <b>75</b>
                        </a>
                    </div>
                    <div class="stepsBox step8">
                        <a href="">
                            <div class="countnumber">8</div>
                            <i><img src="{{ asset('images/loanamount.svg') }}" alt="Loan Amount" width="20"
                                    height="20" /></i>
                            <strong>Loan Amount</strong>
                            <b>10,00,000</b>
                        </a>
                    </div>
                    <figure class="text-center">
                        <img src="{{ asset('images/bank-img.svg') }}" alt="image" width="650" />
                    </figure>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal Date -->

    <!-- Modal Save Close -->

    <script>
        const tooltipTriggerList = document.querySelectorAll(
            '[data-bs-toggle="tooltip"]'
        );
        const tooltipList = [...tooltipTriggerList].map(
            (tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl)
        );
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script>
        const labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "July"];

        const data = {
            labels: labels,
            datasets: [{
                    label: "label A",
                    backgroundColor: "000000",
                    borderColor: "000000",
                    data: [25, 10, 5, 2, 20, 5, 7],
                },
                {
                    label: "label B",
                    backgroundColor: "#F47321",
                    borderColor: "#F47321",
                    data: [15, 8, 15, 22, 10, 8, 2],
                },
                {
                    label: "label C",
                    backgroundColor: "#354C9E",
                    borderColor: "#354C9E",
                    data: [0, 4, 15, 21, 9, 23, 20],
                },
            ],
        };

        const config = {
            type: "line",
            data: data,
            options: {},
        };

        const myChart = new Chart(document.getElementById("myChartline"), config);
    </script>

    <!-- Timel -->
    <!-- prod -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.1/Chart.min.js"></script>
    <script>
        Chart.defaults.global.defaultFontFamily = "poppins";

        var horizontalBarChart = new Chart(horizontalBarChartCanvas, {
            type: "horizontalBar",
            data: {
                labels: ["Positive", "Negative", "Natural"],
                datasets: [{
                    data: [2000, 4000, 6000, 8000, 10000, 12000, 14000],
                    backgroundColor: ["#A4C45D", "#FFB13D", "#FF6F55"],
                }, ],
            },
            options: {
                tooltips: {
                    enabled: false,
                },
                responsive: true,
                legend: {
                    display: true,

                    position: "bottom",
                    fullWidth: true,
                    labels: {
                        boxWidth: 10,
                        padding: 50,
                    },
                },
                scales: {
                    yAxes: [{
                        barPercentage: 0.75,
                        gridLines: {
                            display: true,
                            drawTicks: true,
                            drawOnChartArea: false,
                        },
                        ticks: {
                            fontColor: "#555759",
                            fontFamily: "Poopins",
                            fontSize: 11,
                        },
                    }, ],
                    xAxes: [{
                        gridLines: {
                            display: true,
                            drawTicks: false,
                            tickMarkLength: 5,
                            drawBorder: false,
                        },
                        ticks: {
                            padding: 5,
                            beginAtZero: true,
                            fontColor: "#555759",
                            fontFamily: "poppins",
                            fontSize: 11,
                            callback: function(label, index, labels) {
                                return label / 1000;
                            },
                        },
                        scaleLabel: {
                            display: true,
                            padding: 10,
                            fontFamily: "poppins",
                            fontColor: "#818E94",
                            fontSize: 16,
                            fontStyle: 700,
                            //   labelString: 'Scale '
                        },
                    }, ],
                },
            },
        });
    </script>
    <!-- prod -->

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
        google.charts.load("current", {
            packages: ["corechart"],
        });
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = google.visualization.arrayToDataTable([
                ["Language", "Speakers (in millions)"],
                ["German", 5.85],
                ["French", 1.66],
                ["Italian", 0.316],
                ["Romansh", 0.0791],
            ]);

            var options = {
                legend: "none",
                pieSliceText: "label",
                title: "",
                pieStartAngle: 100,
            };

            var chart = new google.visualization.PieChart(
                document.getElementById("piechart")
            );
            chart.draw(data, options);
        }
    </script>
    <!-- col-md-6 second  -->
    <script>
        $(function() {
            // Developed by IceMaD
            // marcduboc.fr
            // https://github.com/MarcDuboc/qtpie

            // Thanks to Anders Grimsrud for the base : https://codepen.io/agrimsrud/pen/EmCoa

            qtpie = {
                init: function(options) {
                    var defaultOptions = {
                        id: "#qtpie",
                        defaultMsg: "Skills",
                        radius: 70,
                        list: false,
                        hover: true,
                    };
                    options = $.extend({}, defaultOptions, options);

                    // Draw paths
                    base = 0;
                    $paths = $(options.id).find("path");
                    $paths.each(function(index, el) {
                        deg = 3.61 * $(this).attr("data-pie");
                        // 3.61 instead of 3.6 to fix little svg render bug
                        qtpie.draw({
                            slice: $(this),
                            degree: deg,
                            base: base,
                        });
                        base += parseInt(deg);
                    });

                    // Inside
                    $(options.id).find("circle").attr("r", options.radius);
                    $(options.id)
                        .find("div")
                        .append(
                            '<div class="qtpieInside">' +
                            options.defaultMsg +
                            "</div>"
                        )
                        .find("circle")
                        .css("fill", $("body").css("background-color"));

                    // Hover events
                    if (options.hover) {
                        $paths.hover(
                            function(event) {
                                $current = $(this);
                                $inside = $current
                                    .parent()
                                    .parent()
                                    .find(".qtpieInside");

                                $inside.stop().fadeOut(200, function() {
                                    $inside
                                        .css("color", $current.css("fill"))
                                        .html($current.attr("data-desc"))
                                        .fadeIn(200);
                                });
                            },
                            function() {
                                $current = $(this);
                                $inside = $current
                                    .parent()
                                    .parent()
                                    .find(".qtpieInside");

                                $inside.stop().fadeOut(200, function() {
                                    $inside
                                        .removeAttr("style")
                                        .html(options.defaultMsg)
                                        .fadeIn(200);
                                });
                                $(this);
                            }
                        );
                    }

                    // List generation (bootstrap style)
                    if (options.list) {
                        var list = "";
                        $paths.each(function(index, el) {
                            list +=
                                '<li><span class="dot" style="background-color:' +
                                $(this).css("fill") +
                                ';"></span>' +
                                $(this).attr("data-desc") +
                                "</li>";
                        });
                        $(options.id).append("<ul>" + list + "</ul>");
                    }

                    // Display at the dn
                    $(options.id).show();
                },

                draw: function(options) {
                    var defaultOptions = {
                        slice: null,
                        degree: 0,
                        base: 0,
                    };
                    options = $.extend({}, defaultOptions, options);

                    var rayon = (options.degree * Math.PI) / 180,
                        x = Math.sin(rayon) * 100,
                        y = Math.cos(rayon) * -100,
                        mid = options.degree > 180 ? 1 : 0,
                        anim =
                        "M 0 0 v -100 A 100 100 1 " +
                        mid +
                        " 1 " +
                        x +
                        " " +
                        y +
                        " z";
                    options.slice
                        .attr("d", anim)
                        .attr(
                            "transform",
                            "translate(100, 100) rotate(" + base + ")"
                        );
                },
            };
            qtpie.init({
                defaultMsg: "",
            });
            qtpie.init({
                id: "#qtpie-list",
                defaultMsg: "But not me !",
                radius: 70,
                list: true,
                hover: false,
            });
        });
    </script>

    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script>
        $(function() {
            Highcharts.setOptions({
                colors: ["#67BCE6"],
                chart: {
                    style: {
                        fontFamily: "sans-serif",
                        color: "#000",
                    },
                },
            });
            $("#container").highcharts({
                chart: {
                    type: "column",
                    backgroundColor: "#fff",
                },
                title: {
                    text: "Weekly Revenue",
                    style: {
                        color: "#000",
                    },
                },
                xAxis: {
                    tickWidth: 0,
                    labels: {
                        style: {
                            color: "#000",
                        },
                    },
                    categories: [
                        "May 5",
                        "May 6",
                        "May 7",
                        "May 8",
                        "May 9",
                        "May 10",
                    ],
                },
                yAxis: {
                    gridLineWidth: 0.5,
                    gridLineDashStyle: "dash",
                    gridLineColor: "black",
                    title: {
                        text: "",
                        style: {
                            color: "#000",
                        },
                    },
                    labels: {
                        formatter: function() {
                            return (
                                "$" +
                                Highcharts.numberFormat(this.value, 0, "", ",")
                            );
                        },
                        style: {
                            color: "#000",
                        },
                    },
                },
                legend: {
                    enabled: false,
                },
                credits: {
                    enabled: false,
                },
                tooltip: {
                    valuePrefix: "$",
                },
                plotOptions: {
                    column: {
                        borderRadius: 2,
                        pointPadding: 0,
                        groupPadding: 0.1,
                    },
                },
                series: [{
                    name: "Revenue",
                    data: [0, 50, 100, 150, 200, 250],
                }, ],
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            $("#submit").click(function() {
                var nps,
                    nps_string,
                    nps_array = false;
                nps = $('input[name="nps"]:checked').val();

                if (parseFloat(nps) == parseInt(nps) && !isNaN(nps)) {
                    nps_string = localStorage.getItem("nps_array");
                    if (nps_string) {
                        nps_array = JSON.parse(nps_string);

                        if ($.isArray(nps_array)) {
                            nps_array.push(nps);
                        } else {
                            nps_array = [nps];
                        }
                        localStorage.getItem("nps_array");
                    }
                    localStorage.setItem("nps_array", JSON.stringify(nps_array));
                    console.log(nps_array);

                    calculate_nps(nps_array);
                }
            });
        });

        function calculate_nps(nps_array) {
            var total = nps_array.length;
            var promoters = 0;
            var detractors = 0;
            $.each(nps_array, function(index, value) {
                if (value < 7) {
                    detractors++;
                }
                if (value > 8) {
                    promoters++;
                }
            });
            console.log(
                "total:" +
                total +
                ", promoters:" +
                promoters +
                ", detractors:" +
                detractors
            );

            var score = (promoters / total - detractors / total) * 100;
            score = Math.round(score);
            $(".result").text("score:" + score);
        }
    </script>
    <!-- Peichart script -->

    <script src="https://www.amcharts.com/lib/4/core.js"></script>
    <script src="https://www.amcharts.com/lib/4/charts.js"></script>
    <script src="https://www.amcharts.com/lib/4/themes/animated.js"></script>
    <script>
        // Themes begin
        am4core.useTheme(am4themes_animated);
        // Themes end

        var chart = am4core.create("chartdiv", am4charts.PieChart3D);
        chart.hiddenState.properties.opacity = 0; // this creates initial fade-in

        chart.data = [{
                country: "Other",
                litres: 10,
            },
            {
                country: "Process",
                litres: 20,
            },
            {
                country: "Product",
                litres: 50,
            },
            {
                country: "People",
                litres: 30,
            },
        ];

        chart.innerRadius = am4core.percent(40);
        chart.depth = 60;

        var series = chart.series.push(new am4charts.PieSeries3D());
        series.dataFields.value = "litres";
        series.dataFields.depthValue = "litres";
        series.dataFields.category = "country";
        series.slices.template.cornerRadius = 5;
        series.colors.step = 3;
    </script>
    <script>
        // Themes begin
        am4core.useTheme(am4themes_animated);
        // Themes end

        var chart = am4core.create("chartdivs", am4charts.PieChart3D);
        chart.properties.opacity = 0; // this creates initial fade-in

        chart.data = [{
                country: "Other",
                litres: 501.9,
            },
            {
                country: "Process",
                litres: 301.9,
            },
            {
                country: "Product",
                litres: 201.1,
            },
            {
                country: "People",
                litres: 165.8,
            },
        ];

        chart.innerRadius = am4core.percent(40);
        chart.depth = 50;

        var series = chart.series.push(new am4charts.PieSeries3D());
        series.dataFields.value = "litres";
        series.dataFields.depthValue = "litres";
        // series.dataFields.category = "country";
        series.slices.template.cornerRadius = 5;
        series.colors.step = 3;
    </script>
    <!-- Peichart close -->

    <!-- <script src="https://cdn.plot.ly/plotly-latest.min.js"></script>
            <script>
                var xArray = [55, 49, 44, 24, 15];
                var yArray = ["Italy ", "France ", "Spain "];

                var data = [{
                    x: xArray,
                    y: yArray,
                    type: "bar",
                    orientation: "h",
                    marker: {
                        color: "rgba(255,0,0,0.6)"
                    }
                }];

                var layout = {};

                Plotly.newPlot("myPlot", data, layout);
            </script> -->

    <script>
        var xValues = ["", "France", "Spain", "USA", "Argentina"];
        var yValues = [, 40, 20, 30, 60, 70, 15, 24, 15];
        var barColors = ["", "#C8D4FF", "#C8D4FF", "#C8D4FF", "#C8D4FF"];

        new Chart("myChartint", {
            type: "bar",
            data: {
                labels: xValues,
                datasets: [{
                    backgroundColor: barColors,
                    data: yValues,
                }, ],
            },
            options: {
                legend: {
                    display: false,
                },
                title: {
                    display: true,
                    //   text: "World Wine Production 2018"
                },
            },
        });
    </script>

    <!-- col-6 fir -->
    <script>
        $(document).ready(function() {
            var ctx = $("#chart-line");
            var myLineChart = new Chart(ctx, {
                type: "doughnut",
                data: {
                    labels: [],
                    datasets: [{
                        data: [1200, 1700, 800, 200],
                        backgroundColor: [
                            "#A4C45D",
                            "#FF6F55",
                            "#FFB740",
                            "rgba(0, 100, 255, 0.5)",
                        ],
                    }, ],
                },
                options: {
                    title: {
                        display: true,
                        text: "",
                    },
                },
            });
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.1.4/Chart.bundle.min.js"></script>

    <!-- col-6 fri -->

    <!-- nps by branch -->

    <script>
        var ctx = document.getElementById("myChart4").getContext("2d");
        var myChart4 = new Chart(ctx, {
            type: "bar",
            data: {
                labels: [
                    "<  1",
                    "1 - 2",
                    "3 - 4",
                    "5 - 9",
                    "10 - 14",
                    "15 - 19",
                    "20 - 24",
                    "25 - 29",
                    "25 - 29",
                    "25 - 29",
                    "25 - 29",
                    "25 - 29",
                    "> - 29",
                    "> - 29",
                    "> - 29",
                ],
                datasets: [{
                        label: "Employee",
                        backgroundColor: "#caf270",
                        // data: [12, 59, 5, 56, 58, 12, 59, 87, 45],
                        data: [10, 37, 5, 56, 58, 12, 42, 87, 77, 23, 12, 98, 34],
                    },
                    {
                        label: "Engineer",
                        backgroundColor: "#45c490",
                        data: [10, 37, 5, 56, 58, 12, 42, 87, 77, 23, 12, 98, 34],
                    },
                    {
                        label: "Government",
                        backgroundColor: "#008d93",
                        data: [10, 37, 5, 56, 58, 12, 42, 87, 77, 23, 12, 98, 34],
                    },
                    {
                        label: "Political parties",
                        backgroundColor: "#2e5468",
                        data: [10, 37, 5, 56, 58, 12, 42, 87, 77, 23, 12, 98, 34],
                    },
                ],
            },
            options: {
                tooltips: {
                    displayColors: true,
                    callbacks: {
                        mode: "y",
                    },
                },
                scales: {
                    xAxes: [{
                        stacked: true,
                        gridLines: {
                            display: false,
                        },
                    }, ],
                    yAxes: [{
                        stacked: true,
                        ticks: {
                            beginAtZero: true,
                        },
                        type: "linear",
                    }, ],
                },
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    position: "bottom",
                },
            },
        });
    </script>
    <!-- nps by branch -->

    <script src="https://www.amcharts.com/lib/4/core.js"></script>
    <script src="https://www.amcharts.com/lib/4/maps.js"></script>
    <script src="https://www.amcharts.com/lib/4/geodata/india2019High.js"></script>
    <script src="https://www.amcharts.com/lib/4/themes/animated.js"></script>
    <!-- Zonel report start -->

    <script>
        // Themes begin
        am4core.useTheme(am4themes_animated);
        // Themes end

        // Create map instance
        var chart3 = am4core.create("chartdiv3", am4maps.MapChart);

        // Set map definition
        chart3.geodata = am4geodata_india2019High;

        // Create map polygon series
        var polygonSeries = chart3.series.push(new am4maps.MapPolygonSeries());

        //Set min/max fill color for each area
        polygonSeries.heatRules.push({
            property: "fill",
            target: polygonSeries.mapPolygons.template,
            min: chart3.colors.getIndex(0).brighten(1),
            min: chart3.colors.getIndex(1).brighten(0.3),
            // logarithmic: true
            // "min": am4core.color("#ffd7b1"),
        });

        // Make map load polygon data (state shapes and names) from GeoJSON
        polygonSeries.useGeodata = true;

        // Set heatmap values for each state
        polygonSeries.data = [{
                id: "IN-JK",
                value: 10,
            },
            {
                id: "IN-MH",
                value: 12,
            },
            {
                id: "IN-UP",
                value: 10,
            },
            {
                id: "US-AR",
                value: 13,
            },
            {
                id: "IN-RJ",
                value: 30,
            },
            {
                id: "IN-AP",
                value: 40,
            },
            {
                id: "IN-MP",
                value: 90,
            },
            {
                id: "IN-TN",
                value: 40,
            },
            {
                id: "IN-JH",
                value: 3,
            },
            {
                id: "IN-WB",
                value: 0,
            },
            {
                id: "IN-GJ",
                value: 0,
            },
            {
                id: "IN-BR",
                value: 0,
            },
            {
                id: "IN-TG",
                value: 0,
            },
            {
                id: "IN-GA",
                value: 0,
            },
            {
                id: "IN-DN",
                value: 0,
            },
            {
                id: "IN-DL",
                value: 0,
            },
            {
                id: "IN-DD",
                value: 0,
            },
            {
                id: "IN-CH",
                value: 0,
            },
            {
                id: "IN-CT",
                value: 0,
            },
            {
                id: "IN-AS",
                value: 0,
            },
            {
                id: "IN-AR",
                value: 0,
            },
            {
                id: "IN-AN",
                value: 0,
            },
            {
                id: "IN-KA",
                value: 0,
            },
            {
                id: "IN-KL",
                value: 0,
            },
            {
                id: "IN-OR",
                value: 0,
            },
            {
                id: "IN-SK",
                value: 0,
            },
            {
                id: "IN-HP",
                value: 15,
            },
            {
                id: "IN-PB",
                value: 14,
            },
            {
                id: "IN-HR",
                value: 13,
            },
            {
                id: "IN-UT",
                value: 12,
            },
            {
                id: "IN-LK",
                value: 12,
            },
            {
                id: "IN-MN",
                value: 5,
            },
            {
                id: "IN-TR",
                value: 4,
            },
            {
                id: "IN-MZ",
                value: 3,
            },
            {
                id: "IN-NL",
                value: 2,
            },
            {
                id: "IN-ML",
                value: 1,
            },
        ];

        // Configure series tooltip
        var polygonTemplate = polygonSeries.mapPolygons.template;
        polygonTemplate.tooltipText = "{name}: {value}";
        polygonTemplate.nonScalingStroke = true;
        polygonTemplate.strokeWidth = 0.5;

        // Create hover state and set alternative fill color
        var hs = polygonTemplate.states.create("hover");
        hs.properties.fill = am4core.color("#ff7d01");
    </script>

    <!-- Zonal report close -->
@endsection
