<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Existing Workflow Rules</h5>
            <div class="table-responsive align-middle tableDivBox">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Survey</th>
                            <th>Category</th>
                            <th>Rule Type</th>
                            <th>Reply Only</th>
                            <th>Priority</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>CSAT</td>
                            <td>Billing & Payments</td>
                            <td>Priority Based</td>
                            <td><span class="badge-resolved">Yes</span></td>
                            <td><span class="badge-progress">Medium</span></td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="" class="">
                                                <i class="far fa-edit me-1"></i> Edit
                                            </a>
                                        </li>
                                        <li><a href="" class="">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>NPS</td>
                            <td>Technical Support</td>
                            <td>Incident Count</td>
                            <td><span class="badge-urgent">No</span></td>
                            <td><span class="badge-urgent">High</span></td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="" class="">
                                                <i class="far fa-edit me-1"></i> Edit
                                            </a>
                                        </li>
                                        <li><a href="" class="">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>CES</td>
                            <td>Product Features</td>
                            <td>Priority Based</td>
                            <td><span class="badge-urgent">No</span></td>
                            <td><span class="badge-resolved">Low</span></td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="" class="">
                                                <i class="far fa-edit me-1"></i> Edit
                                            </a>
                                        </li>
                                        <li><a href="" class="">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>CSAT</td>
                            <td>Account Management</td>
                            <td>Priority Based</td>
                            <td><span class="badge-resolved">Yes</span></td>
                            <td><span class="badge-resolved">Low</span></td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="" class="">
                                                <i class="far fa-edit me-1"></i> Edit
                                            </a>
                                        </li>
                                        <li><a href="" class="">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>


</div>
