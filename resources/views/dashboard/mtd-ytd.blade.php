@extends('layouts.new-app')
@section('content')
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">

                </div>
                <livewire:date-filter :filters="['survey', 'year', 'month']" />
            </div>

            <div class="Survey_trigger_Total">
                <div class="boxDiv">
                    <div class="row">
                        <div class="borderRight py-2">
                            <h6 class="boxTitle uploadFileTitle text-black m-0">Month-To-Date (MTD) Metrics</h6>
                        </div>
                        <div class="table-responsive tableDiv">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Period</th>
                                        <th>NPS</th>
                                        <th>Promoter</th>
                                        <th>Passive</th>
                                        <th>Detractor</th>
                                        <th>Trigger Count</th>
                                        <th>Total Responses</th>
                                        <th>Response Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>January 2025</td>
                                        <td>50</td>
                                        <td>30</td>
                                        <td>15</td>
                                        <td>5</td>
                                        <td>100</td>
                                        <td>80</td>
                                        <td>80%</td>
                                    </tr>
                                    <tr>
                                        <td>February 2025</td>
                                        <td>55</td>
                                        <td>35</td>
                                        <td>10</td>
                                        <td>10</td>
                                        <td>120</td>
                                        <td>95</td>
                                        <td>79%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="borderRight py-2">
                            <h6 class="boxTitle uploadFileTitle text-black m-0">Year-To-Date (YTD) Metrics</h6>
                        </div>
                        <div class="table-responsive tableDiv">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Period</th>
                                        <th>NPS</th>
                                        <th>Promoter</th>
                                        <th>Passive</th>
                                        <th>Detractor</th>
                                        <th>Trigger Count</th>
                                        <th>Total Responses</th>
                                        <th>Response Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>2024</td>
                                        <td>52</td>
                                        <td>32</td>
                                        <td>14</td>
                                        <td>6</td>
                                        <td>500</td>
                                        <td>400</td>
                                        <td>80%</td>
                                    </tr>
                                    <tr>
                                        <td>2025</td>
                                        <td>55</td>
                                        <td>35</td>
                                        <td>10</td>
                                        <td>10</td>
                                        <td>600</td>
                                        <td>480</td>
                                        <td>80%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
