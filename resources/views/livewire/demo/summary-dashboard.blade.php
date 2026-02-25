<div>
    <style>
        .bordered-table {
            border-collapse: collapse;
            width: 100%;
        }

        .bordered-table th,
        .bordered-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
    </style>
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class=" profileHeader position-sticky">
                <div class="d-flex align-items-center gap-2">
                    <span id="greeting"></span>
                </div>
                {{-- <livewire:date-filter :filters="['survey', 'month', 'year', 'dateRange']" /> --}}
                <livewire:date-filter :filters="['survey', 'monthNew', 'dateRange']" />
            </div>
            <div class="py-2">
                <marquee behavior="scroll" direction="left" scrollamount="5">
                    @foreach ($feedbacks as $feedback)
                        <span style="cursor:pointer;" wire:click='showFeedback(@json([$feedback['text'], $feedback['score']]))'
                            class="mx-3 fw-medium fs-8
                @if ($feedback['score'] <= 6) text-success
                @elseif($feedback['score'] >= 9) text-success
                @else text-secondary @endif">
                            "{{ $feedback['text'] }}"
                        </span>
                    @endforeach
                </marquee>
            </div>
            <div class="modal fade @if ($showModal) show d-block @endif" tabindex="-1" role="dialog"
                @if ($showModal) style="background: rgba(0,0,0,0.5);" @endif>
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header" style="background-color: #004182; color: #fff;">
                            <h5 class="modal-title">Feedback Details</h5>
                            <button type="button" class="btn-close" wire:click="closeModal"></button>
                        </div>
                        <div class="modal-body">
                            {{ $selectedFeedback }} and <strong>Score:</strong>{{ $selectedScore }}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="closeModal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row px-md-1 scrollSection" id="summarySection">
                <div class="col-md-3 px-md-2 mb-3">
                    <div class="cardBox countResponase h-100 position-relative">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p>Data Triggered</p>
                            <div class="icon-box bg-soft-red">😊</div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <b class="border-end-0  fs-5 text-black fw-bold">1570</b>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 px-md-2 mb-3">
                    <div class="cardBox countResponase h-100 position-relative">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p>Response Received</p>
                            <div class="icon-box bg-soft-green">
                                <img src="{{ asset('dashboard-img/total-responce.svg') }}" alt=""
                                    width="20">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <b class="border-end-0  fs-5 text-black fw-bold">120</b>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 px-md-2 mb-3">
                    <div class="cardBox countResponase h-100 position-relative">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p>Response %</p>
                            <div class="icon-box">
                                <img src="{{ asset('dashboard-img/responce-rate.svg') }}" alt="" width="20">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <b class="border-end-0 fs-5 text-black fw-bold">8%</b>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 px-md-2 mb-3">
                    <div class="cardBox countResponase h-100 position-relative">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p>NPS Score</p>
                            <div class="icon-box bg-soft-purple">
                                <img src="{{ asset('dashboard-img/nps.svg') }}" alt="" width="25">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <b class="border-end-0  fs-5 text-black fw-bold">77</b>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


            <div class="cardBox mb-3">
                <h5 class="fs-6 mb-3 fw-semibold text-capitalize">Channel Performance Summary</h5>

                <ul class="nav nav-tabs cstmTabPane mb-3">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#channelChartDiv"
                            type="button">Chart</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#channelTable"
                            type="button">Table</button>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="channelChartDiv">
                        <div id="channelChart"></div>
                    </div>
                    <div class="tab-pane fade" id="channelTable">
                        <div class="table-responsive tableDiv2">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-start">Channel</th>
                                        <th class="text-center">Surveys Triggered</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">Response Rate</th>
                                        <th class="text-center">NPS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-start text-black">Mobile Banking App</td>
                                        <td class="text-center">860</td>
                                        <td class="text-center ">52</td>
                                        <td class="text-center">6%</td>
                                        <td class="text-center">61</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black">Branch Visits</td>
                                        <td class="text-center">490</td>
                                        <td class="text-center">60</td>
                                        <td class="text-center">12%</td>
                                        <td class="text-center">84</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black">Net Banking</td>
                                        <td class="text-center">164</td>
                                        <td class="text-center">9</td>
                                        <td class="text-center">5%</td>
                                        <td class="text-center">71</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cardBox mb-3">
                <h5 class="fs-6 mb-3 fw-semibold text-capitalize">Month Wise Summary</h5>
                <ul class="nav nav-tabs cstmTabPane mb-3" id="summaryTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#retail"
                            type="button">Retail Banking</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#corporate"
                            type="button">Corporate Banking</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#loan" type="button">Loan
                            Services</button>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="retail">
                        <div class="table-responsive tableDiv2">
                            <table class="table mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">Month</th>
                                        <th class="text-center">Surveys Triggered</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">Response %</th>
                                        <th class="text-center">NPS</th>
                                        <th class="text-center">Promoters</th>
                                        <th class="text-center">Passives</th>
                                        <th class="text-center">Detractors</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center text-black text-nowrap">DEC 2025</td>
                                        <td class="text-center">451</td>
                                        <td class="text-center">29</td>
                                        <td class="text-center">6%</td>
                                        <td class="text-center">55</td>
                                        <td class="text-center text-success">76%</td>
                                        <td class="text-center text-warning">3%</td>
                                        <td class="text-center text-danger">21%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center text-black text-nowrap">JAN 2026</td>
                                        <td class="text-center">281</td>
                                        <td class="text-center">18</td>
                                        <td class="text-center">6%</td>
                                        <td class="text-center">56</td>
                                        <td class="text-center text-success">72%</td>
                                        <td class="text-center text-warning">11%</td>
                                        <td class="text-center text-danger">17%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center text-black text-nowrap">FEB 2026</td>
                                        <td class="text-center">424</td>
                                        <td class="text-center">26</td>
                                        <td class="text-center">6%</td>
                                        <td class="text-center">77</td>
                                        <td class="text-center text-success">88%</td>
                                        <td class="text-center text-warning">0%</td>
                                        <td class="text-center text-danger">12%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="corporate">
                        <div class="table-responsive tableDiv2">
                            <table class="table mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">Month</th>
                                        <th class="text-center">Surveys Triggered</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">Response %</th>
                                        <th class="text-center">NPS</th>
                                        <th class="text-center">Promoters</th>
                                        <th class="text-center">Passives</th>
                                        <th class="text-center">Detractors</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center text-black text-nowrap">DEC 2025</td>
                                        <td class="text-center">220</td>
                                        <td class="text-center">14</td>
                                        <td class="text-center">6%</td>
                                        <td class="text-center">68</td>
                                        <td class="text-center text-success">80%</td>
                                        <td class="text-center text-warning">5%</td>
                                        <td class="text-center text-danger">15%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center text-black text-nowrap">JAN 2026</td>
                                        <td class="text-center">180</td>
                                        <td class="text-center">12</td>
                                        <td class="text-center">7%</td>
                                        <td class="text-center">70</td>
                                        <td class="text-center text-success">82%</td>
                                        <td class="text-center text-warning">6%</td>
                                        <td class="text-center text-danger">12%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center text-black text-nowrap">FEB 2026</td>
                                        <td class="text-center">210</td>
                                        <td class="text-center">15</td>
                                        <td class="text-center">7%</td>
                                        <td class="text-center">74</td>
                                        <td class="text-center text-success">85%</td>
                                        <td class="text-center text-warning">4%</td>
                                        <td class="text-center text-danger">11%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="loan">
                        <div class="table-responsive tableDiv2">
                            <table class="table mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">Month</th>
                                        <th class="text-center">Surveys Triggered</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">Response %</th>
                                        <th class="text-center">NPS</th>
                                        <th class="text-center">Promoters</th>
                                        <th class="text-center">Passives</th>
                                        <th class="text-center">Detractors</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center text-black text-nowrap">DEC 2025</td>
                                        <td class="text-center">150</td>
                                        <td class="text-center">10</td>
                                        <td class="text-center">7%</td>
                                        <td class="text-center">60</td>
                                        <td class="text-center text-success">70%</td>
                                        <td class="text-center text-warning">8%</td>
                                        <td class="text-center text-danger">22%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center text-black text-nowrap">JAN 2026</td>
                                        <td class="text-center">130</td>
                                        <td class="text-center">9</td>
                                        <td class="text-center">7%</td>
                                        <td class="text-center">62</td>
                                        <td class="text-center text-success">75%</td>
                                        <td class="text-center text-warning">6%</td>
                                        <td class="text-center text-danger">19%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center text-black text-nowrap">FEB 2026</td>
                                        <td class="text-center">140</td>
                                        <td class="text-center">10</td>
                                        <td class="text-center">7%</td>
                                        <td class="text-center">65</td>
                                        <td class="text-center text-success">78%</td>
                                        <td class="text-center text-warning">5%</td>
                                        <td class="text-center text-danger">17%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


            <div class="cardBox mb-3 ">
                <h5 class="fs-6 mb-3 fw-semibold text-capitalize">Journey Wise Breakdown</h5>
                <ul class="nav nav-tabs cstmTabPane" id="journeyTab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#journeyTableContent"
                            type="button">Table</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#journeyChartContent"
                            type="button">Chart</button>
                    </li>
                </ul>

                <div class="tab-content mt-3">
                    <div class="tab-pane fade show active" id="journeyTableContent">
                        <div class="table-responsive tableDiv2">
                            <table class="table mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-start">Journey</th>
                                        <th class="text-center">Surveys Triggered</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">Response %</th>
                                        <th class="text-center">NPS</th>
                                        <th class="text-center">Promoters</th>
                                        <th class="text-center">Passives</th>
                                        <th class="text-center">Detractors</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-start text-black text-nowrap">Account Opening Experience</td>
                                        <td class="text-center">520</td>
                                        <td class="text-center">35</td>
                                        <td class="text-center">7%</td>
                                        <td class="text-center">64</td>
                                        <td class="text-center text-success">78%</td>
                                        <td class="text-center text-warning">5%</td>
                                        <td class="text-center text-danger">17%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black text-nowrap">Loan Services</td>
                                        <td class="text-center">410</td>
                                        <td class="text-center">29</td>
                                        <td class="text-center">7%</td>
                                        <td class="text-center">70</td>
                                        <td class="text-center text-success">82%</td>
                                        <td class="text-center text-warning">6%</td>
                                        <td class="text-center text-danger">12%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black text-nowrap">Net Banking Usability</td>
                                        <td class="text-center">370</td>
                                        <td class="text-center">21</td>
                                        <td class="text-center">6%</td>
                                        <td class="text-center">61</td>
                                        <td class="text-center text-success">74%</td>
                                        <td class="text-center text-warning">9%</td>
                                        <td class="text-center text-danger">17%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black text-nowrap">Mobile App Experience</td>
                                        <td class="text-center">390</td>
                                        <td class="text-center">27</td>
                                        <td class="text-center">7%</td>
                                        <td class="text-center">69</td>
                                        <td class="text-center  text-success">79%</td>
                                        <td class="text-center text-warning">6%</td>
                                        <td class="text-center text-danger">15%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black text-nowrap">Customer Support</td>
                                        <td class="text-center">305</td>
                                        <td class="text-center">20</td>
                                        <td class="text-center">7%</td>
                                        <td class="text-center">58</td>
                                        <td class="text-center  text-success">70%</td>
                                        <td class="text-center text-warning">10%</td>
                                        <td class="text-center text-danger">20%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black text-nowrap">ATM Experience</td>
                                        <td class="text-center">180</td>
                                        <td class="text-center">13</td>
                                        <td class="text-center">7%</td>
                                        <td class="text-center">72</td>
                                        <td class="text-center text-success">83%</td>
                                        <td class="text-center text-warning">4%</td>
                                        <td class="text-center text-danger">13%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black text-nowrap">General Feedback</td>
                                        <td class="text-center">250</td>
                                        <td class="text-center">16</td>
                                        <td class="text-center">6%</td>
                                        <td class="text-center">65</td>
                                        <td class="text-center text-success">76%</td>
                                        <td class="text-center text-warning">7%</td>
                                        <td class="text-center text-danger">17%</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="journeyChartContent">
                        <div id="journeyNpsChart" style="height: 400px;"></div>
                    </div>
                </div>
            </div>


            <div class="cardBox mb-3">
                <h5 class="fs-6 mb-3 fw-semibold text-capitalize">State Wise Breakdown</h5>
                <ul class="nav nav-tabs cstmTabPane" id="stateTab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="table-tab" data-bs-toggle="tab"
                            data-bs-target="#tableTabContent" type="button">Table</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="chart-tab" data-bs-toggle="tab"
                            data-bs-target="#chartTabContent" type="button">Chart</button>
                    </li>
                </ul>

                <div class="tab-content mt-3" id="stateTabContent">

                    <div class="tab-pane fade show active" id="tableTabContent">
                        <div class="table-responsive tableDiv2">
                            <table class="table mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-start">State</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">NPS</th>
                                        <th class="text-center">Promoters </th>
                                        <th class="text-center">Passives </th>
                                        <th class="text-center">Detractors </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-start text-black">Maharashtra</td>
                                        <td class="text-center">17</td>
                                        <td class="text-center">76</td>
                                        <td class="text-center text-success">82%</td>
                                        <td class="text-center text-warning">12%</td>
                                        <td class="text-center text-danger">6%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black">Karnataka</td>
                                        <td class="text-center">14</td>
                                        <td class="text-center">79</td>
                                        <td class="text-center text-success">86%</td>
                                        <td class="text-center text-warning">7%</td>
                                        <td class="text-center text-danger">7%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black">Delhi</td>
                                        <td class="text-center">13</td>
                                        <td class="text-center">54</td>
                                        <td class="text-center text-success">77%</td>
                                        <td class="text-center text-warning">0%</td>
                                        <td class="text-center text-danger">23%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black">Telangana</td>
                                        <td class="text-center">8</td>
                                        <td class="text-center">25</td>
                                        <td class="text-center  text-success">62%</td>
                                        <td class="text-center text-warning">0%</td>
                                        <td class="text-center text-danger">37%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black">Gujarat</td>
                                        <td class="text-center">8</td>
                                        <td class="text-center">50</td>
                                        <td class="text-center text-success">75%</td>
                                        <td class="text-center text-warning">0%</td>
                                        <td class="text-center text-danger">25%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black">Tamil Nadu</td>
                                        <td class="text-center">5</td>
                                        <td class="text-center">100</td>
                                        <td class="text-center text-success">100%</td>
                                        <td class="text-center text-warning">0%</td>
                                        <td class="text-center text-danger">0%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black">Uttar Pradesh</td>
                                        <td class="text-center">5</td>
                                        <td class="text-center">60</td>
                                        <td class="text-center text-success">80%</td>
                                        <td class="text-center text-warning">0%</td>
                                        <td class="text-center text-danger">20%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black">Rajasthan</td>
                                        <td class="text-center">2</td>
                                        <td class="text-center">100</td>
                                        <td class="text-center  text-success">100%</td>
                                        <td class="text-center text-warning">0%</td>
                                        <td class="text-center text-danger">0%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start text-black">West Bengal</td>
                                        <td class="text-center">1</td>
                                        <td class="text-center">-100</td>
                                        <td class="text-center text-success">0%</td>
                                        <td class="text-center text-warning">0%</td>
                                        <td class="text-center text-danger">100%</td>
                                    </tr>
                                    <tr class="fw-bold">
                                        <td class="text-start text-black">Grand Total</td>
                                        <td class="text-center">73</td>
                                        <td class="text-center">63</td>
                                        <td class="text-center text-success">{{ round((58 / 73) * 100, 0) }}%</td>
                                        <td class="text-center text-warning">{{ round((3 / 73) * 100, 0) }}%</td>
                                        <td class="text-center text-danger">{{ round((12 / 73) * 100, 0) }}%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="chartTabContent">
                        <div id="npsBarChart" style="height: 400px;"></div>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3 ">
                <h5 class="fs-6 mb-3 fw-semibold text-capitalize">Customer Journey - Banking Touchpoint Analysis</h5>
                <div class="cstmTabPane journeyTbDiv mb-3 d-flex">
                    <button type="button" class="nav-link active"
                        onclick="showStage('Account Opening', this)">Account
                        Opening</button>
                    <button type="button" class="nav-link" onclick="showStage('Digital Banking', this)">Digital
                        Banking</button>
                    <button type="button" class="nav-link" onclick="showStage('Branch Services', this)">Branch
                        Services</button>
                    <button type="button" class="nav-link" onclick="showStage('Customer Support', this)">Customer
                        Support</button>
                    <button type="button" class="nav-link" onclick="showStage('Loan Process', this)">Loan
                        Process</button>
                    <button type="button" class="nav-link"
                        onclick="showStage('Investment Services', this)">Investment Services</button>
                    <button type="button" class="nav-link"
                        onclick="showStage('Feedback & Resolution', this)">Feedback &
                        Resolution</button>
                </div>

                <div class="table-responsive tableDiv2">
                    <table class="table mb-0" id="attributeTable">
                        <thead>
                            <tr>
                                <th class="text-start">Customer Touchpoint</th>
                                <th class="text-start">Key Attribute</th>
                                <th class="text-center">Feedback Volume</th>
                                <th class="text-center">NPS Score</th>
                                <th class="text-center">Promoters %</th>
                                <th class="text-center">Neutral %</th>
                                <th class="text-center">Detractors %</th>
                            </tr>
                        </thead>
                        <tbody id="attributeTableBody">
                            <tr>
                                <td colspan="7" class="text-center">Select a banking touchpoint to view
                                    customer experience metrics</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="cardBox mb-3">
                <h5 class="fs-6 mb-3 fw-semibold text-capitalize">Customer Feedback Word Cloud</h5>
                <ul class="nav nav-tabs cstmTabPane" id="wordCloudTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-type="promoter">Positive Feedback</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-type="detractor">Negative Feedback</button>
                    </li>
                </ul>

                {{-- <div id="wordCloudContainer" style="height: 400px;"></div> --}}
                <div id="bubbleWordCloud"></div>

                <div id="feedbackText" class="mt-4 p-3 border rounded bg-light" style="display: none;">
                    <h5>Consumer Voices</h5>
                    <div class="table-responsive tableDiv2">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Feedback</th>
                                </tr>
                            </thead>
                            <tbody id="feedbackTable"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://code.highcharts.com/highcharts.js"></script>

