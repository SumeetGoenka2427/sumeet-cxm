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
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold">Campaign / Surveys</h4>
            </div>

            <!-- SUMMARY CARDS -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card p-3 shadow-sm">
                        <p class="mb-1 text-muted">Total Triggered</p>
                        <h4 class="fw-bold">48,245</h4>
                        <span class="text-success small">+12.5%</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-3 shadow-sm">
                        <p class="mb-1 text-muted">Average Response Rate</p>
                        <h4 class="fw-bold">24.8%</h4>
                        <span class="text-success small">+4.2%</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-3 shadow-sm">
                        <p class="mb-1 text-muted">Total Received</p>
                        <h4 class="fw-bold">142</h4>
                        <span class="text-danger small">-8.1%</span>
                    </div>
                </div>
            </div>

            <!-- ACTIVE CAMPAIGNS -->
            <div class="card shadow-sm">
                <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                    <h6 class="fw-semibold mb-0">Active Campaigns</h6>
                    <button class="btn btn-sm btn-outline-primary">Export CSV</button>
                </div>

                <div class="table-responsive tableDiv2">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Campaign Name</th>
                                <th>Survey Name</th>
                                <th>Total Triggered</th>
                                <th>Total Response</th>
                                <th>Response Rate</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($campaigns as $camp)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $camp->campaign_name }}
                                    </td>

                                    <td>{{ $camp->survey_name ?? '--' }}</td>

                                    <td>{{ number_format($camp->total_triggered) }}</td>

                                    <td>{{ number_format($camp->total_response) }}</td>

                                    <td>
                                        <span class="badge bg-success">
                                            {{ $camp->response_rate }}%
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ route('survey.analytics', $camp->id) }}"
                                            class="btn btn-sm btn-light">
                                            Analysis
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">
                                        No campaigns found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
