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
                <div class="table-responsive tableDiv h-100">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">Zone</th>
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
                                <td class="text-center">Central</td>
                                <td class="text-center">44</td>
                                <td class="text-center">5</td>
                                <td class="text-center">11%</td>
                                <td class="text-center">60</td>
                                <td class="text-center">80%</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">20%</td>
                            </tr>
                            <tr>
                                <td class="text-center">East</td>
                                <td class="text-center">131</td>
                                <td class="text-center">9</td>
                                <td class="text-center">7%</td>
                                <td class="text-center">11</td>
                                <td class="text-center">56%</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">44%</td>
                            </tr>
                            <tr>
                                <td class="text-center fw-bold" onclick="toggleElement('northStates')"
                                    style="text-decoration: underline; cursor: pointer;">North </td>
                                <td class="text-center">337</td>
                                <td class="text-center">15</td>
                                <td class="text-center">4%</td>
                                <td class="text-center">60</td>
                                <td class="text-center">80%</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">20%</td>
                            </tr>
                            <tr>
                                <td class="text-center">South</td>
                                <td class="text-center">217</td>
                                <td class="text-center">19</td>
                                <td class="text-center">9%</td>
                                <td class="text-center">84</td>
                                <td class="text-center">89%</td>
                                <td class="text-center">5%</td>
                                <td class="text-center">5%</td>
                            </tr>
                            <tr>
                                <td class="text-center">West</td>
                                <td class="text-center">427</td>
                                <td class="text-center">25</td>
                                <td class="text-center">6%</td>
                                <td class="text-center">68</td>
                                <td class="text-center">80%</td>
                                <td class="text-center">8%</td>
                                <td class="text-center">12%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="northStates" class="cardBox mb-3" style="display:none;">
                <div class="table-responsive tableDiv h-100">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-center">Lead State</th>
                                <th class="text-center">Trigger</th>
                                <th class="text-center">Responses</th>
                                <th class="text-center">Response %</th>
                                <th class="text-center">NPS</th>
                                <th class="text-center">PRO</th>
                                <th class="text-center">PAS</th>
                                <th class="text-center">DET</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center fw-bold" style="text-decoration: underline; cursor: pointer;"
                                    onclick="toggleElement('delhiJourney')">Delhi</td>
                                <td class="text-center">257</td>
                                <td class="text-center">13</td>
                                <td class="text-center">5%</td>
                                <td class="text-center">54</td>
                                <td class="text-center">77%</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">23%</td>
                            </tr>
                            <tr>
                                <td class="text-center">Rajasthan</td>
                                <td class="text-center">80</td>
                                <td class="text-center">2</td>
                                <td class="text-center">3%</td>
                                <td class="text-center">100</td>
                                <td class="text-center">100%</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">0%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="delhiJourney" class="cardBox mb-3" style="display:none;">
                <div class="table-responsive tableDiv h-100">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-center">Journey</th>
                                <th class="text-center">Trigger</th>
                                <th class="text-center">Responses</th>
                                <th class="text-center">Response %</th>
                                <th class="text-center">NPS</th>
                                <th class="text-center">PRO</th>
                                <th class="text-center">PAS</th>
                                <th class="text-center">DET</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center fw-bold" style="text-decoration: underline; cursor: pointer;"
                                    onclick="toggleElement('leadGenSubtypes')">Lead Generation</td>
                                <td class="text-center">94</td>
                                <td class="text-center">8</td>
                                <td class="text-center">9%</td>
                                <td class="text-center">25</td>
                                <td class="text-center">63%</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">38%</td>
                            </tr>
                            <tr>
                                <td class="text-center">Site Survey Scheduling</td>
                                <td class="text-center">88</td>
                                <td class="text-center">2</td>
                                <td class="text-center">2%</td>
                                <td class="text-center">100</td>
                                <td class="text-center">100%</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">0%</td>
                            </tr>
                            <tr>
                                <td class="text-center">Site Survey</td>
                                <td class="text-center">52</td>
                                <td class="text-center">3</td>
                                <td class="text-center">6%</td>
                                <td class="text-center">100</td>
                                <td class="text-center">100%</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">0%</td>
                            </tr>
                            <tr>
                                <td class="text-center">Estimation & Conversion</td>
                                <td class="text-center">19</td>
                                <td class="text-center">0</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">-</td>
                                <td class="text-center">-</td>
                                <td class="text-center">-</td>
                                <td class="text-center">-</td>
                            </tr>
                            <tr>
                                <td class="text-center">Quotation & Payment</td>
                                <td class="text-center">2</td>
                                <td class="text-center">0</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">-</td>
                                <td class="text-center">-</td>
                                <td class="text-center">-</td>
                                <td class="text-center">-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="leadGenSubtypes" class="cardBox mb-3" style="display:none;">
                <div class="table-responsive tableDiv h-100">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-center">Sub Type</th>
                                <th class="text-center">Responses</th>
                                <th class="text-center">NPS</th>
                                <th class="text-center">PRO</th>
                                <th class="text-center">PAS</th>
                                <th class="text-center">DET</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center fw-bold" onclick="toggleElement('sasBreakdown')"
                                    style="text-decoration: underline; cursor: pointer;">Ease & speed of registration
                                </td>
                                <td class="text-center">5</td>
                                <td class="text-center">60</td>
                                <td class="text-center">80%</td>
                                <td class="text-center">-</td>
                                <td class="text-center">20%</td>
                            </tr>
                            <tr>
                                <td class="text-center">Communication for lead generation</td>
                                <td class="text-center">2</td>
                                <td class="text-center">0</td>
                                <td class="text-center">50%</td>
                                <td class="text-center">-</td>
                                <td class="text-center">50%</td>
                            </tr>
                            <tr>
                                <td class="text-center">Serviceable area</td>
                                <td class="text-center">1</td>
                                <td class="text-center">-100</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">-</td>
                                <td class="text-center">100%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="sasBreakdown" class="cardBox mb-3" style="display:none;">
                <div class="table-responsive tableDiv h-100">
                    <div class="row m-0">
                        <div class="col-md-6">
                            <h6 class="text-center">SAS Agent</h6>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">Name</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">NPS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center">SAS32</td>
                                        <td class="text-center">3</td>
                                        <td class="text-center">33</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">SAS14</td>
                                        <td class="text-center">1</td>
                                        <td class="text-center">100</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">SAS23</td>
                                        <td class="text-center">1</td>
                                        <td class="text-center">100</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-center">Service Partner</h6>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">Name</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">NPS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center">SP23</td>
                                        <td class="text-center">3</td>
                                        <td class="text-center">33</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">SP7</td>
                                        <td class="text-center">1</td>
                                        <td class="text-center">100</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">SP11</td>
                                        <td class="text-center">1</td>
                                        <td class="text-center">100</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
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
