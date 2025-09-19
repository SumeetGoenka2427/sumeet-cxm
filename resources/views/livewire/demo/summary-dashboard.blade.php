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
    <div class="dashboardMain">
        <div class="profileHeader">
            <div class="d-flex align-items-center gap-2">
                <span id="greeting"></span>
            </div>
            <livewire:date-filter :filters="['survey', 'month', 'year', 'dateRange']" />
        </div>

        <marquee behavior="scroll" direction="left" scrollamount="5">
            @foreach ($feedbacks as $feedback)
                <span style="cursor:pointer;" wire:click='showFeedback(@json([$feedback['text'], $feedback['score']]))'
                    class="mx-3 fw-semibold 
                @if ($feedback['score'] <= 6) text-danger
                @elseif($feedback['score'] >= 9) text-success
                @else text-secondary @endif">
                    "{{ $feedback['text'] }}"
                </span>
            @endforeach
        </marquee>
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
        <div class="container-fluid">

            <div class="cardBox mb-3">
                <div class="row mb-3 px-md-1 scrollSection" id="summarySection">

                    <div class="col-md-3 px-md-2">
                        <div class="cardBox countResponase h-100 position-relative">
                            <p>Data Triggered</p>
                            <div class="row">
                                <div class="col-6">
                                    <b class="border-end-0">1570</b>
                                </div>
                            </div>
                            <figure class="m-0 position-absolute top-0 end-0 p-2">
                                <img src="{{ asset('images/rightgreen.svg') }}" alt="Data Triggered" width="40"
                                    height="40">
                            </figure>
                        </div>
                    </div>

                    <div class="col-md-3 px-md-2">
                        <div class="cardBox countResponase h-100 position-relative">
                            <p>Response Received</p>
                            <div class="row">
                                <div class="col-6">
                                    <b class="border-end-0">120</b>
                                </div>
                            </div>
                            <figure class="m-0 position-absolute top-0 end-0 p-2">
                                <img src="{{ asset('images/contactresponded.svg') }}" alt="Response Received"
                                    width="40" height="40">
                            </figure>
                        </div>
                    </div>

                    <div class="col-md-3 px-md-2">
                        <div class="cardBox countResponase h-100 position-relative">
                            <p>Response %</p>
                            <div class="row">
                                <div class="col-6">
                                    <b class="border-end-0">8%</b>
                                </div>
                            </div>
                            <figure class="m-0 position-absolute top-0 end-0 p-2">
                                <img src="{{ asset('images/sentiment-score.svg') }}" alt="Response %" width="40"
                                    height="40">
                            </figure>
                        </div>
                    </div>

                    <div class="col-md-3 px-md-2">
                        <div class="cardBox countResponase h-100 position-relative">
                            <p>NPS Score</p>
                            <div class="row">
                                <div class="col-6">
                                    <b class="border-end-0">77</b>
                                </div>
                            </div>
                            <figure class="m-0 position-absolute top-0 end-0 p-2">
                                <img src="{{ asset('images/loyaltyshift.svg') }}" alt="NPS Score" width="40"
                                    height="40">
                            </figure>
                        </div>
                    </div>

                </div>
            </div>


            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Channel Performance Summary</h3>
                </div>
                <div class="px-md-2">
                    <div class="table-responsive tableDiv h-100">
                        <table class="table bordered-table">
                            <thead>
                                <tr>
                                    <th class="text-center border">Channel</th>
                                    <th class="text-center border">Surveys Triggered</th>
                                    <th class="text-center border">Responses</th>
                                    <th class="text-center border">Response Rate</th>
                                    <th class="text-center border">NPS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center border">Mobile Banking App</td>
                                    <td class="text-center border">860</td>
                                    <td class="text-center border">52</td>
                                    <td class="text-center border">6%</td>
                                    <td class="text-center border">61</td>
                                </tr>
                                <tr>
                                    <td class="text-center border">Branch Visits</td>
                                    <td class="text-center border">490</td>
                                    <td class="text-center border">60</td>
                                    <td class="text-center border">12%</td>
                                    <td class="text-center border">84</td>
                                </tr>
                                <tr>
                                    <td class="text-center border">Net Banking</td>
                                    <td class="text-center border">164</td>
                                    <td class="text-center border">9</td>
                                    <td class="text-center border">5%</td>
                                    <td class="text-center border">71</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Month Wise Summary</h3>
                </div>

                {{-- Bank-relevant tabs --}}
                <ul class="nav nav-tabs mb-3" id="summaryTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="retail-tab" data-bs-toggle="tab"
                            data-bs-target="#retail" type="button" role="tab" aria-controls="retail"
                            aria-selected="true">Retail
                            Banking</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="corporate-tab" data-bs-toggle="tab" data-bs-target="#corporate"
                            type="button" role="tab" aria-controls="corporate" aria-selected="false">Corporate
                            Banking</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="loan-tab" data-bs-toggle="tab" data-bs-target="#loan"
                            type="button" role="tab" aria-controls="loan" aria-selected="false">Loan
                            Services</button>
                    </li>
                </ul>

                <div class="tab-content" id="summaryTabsContent">

                    <div class="tab-pane fade show active" id="retail" role="tabpanel"
                        aria-labelledby="retail-tab">
                        <div class="px-md-2">
                            <div class="table-responsive tableDiv h-100">
                                <table class="table bordered-table">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center border">Month</th>
                                            <th class="text-center border">Surveys Triggered</th>
                                            <th class="text-center border">Responses</th>
                                            <th class="text-center border">Response %</th>
                                            <th class="text-center border">NPS</th>
                                            <th class="text-center border">Promoters</th>
                                            <th class="text-center border">Passives</th>
                                            <th class="text-center border">Detractors</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center border">JAN</td>
                                            <td class="text-center border">451</td>
                                            <td class="text-center border">29</td>
                                            <td class="text-center border">6%</td>
                                            <td class="text-center border">55</td>
                                            <td class="text-center border">76%</td>
                                            <td class="text-center border">3%</td>
                                            <td class="text-center border">21%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center border">FEB</td>
                                            <td class="text-center border">281</td>
                                            <td class="text-center border">18</td>
                                            <td class="text-center border">6%</td>
                                            <td class="text-center border">56</td>
                                            <td class="text-center border">72%</td>
                                            <td class="text-center border">11%</td>
                                            <td class="text-center border">17%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center border">MAR</td>
                                            <td class="text-center border">424</td>
                                            <td class="text-center border">26</td>
                                            <td class="text-center border">6%</td>
                                            <td class="text-center border">77</td>
                                            <td class="text-center border">88%</td>
                                            <td class="text-center border">0%</td>
                                            <td class="text-center border">12%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="corporate" role="tabpanel" aria-labelledby="corporate-tab">
                        <div class="px-md-2">
                            <div class="table-responsive tableDiv h-100">
                                <table class="table bordered-table">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center border">Month</th>
                                            <th class="text-center border">Surveys Triggered</th>
                                            <th class="text-center border">Responses</th>
                                            <th class="text-center border">Response %</th>
                                            <th class="text-center border">NPS</th>
                                            <th class="text-center border">Promoters</th>
                                            <th class="text-center border">Passives</th>
                                            <th class="text-center border">Detractors</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center border">JAN</td>
                                            <td class="text-center border">220</td>
                                            <td class="text-center border">14</td>
                                            <td class="text-center border">6%</td>
                                            <td class="text-center border">68</td>
                                            <td class="text-center border">80%</td>
                                            <td class="text-center border">5%</td>
                                            <td class="text-center border">15%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center border">FEB</td>
                                            <td class="text-center border">180</td>
                                            <td class="text-center border">12</td>
                                            <td class="text-center border">7%</td>
                                            <td class="text-center border">70</td>
                                            <td class="text-center border">82%</td>
                                            <td class="text-center border">6%</td>
                                            <td class="text-center border">12%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center border">MAR</td>
                                            <td class="text-center border">210</td>
                                            <td class="text-center border">15</td>
                                            <td class="text-center border">7%</td>
                                            <td class="text-center border">74</td>
                                            <td class="text-center border">85%</td>
                                            <td class="text-center border">4%</td>
                                            <td class="text-center border">11%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="loan" role="tabpanel" aria-labelledby="loan-tab">
                        <div class="px-md-2">
                            <div class="table-responsive tableDiv h-100">
                                <table class="table bordered-table">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center border">Month</th>
                                            <th class="text-center border">Surveys Triggered</th>
                                            <th class="text-center border">Responses</th>
                                            <th class="text-center border">Response %</th>
                                            <th class="text-center border">NPS</th>
                                            <th class="text-center border">Promoters</th>
                                            <th class="text-center border">Passives</th>
                                            <th class="text-center border">Detractors</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center border">JAN</td>
                                            <td class="text-center border">150</td>
                                            <td class="text-center border">10</td>
                                            <td class="text-center border">7%</td>
                                            <td class="text-center border">60</td>
                                            <td class="text-center border">70%</td>
                                            <td class="text-center border">8%</td>
                                            <td class="text-center border">22%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center border">FEB</td>
                                            <td class="text-center border">130</td>
                                            <td class="text-center border">9</td>
                                            <td class="text-center border">7%</td>
                                            <td class="text-center border">62</td>
                                            <td class="text-center border">75%</td>
                                            <td class="text-center border">6%</td>
                                            <td class="text-center border">19%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center border">MAR</td>
                                            <td class="text-center border">140</td>
                                            <td class="text-center border">10</td>
                                            <td class="text-center border">7%</td>
                                            <td class="text-center border">65</td>
                                            <td class="text-center border">78%</td>
                                            <td class="text-center border">5%</td>
                                            <td class="text-center border">17%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Journey Wise Breakdown</h3>
                </div>

                <ul class="nav nav-tabs" id="journeyTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="journey-table-tab" data-bs-toggle="tab"
                            data-bs-target="#journeyTableContent" type="button" role="tab">Table</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="journey-chart-tab" data-bs-toggle="tab"
                            data-bs-target="#journeyChartContent" type="button" role="tab">Chart</button>
                    </li>
                </ul>

                <div class="tab-content mt-3" id="journeyTabContent">
                    <div class="tab-pane fade show active" id="journeyTableContent" role="tabpanel">
                        <div class="table-responsive tableDiv h-100">
                            <table class="table bordered-table">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center border">Journey</th>
                                        <th class="text-center border">Surveys Triggered</th>
                                        <th class="text-center border">Responses</th>
                                        <th class="text-center border">Response %</th>
                                        <th class="text-center border">NPS</th>
                                        <th class="text-center border">Promoters</th>
                                        <th class="text-center border">Passives</th>
                                        <th class="text-center border">Detractors</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center border">Account Opening Experience</td>
                                        <td class="text-center border">520</td>
                                        <td class="text-center border">35</td>
                                        <td class="text-center border">7%</td>
                                        <td class="text-center border">64</td>
                                        <td class="text-center border">78%</td>
                                        <td class="text-center border">5%</td>
                                        <td class="text-center border">17%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">Loan Services</td>
                                        <td class="text-center border">410</td>
                                        <td class="text-center border">29</td>
                                        <td class="text-center border">7%</td>
                                        <td class="text-center border">70</td>
                                        <td class="text-center border">82%</td>
                                        <td class="text-center border">6%</td>
                                        <td class="text-center border">12%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">Net Banking Usability</td>
                                        <td class="text-center border">370</td>
                                        <td class="text-center border">21</td>
                                        <td class="text-center border">6%</td>
                                        <td class="text-center border">61</td>
                                        <td class="text-center border">74%</td>
                                        <td class="text-center border">9%</td>
                                        <td class="text-center border">17%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">Mobile App Experience</td>
                                        <td class="text-center border">390</td>
                                        <td class="text-center border">27</td>
                                        <td class="text-center border">7%</td>
                                        <td class="text-center border">69</td>
                                        <td class="text-center border">79%</td>
                                        <td class="text-center border">6%</td>
                                        <td class="text-center border">15%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">Customer Support</td>
                                        <td class="text-center border">305</td>
                                        <td class="text-center border">20</td>
                                        <td class="text-center border">7%</td>
                                        <td class="text-center border">58</td>
                                        <td class="text-center border">70%</td>
                                        <td class="text-center border">10%</td>
                                        <td class="text-center border">20%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">ATM Experience</td>
                                        <td class="text-center border">180</td>
                                        <td class="text-center border">13</td>
                                        <td class="text-center border">7%</td>
                                        <td class="text-center border">72</td>
                                        <td class="text-center border">83%</td>
                                        <td class="text-center border">4%</td>
                                        <td class="text-center border">13%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">General Feedback</td>
                                        <td class="text-center border">250</td>
                                        <td class="text-center border">16</td>
                                        <td class="text-center border">6%</td>
                                        <td class="text-center border">65</td>
                                        <td class="text-center border">76%</td>
                                        <td class="text-center border">7%</td>
                                        <td class="text-center border">17%</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="journeyChartContent" role="tabpanel">
                        <div id="journeyNpsChart" style="height: 400px;"></div>
                    </div>
                </div>
            </div>


            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">State Wise Breakdown</h3>
                </div>

                <ul class="nav nav-tabs" id="stateTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="table-tab" data-bs-toggle="tab"
                            data-bs-target="#tableTabContent" type="button" role="tab">Table</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="chart-tab" data-bs-toggle="tab"
                            data-bs-target="#chartTabContent" type="button" role="tab">Chart</button>
                    </li>
                </ul>

                <div class="tab-content mt-3" id="stateTabContent">

                    <div class="tab-pane fade show active" id="tableTabContent" role="tabpanel">
                        <div class="table-responsive tableDiv h-100">
                            <table class="table bordered-table">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center border">State</th>
                                        <th class="text-center border">Responses</th>
                                        <th class="text-center border">NPS</th>
                                        <th class="text-center border">Promoters </th>
                                        <th class="text-center border">Passives </th>
                                        <th class="text-center border">Detractors </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center border">Maharashtra</td>
                                        <td class="text-center border">17</td>
                                        <td class="text-center border">76</td>
                                        <td class="text-center border">82%</td>
                                        <td class="text-center border">12%</td>
                                        <td class="text-center border">6%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">Karnataka</td>
                                        <td class="text-center border">14</td>
                                        <td class="text-center border">79</td>
                                        <td class="text-center border">86%</td>
                                        <td class="text-center border">7%</td>
                                        <td class="text-center border">7%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">Delhi</td>
                                        <td class="text-center border">13</td>
                                        <td class="text-center border">54</td>
                                        <td class="text-center border">77%</td>
                                        <td class="text-center border">0%</td>
                                        <td class="text-center border">23%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">Telangana</td>
                                        <td class="text-center border">8</td>
                                        <td class="text-center border">25</td>
                                        <td class="text-center border">62%</td>
                                        <td class="text-center border">0%</td>
                                        <td class="text-center border">37%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">Gujarat</td>
                                        <td class="text-center border">8</td>
                                        <td class="text-center border">50</td>
                                        <td class="text-center border">75%</td>
                                        <td class="text-center border">0%</td>
                                        <td class="text-center border">25%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">Tamil Nadu</td>
                                        <td class="text-center border">5</td>
                                        <td class="text-center border">100</td>
                                        <td class="text-center border">100%</td>
                                        <td class="text-center border">0%</td>
                                        <td class="text-center border">0%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">Uttar Pradesh</td>
                                        <td class="text-center border">5</td>
                                        <td class="text-center border">60</td>
                                        <td class="text-center border">80%</td>
                                        <td class="text-center border">0%</td>
                                        <td class="text-center border">20%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">Rajasthan</td>
                                        <td class="text-center border">2</td>
                                        <td class="text-center border">100</td>
                                        <td class="text-center border">100%</td>
                                        <td class="text-center border">0%</td>
                                        <td class="text-center border">0%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">West Bengal</td>
                                        <td class="text-center border">1</td>
                                        <td class="text-center border">-100</td>
                                        <td class="text-center border">0%</td>
                                        <td class="text-center border">0%</td>
                                        <td class="text-center border">100%</td>
                                    </tr>
                                    <tr class="fw-bold">
                                        <td class="text-center border">Grand Total</td>
                                        <td class="text-center border">73</td>
                                        <td class="text-center border">63</td>
                                        <td class="text-center border">{{ round((58 / 73) * 100, 0) }}%</td>
                                        <td class="text-center border">{{ round((3 / 73) * 100, 0) }}%</td>
                                        <td class="text-center border">{{ round((12 / 73) * 100, 0) }}%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="chartTabContent" role="tabpanel">
                        <div id="npsBarChart" style="height: 400px;"></div>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Customer Journey - Banking Touchpoint Analysis</h3>
                </div>

                <div class="mb-3">
                    <button class="btn btn-outline-primary btn-sm me-2" onclick="showStage('Account Opening')">Account
                        Opening</button>
                    <button class="btn btn-outline-primary btn-sm me-2" onclick="showStage('Digital Banking')">Digital
                        Banking</button>
                    <button class="btn btn-outline-primary btn-sm me-2" onclick="showStage('Branch Services')">Branch
                        Services</button>
                    <button class="btn btn-outline-primary btn-sm me-2"
                        onclick="showStage('Customer Support')">Customer
                        Support</button>
                    <button class="btn btn-outline-primary btn-sm me-2" onclick="showStage('Loan Process')">Loan
                        Process</button>
                    <button class="btn btn-outline-primary btn-sm me-2"
                        onclick="showStage('Investment Services')">Investment Services</button>
                    <button class="btn btn-outline-primary btn-sm"
                        onclick="showStage('Feedback & Resolution')">Feedback &
                        Resolution</button>
                </div>

                <div class="table-responsive tableDiv h-100">
                    <table class="table table-bordered table-sm" id="attributeTable">
                        <thead>
                            <tr>
                                <th class="text-center border">Customer Touchpoint</th>
                                <th class="text-center border">Key Attribute</th>
                                <th class="text-center border">Feedback Volume</th>
                                <th class="text-center border">NPS Score</th>
                                <th class="text-center border">Promoters %</th>
                                <th class="text-center border">Neutral %</th>
                                <th class="text-center border">Detractors %</th>
                            </tr>
                        </thead>
                        <tbody id="attributeTableBody">
                            <tr>
                                <td colspan="7" class="text-center border">Select a banking touchpoint to view
                                    customer experience metrics</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Customer Feedback Word Cloud</h3>
                </div>

                <ul class="nav nav-tabs" id="wordCloudTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-type="promoter">Positive Feedback</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-type="detractor">Negative Feedback</button>
                    </li>
                </ul>

                <div id="wordCloudContainer" style="height: 400px;"></div>

                <div id="feedbackText" class="mt-4 p-3 border rounded bg-light" style="display: none;">
                    <h5>Consumer Voices</h5>
                    <div class="table-responsive tableDiv h-100">
                        <table class="table bordered-table">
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
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src="https://code.highcharts.com/modules/wordcloud.js"></script>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        Highcharts.chart('journeyNpsChart', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Journey Wise Breakdown'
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
                crosshair: true
            },
            yAxis: {
                min: 0,
                max: 100,
                title: {
                    text: 'NPS Score'
                }
            },
            tooltip: {
                headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                pointFormat: '<tr><td style="color:{series.color};padding:0">NPS: </td>' +
                    '<td style="padding:0"><b>{point.y}</b></td></tr>',
                footerFormat: '</table>',
                shared: true,
                useHTML: true
            },
            series: [{
                name: 'NPS',
                data: [64, 70, 61, 69, 58, 72, 65],
                color: '#198754'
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
                type: 'column'
            },
            title: {
                text: 'NPS by State'
            },
            credits: {
                enabled: false
            },
            xAxis: {
                categories: states,
                crosshair: true
            },
            yAxis: {
                min: -100,
                max: 100,
                title: {
                    text: 'NPS Score'
                }
            },
            tooltip: {
                valueSuffix: ''
            },
            plotOptions: {
                column: {
                    dataLabels: {
                        enabled: true,
                        style: {
                            fontWeight: 'bold'
                        }
                    }
                }
            },
            series: [{
                name: 'NPS',
                data: coloredData
            }]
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

    function showStage(stage) {
        const data = bankingSampleData[stage] || [];
        const tbody = document.getElementById('attributeTableBody');
        tbody.innerHTML = '';

        if (data.length === 0) {
            tbody.innerHTML =
                `<tr><td colspan="7" class="text-center border">No data available for selected banking touchpoint</td></tr>`;
            return;
        }

        data.forEach(row => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="text-center border">${stage}</td>
                <td class="text-center border">${row[0]}</td>
                <td class="text-center border">${row[1]}</td>
                <td class="text-center border">${row[2]}</td>
                <td class="text-center border">${row[3]}%</td>
                <td class="text-center border">${row[4]}%</td>
                <td class="text-center border">${row[5]}%</td>
            `;
            tbody.appendChild(tr);
        });
    }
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
</div>