<script>
    Highcharts.chart('bubbleWordCloud', {
        chart: {
            type: 'packedbubble',
            height: 500
        },

        title: {
            text: null
        },
        legend: {
            enabled: false
        },
        tooltip: {
            headerFormat: '',
            pointFormat: '{point.name} : <b>{point.y}</b>'
        },

        plotOptions: {
            packedbubble: {
                marker: {
                    fillOpacity: 1 // ✅ FULL SOLID COLOR
                },
                minSize: '20%',
                maxSize: '120%',
                // layoutAlgorithm: {
                //     splitSeries: false,
                //     gravitationalConstant: 0.01
                // },
                dataLabels: {
                    enabled: true,
                    format: '{point.name}',
                    style: {
                        color: '#ffffff',
                        textOutline: 'none',
                        fontWeight: 'bold'
                    }
                }
            }
        },

        series: [{
            data: [{
                    name: 'Overall Satisfaction',
                    value: 160,
                    color: '#2F80ED'
                },
                {
                    name: 'Product Quality',
                    value: 140,
                    color: '#2D6CDF'
                },
                {
                    name: 'Customer Support',
                    value: 130,
                    color: '#2F80ED'
                },
                {
                    name: 'Ease of Use',
                    value: 125,
                    color: '#1B4F9C'
                },
                {
                    name: 'Value for Money',
                    value: 120,
                    color: '#1F4FA3'
                },
                {
                    name: 'Onboarding Experience',
                    value: 115,
                    color: '#174C9E'
                },
                {
                    name: 'Website/App Performance',
                    value: 110,
                    color: '#163E7A'
                },
                {
                    name: 'Brand Trust',
                    value: 100,
                    color: '#4C78B8'
                },
                {
                    name: 'Customer Loyalty',
                    value: 95,
                    color: '#2F80ED'
                },
                {
                    name: 'Communication Clarity',
                    value: 90,
                    color: '#7FAAE6'
                },
                {
                    name: 'Personalization',
                    value: 85,
                    color: '#86A9D9'
                },
                {
                    name: 'Issue Resolution Speed',
                    value: 80,
                    color: '#3A7BD5'
                },
                {
                    name: 'User Interface Design',
                    value: 70,
                    color: '#9DC1F2'
                },
                {
                    name: 'User Experience',
                    value: 60,
                    color: '#A9C8F5'
                },
                {
                    name: 'Checkout Experience',
                    value: 55,
                    color: '#BBD4F6'
                },
                {
                    name: 'Navigation',
                    value: 50,
                    color: '#C7DBF7'
                },
                {
                    name: 'Response Time',
                    value: 48,
                    color: '#A0BCE4'
                },
                {
                    name: 'Problem Resolution',
                    value: 45,
                    color: '#4C78B8'
                },
                {
                    name: 'Mobile Experience',
                    value: 42,
                    color: '#174C9E'
                },
                {
                    name: 'Accessibility',
                    value: 40,
                    color: '#1F5FAE'
                },
                {
                    name: 'Feedback Handling',
                    value: 38,
                    color: '#245AA5'
                },
                {
                    name: 'Customer Effort Score',
                    value: 35,
                    color: '#2F80ED'
                },
                {
                    name: 'Support Availability',
                    value: 32,
                    color: '#6B8EC1'
                },
                {
                    name: 'Knowledge Base Helpfulness',
                    value: 30,
                    color: '#385780'
                },
                {
                    name: 'Innovation Perception',
                    value: 50,
                    color: '#8CB7FF'
                }
            ]
        }]
    });


    document.addEventListener("DOMContentLoaded", function() {

        Highcharts.chart('journeyNpsChart', {

            chart: {
                type: 'column',
                backgroundColor: '#f8fafc',
                animation: true,
                style: {
                    fontFamily: 'Inter, sans-serif'
                }
            },

            title: {
                text: 'Customer Journey NPS Score',
                style: {
                    fontWeight: '600'
                }
            },

            xAxis: {
                categories: [
                    'Account Opening',
                    'Loan Services',
                    'Net Banking',
                    'Mobile App',
                    'Customer Support',
                    'ATM Experience',
                    'General Feedback'
                ],
                lineColor: '#e5e7eb',
                tickColor: '#e5e7eb'
            },

            yAxis: {
                min: 0,
                max: 100,
                title: {
                    text: 'NPS Score'
                },
                gridLineColor: '#edf2f7'
            },

            tooltip: {
                shared: false,
                useHTML: true,
                backgroundColor: '#ffffff',
                borderRadius: 12,
                shadow: true,
                headerFormat: '', // removes 0,1,2
                formatter: function() {
                    return `
                <div style="padding:8px">
                    <strong>${this.point.category}</strong><br/>
                    NPS Score: <b>${this.point.y}</b>
                </div>
            `;
                }
            }, // ✅ REQUIRED COMMA

            plotOptions: {
                column: {
                    borderRadius: 8,
                    pointPadding: 0.2,
                    groupPadding: 0.1,
                    borderWidth: 0,
                    dataLabels: {
                        enabled: true,
                        formatter: function() {
                            return this.y;
                        },
                        style: {
                            fontWeight: '600',
                            color: '#111827'
                        }
                    }
                },
                series: {
                    states: {
                        hover: {
                            enabled: true
                        }
                    },
                    animation: {
                        duration: 1200
                    }
                }
            },

            credits: {
                enabled: false
            },

            series: [{
                name: 'NPS',
                data: [64, 70, 61, 69, 58, 72, 65],
                color: {
                    linearGradient: {
                        x1: 0,
                        y1: 0,
                        x2: 0,
                        y2: 1
                    },
                    stops: [
                        [0, '#20c997'],
                        [1, '#198754']
                    ]
                }
            }]
        });

    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const states = [
            'Maharashtra', 'Karnataka', 'Delhi', 'Telangana',
            'Gujarat', 'Tamil Nadu', 'Uttar Pradesh', 'Rajasthan', 'West Bengal'
        ];

        const npsValues = [76, 79, 54, 25, 50, 100, 60, 100, -100];

        const coloredData = npsValues.map(value => {
            let color = '#28a745'; // green

            if (value < 0) {
                color = '#dc3545'; // red
            } else if (value < 50) {
                color = '#ffc107'; // amber
            }

            return {
                y: value,
                color
            };
        });

        Highcharts.chart('npsBarChart', {
            chart: {
                type: 'column',
                backgroundColor: 'transparent',
                spacing: [20, 20, 20, 20]
            },

            title: {
                text: null
            },

            xAxis: {
                categories: states,
                crosshair: true,
                lineColor: '#E5E7EB',
                tickColor: '#E5E7EB',
                labels: {
                    style: {
                        color: '#6B7280',
                        fontSize: '12px'
                    }
                }
            },

            yAxis: {
                min: -100,
                max: 100,
                title: {
                    text: null
                },
                gridLineDashStyle: 'Dash',
                gridLineColor: '#E5E7EB',
                labels: {
                    style: {
                        color: '#6B7280'
                    }
                }
            },

            tooltip: {
                borderRadius: 10,
                backgroundColor: '#111827',
                style: {
                    color: '#fff'
                },
                formatter: function() {
                    return `<b>NPS Score</b><br/>${this.y}`;
                }
            },

            plotOptions: {
                column: {
                    borderRadius: 10,
                    pointPadding: 0.2,
                    groupPadding: 0.1,
                    borderWidth: 0,
                    dataLabels: {
                        enabled: true,
                        style: {
                            fontWeight: '600',
                            color: '#111827'
                        }
                    }
                }
            },

            series: [{
                name: 'NPS',
                data: coloredData
            }],

            legend: {
                enabled: false
            },

            credits: {
                enabled: false
            }
        });
    });
