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
                                <th class="text-center border">Zone</th>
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
                                <td class="text-center border">Central</td>
                                <td class="text-center border">44</td>
                                <td class="text-center border">5</td>
                                <td class="text-center border">11%</td>
                                <td class="text-center border">60</td>
                                <td class="text-center border">80%</td>
                                <td class="text-center border">0%</td>
                                <td class="text-center border">20%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">East</td>
                                <td class="text-center border">131</td>
                                <td class="text-center border">9</td>
                                <td class="text-center border">7%</td>
                                <td class="text-center border">11</td>
                                <td class="text-center border">56%</td>
                                <td class="text-center border">0%</td>
                                <td class="text-center border">44%</td>
                            </tr>
                            <tr>
                                <td class="text-center border fw-bold" onclick="toggleElement('northStates')"
                                    style="text-decoration: underline; cursor: pointer;">North </td>
                                <td class="text-center border">337</td>
                                <td class="text-center border">15</td>
                                <td class="text-center border">4%</td>
                                <td class="text-center border">60</td>
                                <td class="text-center border">80%</td>
                                <td class="text-center border">0%</td>
                                <td class="text-center border">20%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">South</td>
                                <td class="text-center border">217</td>
                                <td class="text-center border">19</td>
                                <td class="text-center border">9%</td>
                                <td class="text-center border">84</td>
                                <td class="text-center border">89%</td>
                                <td class="text-center border">5%</td>
                                <td class="text-center border">5%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">West</td>
                                <td class="text-center border">427</td>
                                <td class="text-center border">25</td>
                                <td class="text-center border">6%</td>
                                <td class="text-center border">68</td>
                                <td class="text-center border">80%</td>
                                <td class="text-center border">8%</td>
                                <td class="text-center border">12%</td>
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
                                <th class="text-center border">Lead State</th>
                                <th class="text-center border">Trigger</th>
                                <th class="text-center border">Responses</th>
                                <th class="text-center border">Response %</th>
                                <th class="text-center border">NPS</th>
                                <th class="text-center border">PRO</th>
                                <th class="text-center border">PAS</th>
                                <th class="text-center border">DET</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center border fw-bold" style="text-decoration: underline; cursor: pointer;"
                                    onclick="toggleElement('delhiJourney')">Delhi</td>
                                <td class="text-center border">257</td>
                                <td class="text-center border">13</td>
                                <td class="text-center border">5%</td>
                                <td class="text-center border">54</td>
                                <td class="text-center border">77%</td>
                                <td class="text-center border">0%</td>
                                <td class="text-center border">23%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">Rajasthan</td>
                                <td class="text-center border">80</td>
                                <td class="text-center border">2</td>
                                <td class="text-center border">3%</td>
                                <td class="text-center border">100</td>
                                <td class="text-center border">100%</td>
                                <td class="text-center border">0%</td>
                                <td class="text-center border">0%</td>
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
                                <th class="text-center border">Journey</th>
                                <th class="text-center border">Trigger</th>
                                <th class="text-center border">Responses</th>
                                <th class="text-center border">Response %</th>
                                <th class="text-center border">NPS</th>
                                <th class="text-center border">PRO</th>
                                <th class="text-center border">PAS</th>
                                <th class="text-center border">DET</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center border fw-bold" style="text-decoration: underline; cursor: pointer;"
                                    onclick="toggleElement('leadGenSubtypes')">Lead Generation</td>
                                <td class="text-center border">94</td>
                                <td class="text-center border">8</td>
                                <td class="text-center border">9%</td>
                                <td class="text-center border">25</td>
                                <td class="text-center border">63%</td>
                                <td class="text-center border">0%</td>
                                <td class="text-center border">38%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">Site Survey Scheduling</td>
                                <td class="text-center border">88</td>
                                <td class="text-center border">2</td>
                                <td class="text-center border">2%</td>
                                <td class="text-center border">100</td>
                                <td class="text-center border">100%</td>
                                <td class="text-center border">0%</td>
                                <td class="text-center border">0%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">Site Survey</td>
                                <td class="text-center border">52</td>
                                <td class="text-center border">3</td>
                                <td class="text-center border">6%</td>
                                <td class="text-center border">100</td>
                                <td class="text-center border">100%</td>
                                <td class="text-center border">0%</td>
                                <td class="text-center border">0%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">Estimation & Conversion</td>
                                <td class="text-center border">19</td>
                                <td class="text-center border">0</td>
                                <td class="text-center border">0%</td>
                                <td class="text-center border">-</td>
                                <td class="text-center border">-</td>
                                <td class="text-center border">-</td>
                                <td class="text-center border">-</td>
                            </tr>
                            <tr>
                                <td class="text-center border">Quotation & Payment</td>
                                <td class="text-center border">2</td>
                                <td class="text-center border">0</td>
                                <td class="text-center border">0%</td>
                                <td class="text-center border">-</td>
                                <td class="text-center border">-</td>
                                <td class="text-center border">-</td>
                                <td class="text-center border">-</td>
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
                                <th class="text-center border">Sub Type</th>
                                <th class="text-center border">Responses</th>
                                <th class="text-center border">NPS</th>
                                <th class="text-center border">PRO</th>
                                <th class="text-center border">PAS</th>
                                <th class="text-center border">DET</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center border fw-bold" onclick="toggleElement('sasBreakdown')"
                                    style="text-decoration: underline; cursor: pointer;">Ease & speed of registration
                                </td>
                                <td class="text-center border">5</td>
                                <td class="text-center border">60</td>
                                <td class="text-center border">80%</td>
                                <td class="text-center border">-</td>
                                <td class="text-center border">20%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">Communication for lead generation</td>
                                <td class="text-center border">2</td>
                                <td class="text-center border">0</td>
                                <td class="text-center border">50%</td>
                                <td class="text-center border">-</td>
                                <td class="text-center border">50%</td>
                            </tr>
                            <tr>
                                <td class="text-center border">Serviceable area</td>
                                <td class="text-center border">1</td>
                                <td class="text-center border">-100</td>
                                <td class="text-center border">0%</td>
                                <td class="text-center border">-</td>
                                <td class="text-center border">100%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="sasBreakdown" class="cardBox mb-3" style="display:none;">
                <div class="table-responsive tableDiv h-100">
                    <div class="row m-0">
                        <div class="col-md-6">
                            <h6 class="text-center border">SAS Agent</h6>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center border">Name</th>
                                        <th class="text-center border">Responses</th>
                                        <th class="text-center border">NPS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center border">SAS32</td>
                                        <td class="text-center border">3</td>
                                        <td class="text-center border">33</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">SAS14</td>
                                        <td class="text-center border">1</td>
                                        <td class="text-center border">100</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">SAS23</td>
                                        <td class="text-center border">1</td>
                                        <td class="text-center border">100</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-center border">Service Partner</h6>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center border">Name</th>
                                        <th class="text-center border">Responses</th>
                                        <th class="text-center border">NPS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center border">SP23</td>
                                        <td class="text-center border">3</td>
                                        <td class="text-center border">33</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">SP7</td>
                                        <td class="text-center border">1</td>
                                        <td class="text-center border">100</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center border">SP11</td>
                                        <td class="text-center border">1</td>
                                        <td class="text-center border">100</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3 border-0 p-2">
                <div class="alert alert-info mt-4" role="alert">
                    Drill down will give you further breakup of data and issues within attributes (starting from zonal level till last mile)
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
