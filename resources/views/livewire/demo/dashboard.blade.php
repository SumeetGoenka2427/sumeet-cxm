<div>
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span id="greeting">Geographical Drilldown</span>
                </div>
                <livewire:date-filter :filters="['branch', 'year', 'dateRange']" />
            </div>
            <div class="cardBox mb-3">
                <div class="table-responsive tableDiv h-100">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-start">Branch</th>
                                <th class="text-center">Customer Interactions</th>
                                <th class="text-center">Feedback Received</th>
                                <th class="text-center">Feedback %</th>
                                <th class="text-center">NPS</th>
                                <th class="text-center">Promoters</th>
                                <th class="text-center">Passives</th>
                                <th class="text-center">Detractors</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-start text-black">Central</td>
                                <td class="text-center">520</td>
                                <td class="text-center">65</td>
                                <td class="text-center">12%</td>
                                <td class="text-center">82</td>
                                <td class="text-center">70%</td>
                                <td class="text-center">20%</td>
                                <td class="text-center">10%</td>
                            </tr>
                            <tr>
                                <td class="text-start text-black">East</td>
                                <td class="text-center">480</td>
                                <td class="text-center">42</td>
                                <td class="text-center">9%</td>
                                <td class="text-center">78</td>
                                <td class="text-center">65%</td>
                                <td class="text-center">25%</td>
                                <td class="text-center">10%</td>
                            </tr>
                            <tr>
                                <td class="text-start text-black" onclick="toggleElement('northStates')"
                                    style="text-decoration: underline; cursor: pointer;">North</td>
                                <td class="text-center">600</td>
                                <td class="text-center">55</td>
                                <td class="text-center">9%</td>
                                <td class="text-center">75</td>
                                <td class="text-center">60%</td>
                                <td class="text-center">30%</td>
                                <td class="text-center">10%</td>
                            </tr>
                            <tr>
                                <td class="text-start text-black">South</td>
                                <td class="text-center">510</td>
                                <td class="text-center">50</td>
                                <td class="text-center">10%</td>
                                <td class="text-center">88</td>
                                <td class="text-center">80%</td>
                                <td class="text-center">15%</td>
                                <td class="text-center">5%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- North States Breakdown -->
            <div id="northStates" class="cardBox mb-3" style="display:none;">
                <div class="table-responsive tableDiv h-100">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-start">Region</th>
                                <th class="text-center">Interactions</th>
                                <th class="text-center">Feedback</th>
                                <th class="text-center">Feedback %</th>
                                <th class="text-center">NPS</th>
                                <th class="text-center">Promoters</th>
                                <th class="text-center">Passives</th>
                                <th class="text-center">Detractors</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-start text-black"
                                    style="text-decoration: underline; cursor: pointer;"
                                    onclick="toggleElement('delhiJourney')">Delhi</td>
                                <td class="text-center">400</td>
                                <td class="text-center">45</td>
                                <td class="text-center">11%</td>
                                <td class="text-center">80</td>
                                <td class="text-center">70%</td>
                                <td class="text-center">20%</td>
                                <td class="text-center">10%</td>
                            </tr>
                            <tr>
                                <td class="text-start text-black">Haryana</td>
                                <td class="text-center">200</td>
                                <td class="text-center">10</td>
                                <td class="text-center">5%</td>
                                <td class="text-center">70</td>
                                <td class="text-center">60%</td>
                                <td class="text-center">30%</td>
                                <td class="text-center">10%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Delhi Journey Breakdown -->
            <div id="delhiJourney" class="cardBox mb-3" style="display:none;">
                <div class="table-responsive tableDiv h-100">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-start">Service Journey</th>
                                <th class="text-center">Interactions</th>
                                <th class="text-center">Feedback</th>
                                <th class="text-center">Feedback %</th>
                                <th class="text-center">NPS</th>
                                <th class="text-center">Promoters</th>
                                <th class="text-center">Passives</th>
                                <th class="text-center">Detractors</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-start text-black"
                                    style="text-decoration: underline; cursor: pointer;"
                                    onclick="toggleElement('accountOpeningSubtypes')">Account Opening</td>
                                <td class="text-center">150</td>
                                <td class="text-center">20</td>
                                <td class="text-center">13%</td>
                                <td class="text-center">78</td>
                                <td class="text-center">65%</td>
                                <td class="text-center">25%</td>
                                <td class="text-center">10%</td>
                            </tr>
                            <tr>
                                <td class="text-start text-black">Loan Processing</td>
                                <td class="text-center">100</td>
                                <td class="text-center">10</td>
                                <td class="text-center">10%</td>
                                <td class="text-center">82</td>
                                <td class="text-center">70%</td>
                                <td class="text-center">20%</td>
                                <td class="text-center">10%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Account Opening Subtype -->
            <div id="accountOpeningSubtypes" class="cardBox mb-3" style="display:none;">
                <div class="table-responsive tableDiv h-100">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-start">Touchpoint</th>
                                <th class="text-center">Feedback</th>
                                <th class="text-center">NPS</th>
                                <th class="text-center">Promoters</th>
                                <th class="text-center">Passives</th>
                                <th class="text-center">Detractors</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-start text-black">KYC Process</td>
                                <td class="text-center">12</td>
                                <td class="text-center">80</td>
                                <td class="text-center">70%</td>
                                <td class="text-center">20%</td>
                                <td class="text-center">10%</td>
                            </tr>
                            <tr>
                                <td class="text-start text-black">Staff Behavior</td>
                                <td class="text-center">8</td>
                                <td class="text-center">75</td>
                                <td class="text-center">60%</td>
                                <td class="text-center">30%</td>
                                <td class="text-center">10%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex align-items-center p-3 rounded shadow-sm mb-3"
                style="background-color: #fbe9ea;-left: 5px solid #004182;">
                <i class="bi bi-info-circle-fill fs-5 me-3" style="color: #004182;"></i>
                <div class="text-dark" style="font-size: 14px; line-height: 1.5;">
                    <strong>Drill down:</strong> provides further breakdown of feedback data at journey and
                    touchpoint levels for deeper insight.
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript to Toggle -->
    <script>
        function toggleElement(id) {
            const el = document.getElementById(id);
            if (el) {
                el.style.display = el.style.display === 'none' ? 'block' : 'none';
            }
        }
    </script>
</div>