</script>
<script>
    const bankingSampleData = {
        "Account Opening": [
            ["Ease of documentation process", "45", "78", "82", "12", "6"],
            ["Speed of account activation", "32", "85", "88", "9", "3"],
            ["Clarity of fee structure", "28", "72", "75", "18", "7"],
            ["Staff assistance quality", "19", "89", "92", "5", "3"],
            ["Digital onboarding experience", "37", "65", "70", "20", "10"],
        ],
        "Digital Banking": [
            ["Mobile app usability", "112", "81", "85", "10", "5"],
            ["Online transaction success rate", "87", "92", "94", "4", "2"],
            ["Security features satisfaction", "64", "88", "90", "7", "3"],
            ["Digital customer support", "42", "68", "72", "18", "10"],
            ["Feature availability compared to competitors", "39", "75", "78", "15", "7"],
        ],
        "Branch Services": [
            ["Wait time for service", "76", "65", "70", "18", "12"],
            ["Teller service quality", "58", "82", "85", "10", "5"],
            ["Branch cleanliness and ambiance", "34", "90", "92", "6", "2"],
            ["Availability of self-service kiosks", "29", "78", "80", "15", "5"],
            ["Weekend service availability", "41", "62", "68", "20", "12"],
        ],
        "Customer Support": [
            ["Call center response time", "93", "72", "75", "15", "10"],
            ["First-call resolution rate", "67", "85", "88", "8", "4"],
            ["Complaint resolution satisfaction", "54", "78", "80", "12", "8"],
            ["Knowledge of support staff", "48", "82", "85", "10", "5"],
            ["Multi-channel support consistency", "39", "70", "73", "17", "10"],
        ],
        "Loan Process": [
            ["Clarity of loan terms", "37", "80", "83", "12", "5"],
            ["Approval timeline satisfaction", "29", "75", "78", "15", "7"],
            ["Documentation requirements clarity", "34", "72", "75", "18", "7"],
            ["Communication during process", "28", "85", "88", "8", "4"],
            ["Interest rate competitiveness", "41", "68", "72", "18", "10"],
        ],
        "Investment Services": [
            ["Advisor knowledge quality", "23", "88", "90", "7", "3"],
            ["Product recommendation suitability", "19", "82", "85", "10", "5"],
            ["Performance reporting clarity", "17", "78", "80", "15", "5"],
            ["Fee structure transparency", "24", "72", "75", "18", "7"],
            ["Digital access to investment accounts", "31", "85", "88", "8", "4"],
        ],
        "Feedback & Resolution": [
            ["Ease of providing feedback", "28", "82", "85", "10", "5"],
            ["Resolution timeliness", "19", "78", "80", "15", "5"],
            ["Follow-up communication", "15", "75", "78", "15", "7"],
            ["Satisfaction with resolution", "23", "85", "88", "8", "4"],
            ["Implementation of feedback", "17", "70", "73", "17", "10"],
        ]
    };

    function showStage(stage, el) {
        // ---------- ACTIVE TAB LOGIC ----------
        if (el) {
            document.querySelectorAll('.cstmTabPane.journeyTbDiv .nav-link')
                .forEach(btn => btn.classList.remove('active'));

            el.classList.add('active');
        }
        const data = bankingSampleData[stage] || [];
        const tbody = document.getElementById('attributeTableBody');
        tbody.innerHTML = '';

        if (data.length === 0) {
            tbody.innerHTML =
                `<tr><td colspan="7" class="text-center">No data available for selected banking touchpoint</td></tr>`;
            return;
        }

        data.forEach(row => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="text-start text-black">${stage}</td>
                <td class="text-start">${row[0]}</td>
                <td class="text-center">${row[1]}</td>
                <td class="text-center">${row[2]}</td>
                <td class="text-center text-success">${row[3]}%</td>
                <td class="text-center text-warning">${row[4]}%</td>
                <td class="text-center text-danger">${row[5]}%</td>
            `;
            tbody.appendChild(tr);
        });
    }
    showStage('Account Opening');
</script>
<script>
    const promoterData = @json($promoterWords);
    const passiveData = @json($passiveWords);
    const detractorData = @json($detractorWords);

    function renderWordCloud(type) {
        let data = [];
        if (type === 'promoter') data = promoterData;
        else if (type === 'passive') data = passiveData;
        else data = detractorData;

        Highcharts.chart('wordCloudContainer', {
            series: [{
                type: 'wordcloud',
                data: data.map(word => ({
                    name: word.name,
                    weight: word.weight,
                    events: {
                        click: () => showRemarks(word.sentences)
                    }
                })),
            }],
            title: {
                text: ''
            },
            credits: {
                enabled: false
            }
        });
    }

    function showRemarks(sentences) {
        const table = document.getElementById('feedbackTable');
        table.innerHTML = '';
        sentences.forEach((text, i) => {
            const row = `<tr><td>${i + 1}</td><td>${text}</td></tr>`;
            table.innerHTML += row;
        });
        document.getElementById('feedbackText').style.display = 'block';
    }

    // Tab click events
    document.querySelectorAll('#wordCloudTabs button').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('#wordCloudTabs .nav-link').forEach(b => b.classList.remove(
                'active'));
            this.classList.add('active');
            renderWordCloud(this.dataset.type);
            document.getElementById('feedbackText').style.display = 'none';
        });
    });

    // Initial load
    renderWordCloud('promoter');
</script>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        const greetingEl = document.getElementById('greeting');
        const now = new Date();
        const hour = now.getHours();
        let greeting = 'Hello';

        if (hour >= 5 && hour < 12) {
            greeting = 'Good Morning';
        } else if (hour >= 12 && hour < 17) {
            greeting = 'Good Afternoon';
        } else if (hour >= 17 && hour < 22) {
            greeting = 'Good Evening';
        } else {
            greeting = 'Good Night';
        }

        greetingEl.innerText = greeting;
    });
</script>

<script>
    Highcharts.chart('channelChart', {

        chart: {
            zoomType: 'xy',
            backgroundColor: '#f8f9fa'
        },

        title: {
            text: null
        },

        xAxis: [{
            categories: ['Mobile Banking App', 'Branch Visits', 'Net Banking'],
            crosshair: true
        }],

        yAxis: [{ // LEFT axis
                title: {
                    text: 'Counts'
                }
            },
            { // RIGHT axis
                title: {
                    text: 'Rate / NPS'
                },
                opposite: true
            }
        ],

        tooltip: {
            shared: true,
            backgroundColor: '#ffffff',
            borderRadius: 10
        },

        plotOptions: {
            column: {
                borderRadius: 6
            }
        },

        series: [{
                name: 'Surveys Triggered',
                type: 'column',
                data: [860, 490, 164]
            },
            {
                name: 'Responses',
                type: 'column',
                data: [52, 60, 9]
            },
            {
                name: 'Response Rate (%)',
                type: 'spline',
                yAxis: 1,
                data: [6, 12, 5],
                marker: {
                    radius: 5
                }
            },
            {
                name: 'NPS',
                type: 'spline',
                yAxis: 1,
                data: [61, 84, 71]
            }
        ]
    });
</script>

</div>
