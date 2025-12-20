<div>
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky">
                <div class="d-flex align-items-center gap-2">
                    <span id="greeting">Geographical Drilldown</span>
                </div>
                <livewire:date-filter :filters="['branch', 'year', 'dateRange']" />
            </div>
            <div class="cardBox mb-3">
                <div class="table-responsive tableDiv h-100">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center border">Branch</th>
                                <th class="text-center border">Customer Interactions</th>
                                <th class="text-center border">Feedback Received</th>
                                <th class="text-center border">Feedback %</th>
                                <th class="text-center border">NPS</th>
                                <th class="text-center border">Promoters</th>
                                <th class="text-center border">Passives</th>
                                <th class="text-center border">Detractors</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center border">Central</td>
                                <td class="text-center border">520</td>
                                <td class="text-center border">65</td>
                                <td class="text-center border">12%</td>
                                <td class="text-center border">82</td>
                                <td class="text-center border">70%</td>
                                <td class="text-center border">20%</td>
                                <td class="text-center border">10%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">East</td>
                                <td class="text-center border">480</td>
                                <td class="text-center border">42</td>
                                <td class="text-center border">9%</td>
                                <td class="text-center border">78</td>
                                <td class="text-center border">65%</td>
                                <td class="text-center border">25%</td>
                                <td class="text-center border">10%</td>
                            </tr>
                            <tr>
                                <td class="text-center border fw-bold" onclick="toggleElement('northStates')"
                                    style="text-decoration: underline; cursor: pointer;">North</td>
                                <td class="text-center border">600</td>
                                <td class="text-center border">55</td>
                                <td class="text-center border">9%</td>
                                <td class="text-center border">75</td>
                                <td class="text-center border">60%</td>
                                <td class="text-center border">30%</td>
                                <td class="text-center border">10%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">South</td>
                                <td class="text-center border">510</td>
                                <td class="text-center border">50</td>
                                <td class="text-center border">10%</td>
                                <td class="text-center border">88</td>
                                <td class="text-center border">80%</td>
                                <td class="text-center border">15%</td>
                                <td class="text-center border">5%</td>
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
                                <th class="text-center border">Region</th>
                                <th class="text-center border">Interactions</th>
                                <th class="text-center border">Feedback</th>
                                <th class="text-center border">Feedback %</th>
                                <th class="text-center border">NPS</th>
                                <th class="text-center border">Promoters</th>
                                <th class="text-center border">Passives</th>
                                <th class="text-center border">Detractors</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center border fw-bold"
                                    style="text-decoration: underline; cursor: pointer;"
                                    onclick="toggleElement('delhiJourney')">Delhi</td>
                                <td class="text-center border">400</td>
                                <td class="text-center border">45</td>
                                <td class="text-center border">11%</td>
                                <td class="text-center border">80</td>
                                <td class="text-center border">70%</td>
                                <td class="text-center border">20%</td>
                                <td class="text-center border">10%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">Haryana</td>
                                <td class="text-center border">200</td>
                                <td class="text-center border">10</td>
                                <td class="text-center border">5%</td>
                                <td class="text-center border">70</td>
                                <td class="text-center border">60%</td>
                                <td class="text-center border">30%</td>
                                <td class="text-center border">10%</td>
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
                                <th class="text-center border">Service Journey</th>
                                <th class="text-center border">Interactions</th>
                                <th class="text-center border">Feedback</th>
                                <th class="text-center border">Feedback %</th>
                                <th class="text-center border">NPS</th>
                                <th class="text-center border">Promoters</th>
                                <th class="text-center border">Passives</th>
                                <th class="text-center border">Detractors</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center border fw-bold"
                                    style="text-decoration: underline; cursor: pointer;"
                                    onclick="toggleElement('accountOpeningSubtypes')">Account Opening</td>
                                <td class="text-center border">150</td>
                                <td class="text-center border">20</td>
                                <td class="text-center border">13%</td>
                                <td class="text-center border">78</td>
                                <td class="text-center border">65%</td>
                                <td class="text-center border">25%</td>
                                <td class="text-center border">10%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">Loan Processing</td>
                                <td class="text-center border">100</td>
                                <td class="text-center border">10</td>
                                <td class="text-center border">10%</td>
                                <td class="text-center border">82</td>
                                <td class="text-center border">70%</td>
                                <td class="text-center border">20%</td>
                                <td class="text-center border">10%</td>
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
                                <th class="text-center border">Touchpoint</th>
                                <th class="text-center border">Feedback</th>
                                <th class="text-center border">NPS</th>
                                <th class="text-center border">Promoters</th>
                                <th class="text-center border">Passives</th>
                                <th class="text-center border">Detractors</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center border">KYC Process</td>
                                <td class="text-center border">12</td>
                                <td class="text-center border">80</td>
                                <td class="text-center border">70%</td>
                                <td class="text-center border">20%</td>
                                <td class="text-center border">10%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">Staff Behavior</td>
                                <td class="text-center border">8</td>
                                <td class="text-center border">75</td>
                                <td class="text-center border">60%</td>
                                <td class="text-center border">30%</td>
                                <td class="text-center border">10%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex align-items-center p-3 rounded shadow-sm mb-3"
                style="background-color: #fbe9ea; border-left: 5px solid #004182;">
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
