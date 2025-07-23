@extends('story-telling.layout')

@section('content')
    <main>

        <section class="main-dash-sec mainCreateSec">
            <div class="container-fluid">
                <div class="sec-survey-tittle w-100">
                    <div class="innr-tittle">

                        <div class="d-flex mn-tle bg-white p-2 box_shdow">
                            <!-- First  Start -->
                            <div class="Quard-mn">
                                <div class="Quard-in quad_rent_clr">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="d-flex p-2 align-items-center frst_col-Man">
                                                <div class="Lioke-thmb-green">
                                                    <lottie-player src="{{ asset('images/like.json') }}" class="like-images"
                                                        width="200px" background="transparent" speed="1" loop
                                                        autoplay></lottie-player>
                                                </div>
                                                <div class="Product-Qulity-innr pt-2 w-50">
                                                    <h6 class="text-black m-0 fontsi18">Product quality at the time of
                                                        delivery</h6>
                                                    <span class="text-black fontsi14">Most liked with average score of
                                                        <b> 3.88 </b>from <b> 49 </b>responses</span>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-md-6">
                                            <div class="d-flex p-2 align-items-center frst_col-Man">
                                                <div class="Lioke-thmb-green">
                                                    <lottie-player src="{{ asset('images/dislike.json') }}"
                                                        class="like-images" width="200px" background="transparent"
                                                        speed="1" loop autoplay></lottie-player>
                                                </div>
                                                <div class="Product-Qulity-innr w-50">
                                                    <h6 class="text-black m-0 fontsi18">Product quality at the time of
                                                        delivery</h6>
                                                    <span class="text-black fontsi14">Most liked with average score of
                                                        <b> 3.88 </b>from <b> 49 </b>responses</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->
                                <div class="Nps_Impact mt-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="fontsi16 org-clr text-center ">NPS Impact Analysis</h6>
                                            <div class="">
                                                <div id="NPS-Impact-Analysis" class=""
                                                    style="height:100%;width:100%;">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="Nps_Attr_Tbl mt-5 scroll-bE"
                                                style="max-height: 343px; overflow: auto;">
                                                <table width="100%" cellsapcing="0">
                                                    <tr style="background-color: #354C9E; position: sticky; top: 0;">
                                                        <th width="80%" class="fw-normal text-white p-3">Attribute</th>
                                                        <th width="20%" class="fw-normal text-white px-2">Impact</th>
                                                    </tr>
                                                    <tr style="background-color: #F7F7F7;">
                                                        <td class="text-black fontsi14 p-2 vfvf position-relative">
                                                            Product quality at the time of delivery

                                                            <span class="tooltiptextse p-2"><span
                                                                    class="text-center fontsi12 text-black d-block mb-2">
                                                                    Series 1</span>
                                                                <div class="position-absolute text-white"
                                                                    style="top: -26px;right: 22px;">
                                                                    <i class="bi bi-caret-up-fill"
                                                                        style="font-size: 30px;"></i>
                                                                </div>
                                                                <h6 class="fontsi12 text-black fw-semibold">Product
                                                                    quality at the time of delivery</h6>
                                                                <span class="fontsi14">Impact Percentage : 34.1</span>
                                                                <p class="m-0 fontsi14">Average rating score : 3.877</p>
                                                                <p class="m-0 fontsi14">Impact score : 0.637</p>
                                                            </span>
                                                        </td>
                                                        <!-- <div id="Series_Toolt" style="width: 290px;">

                                                                <div class="bg-white border p-2">
                                                                    <span class="text-center d-block fontsi14 mb-2">Series 1</span>
                                                                    <h6 class="fontsi14">Product quality at the time of delivery</h6>
                                                                    <ul class="list-unstyled">
                                                                        <li class="fontsi14">Impact Percentage : 34.1</li>
                                                                        <li class="fontsi14">Impact Percentage : 34.1</li>
                                                                        <li class="fontsi14">Impact Percentage : 34.1</li>
                                                                    </ul>
                                                                </div>
                                                            </div> -->
                                                        <td class="fontsi14">34.10%</td>
                                                    </tr>
                                                    <tr style="background-color: #E3E3E3;">
                                                        <td class="text-black fontsi14 p-2">Engineer ability to
                                                            demonstrate the product</td>
                                                        <td class="fontsi14">10.56%</td>
                                                    </tr>
                                                    <tr style="background-color: #F7F7F7;">
                                                        <td class="text-black fontsi14 p-2">Engineer professionalism
                                                        </td>
                                                        <td class="fontsi14">23.78%</td>
                                                    </tr>
                                                    <tr style="background-color: #E3E3E3;">
                                                        <td class="text-black fontsi14 p-2">Quality of installation</td>
                                                        <td class="fontsi14">12.10%</td>
                                                    </tr>
                                                    <tr style="background-color: #F7F7F7;">
                                                        <td class="text-black fontsi14 p-2">Adherence to committed
                                                            appointment</td>
                                                        <td class="fontsi14">34.34%</td>
                                                    </tr>
                                                    <tr style="background-color: #E3E3E3;">
                                                        <td class="text-black fontsi14 p-2">Offers and rewards</td>
                                                        <td class="fontsi14">18.10%</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <!--  -->
                                <div class="Nps_Impact mt-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="fontsi16 org-clr text-center">NPS Impact Analysis</h6>
                                            <div class="">
                                                <div id="Impact-Analysis" style="height:100%;width:100%;"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="Nps_Attr_Tbl mt-5 scroll-bE"
                                                style="max-height: 343px; overflow: auto;">
                                                <table width="100%" cellsapcing="0">
                                                    <tr style="background-color: #354C9E; position: sticky; top: 0;">
                                                        <th width="80%" class="fw-normal text-white p-3">Attribute</th>
                                                        <th width="20%" class="fw-normal text-white px-2">Impact</th>
                                                    </tr>
                                                    <tr style="background-color: #F7F7F7;">
                                                        <td class="text-black fontsi14 p-2">Product quality at the time
                                                            of delivery</td>
                                                        <td class="fontsi14">34.10%</td>
                                                    </tr>
                                                    <tr style="background-color: #E3E3E3;">
                                                        <td class="text-black fontsi14 p-2">Engineer ability to
                                                            demonstrate the product</td>
                                                        <td class="fontsi14">34.10%</td>
                                                    </tr>
                                                    <tr style="background-color: #F7F7F7;">
                                                        <td class="text-black fontsi14 p-2">Engineer professionalism
                                                        </td>
                                                        <td class="fontsi14">34.10%</td>
                                                    </tr>
                                                    <tr style="background-color: #E3E3E3;">
                                                        <td class="text-black fontsi14 p-2">Quality of installation</td>
                                                        <td class="fontsi14">34.10%</td>
                                                    </tr>
                                                    <tr style="background-color: #F7F7F7;">
                                                        <td class="text-black fontsi14 p-2">Adherence to committed
                                                            appointment</td>
                                                        <td class="fontsi14">34.10%</td>
                                                    </tr>
                                                    <tr style="background-color: #E3E3E3;">
                                                        <td class="text-black fontsi14 p-2">Offers and rewards</td>
                                                        <td class="fontsi14">34.10%</td>
                                                    </tr>
                                                    <tr style="background-color: #F7F7F7;">
                                                        <td class="text-black fontsi14 p-2">Product quality at the time
                                                            of delivery</td>
                                                        <td class="fontsi14">34.10%</td>
                                                    </tr>
                                                    <tr style="background-color: #E3E3E3;">
                                                        <td class="text-black fontsi14 p-2">Engineer ability to
                                                            demonstrate the product</td>
                                                        <td class="fontsi14">34.10%</td>
                                                    </tr>

                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- First  close -->
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </main>
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script> --}}
    {{-- <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script> --}}
    {{-- <script src="http://code.highcharts.com/highcharts.js"></script> --}}
    <script>
        $(function() {

            var data = [{
                    x: -Math.random() * 100,
                    y: -Math.random() * 100
                },
                {
                    x: Math.random() * 100,
                    y: -Math.random() * 100
                },
                {
                    x: -Math.random() * 100,
                    y: Math.random() * 100
                },
                {
                    x: Math.random() * 100,
                    y: Math.random() * 100
                },
                {
                    x: -Math.random() * 100,
                    y: -Math.random() * 100
                },
            ]

            var chart = new Highcharts.Chart({
                chart: {
                    renderTo: 'NPS-Impact-Analysis',
                    defaultSeriesType: 'scatter',
                    // borderWidth:1,
                    // borderColor:'#ccc',
                    marginLeft: 90,
                    marginRight: 50,
                    backgroundColor: '#fff',
                    plotBackgroundColor: '#fff',
                },
                credits: {
                    enabled: false
                },
                title: {
                    text: 'Overall NPS (+60)'


                },
                legend: {
                    enabled: false
                },
                tooltip: {
                    formatter: function() {
                        return '<b>' + this.series.name + '</b><br/>' +
                            this.x + ': ' + this.y;
                    }
                },
                plotOptions: {
                    series: {
                        shadow: false,
                    }
                },
                xAxis: {
                    title: {
                        text: ''
                    },
                    min: -100,
                    max: 100,
                    tickInterval: 100,
                    tickLength: 0,
                    minorTickLength: 0,
                    gridLineWidth: 1,
                    showLastLabel: true,
                    showFirstLabel: false,
                    lineColor: '#ccc',
                    lineWidth: 1
                },
                yAxis: {
                    title: {
                        text: '',
                        rotation: 0,
                        margin: 25,
                    },
                    min: -100,
                    max: 100,
                    tickInterval: 100,
                    tickLength: 3,
                    minorTickLength: 0,
                    lineColor: '#ccc',
                    lineWidth: 1
                },
                series: [{
                    color: '#E4C0C0',
                    data: data
                }]

            }, function(chart) { // on complete

                var width = chart.plotBox.width / 2.0;
                var height = chart.plotBox.height / 2.0 + 1;

                chart.renderer.rect(chart.plotBox.x,
                        chart.plotBox.y, width, height, 1)
                    .attr({
                        fill: '#FFD9D9',
                        zIndex: 0
                    })
                    .add();

                chart.renderer.rect(chart.plotBox.x + width,
                        chart.plotBox.y, width, height, 1)
                    .attr({
                        fill: '#DCF5E1',
                        zIndex: 0
                    })
                    .add();

                chart.renderer.rect(chart.plotBox.x,
                        chart.plotBox.y + height, width, height, 1)
                    .attr({
                        fill: '#FCF4E8',
                        zIndex: 0
                    })
                    .add();

                chart.renderer.rect(chart.plotBox.x + width,
                        chart.plotBox.y + height, width, height, 1)
                    .attr({
                        fill: '#E9F9FF',
                        zIndex: 0
                    })
                    .add();

            });
        });
    </script>
    <script>
        $(function() {

            var data = [

                {
                    x: -Math.random() * 100,
                    y: -Math.random() * 100
                },
                {
                    x: Math.random() * 100,
                    y: -Math.random() * 100
                },
                {
                    x: -Math.random() * 100,
                    y: Math.random() * 100
                },
                {
                    x: Math.random() * 100,
                    y: Math.random() * 100
                },
                {
                    x: -Math.random() * 100,
                    y: -Math.random() * 100
                },
            ]

            var chart = new Highcharts.Chart({
                chart: {
                    renderTo: 'Impact-Analysis',
                    defaultSeriesType: 'scatter',
                    // borderWidth:1,
                    // borderColor:'#ccc',
                    marginLeft: 90,
                    marginRight: 50,
                    backgroundColor: '#fff',
                    plotBackgroundColor: '#fff',
                },
                credits: {
                    enabled: false
                },
                title: {
                    text: 'Overall NPS (+60)'


                },
                legend: {
                    enabled: false
                },
                tooltip: {
                    formatter: function() {
                        return '<b>' + this.series.name + '</b><br/>' +
                            this.x + ': ' + this.y;
                    }
                },
                plotOptions: {
                    series: {
                        shadow: false,
                    }
                },
                xAxis: {
                    title: {
                        text: ''
                    },
                    min: -100,
                    max: 100,
                    tickInterval: 100,
                    tickLength: 0,
                    minorTickLength: 0,
                    gridLineWidth: 1,
                    showLastLabel: true,
                    showFirstLabel: false,
                    lineColor: '#ccc',
                    lineWidth: 1
                },
                yAxis: {
                    title: {
                        text: '',
                        rotation: 0,
                        margin: 25,
                    },
                    min: -100,
                    max: 100,
                    tickInterval: 100,
                    tickLength: 3,
                    minorTickLength: 0,
                    lineColor: '#ccc',
                    lineWidth: 1
                },
                series: [{
                    color: '#E4C0C0',
                    data: data
                }]

            }, function(chart) { // on complete

                var width = chart.plotBox.width / 2.0;
                var height = chart.plotBox.height / 2.0 + 1;

                chart.renderer.rect(chart.plotBox.x,
                        chart.plotBox.y, width, height, 1)
                    .attr({
                        fill: '#FFD9D9',
                        zIndex: 0
                    })
                    .add();

                chart.renderer.rect(chart.plotBox.x + width,
                        chart.plotBox.y, width, height, 1)
                    .attr({
                        fill: '#DCF5E1',
                        zIndex: 0
                    })
                    .add();

                chart.renderer.rect(chart.plotBox.x,
                        chart.plotBox.y + height, width, height, 1)
                    .attr({
                        fill: '#FCF4E8',
                        zIndex: 0
                    })
                    .add();

                chart.renderer.rect(chart.plotBox.x + width,
                        chart.plotBox.y + height, width, height, 1)
                    .attr({
                        fill: '#E9F9FF',
                        zIndex: 0
                    })
                    .add();

            });
        });
    </script>
@endsection
