<div class="container">
    @livewire('survey.survey-sidebar')

    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')


        <style>
            .sentiment-bar {
                display: flex;
                height: 10px;
                border-radius: 6px;
                overflow: hidden;
                cursor: pointer;
                margin-top: 6px;
                background: #eee;
            }

            .sentiment-positive {
                background: #28a745;
            }

            .sentiment-neutral {
                background: #ffc107;
            }

            .sentiment-negative {
                background: #dc3545;
            }

            .sentiment-bar div {
                transition: 0.2s;
            }

            .sentiment-bar div:hover {
                filter: brightness(1.1);
            }
        </style>


        <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
            <div>
                <h2 class="fs-5 mb-0">Benchmark Comparison</h2>
                <p class="mb-0 text-muted small">Manage and monitor benchmark comparison.</p>
            </div>

            <div class="toggleGroup  d-flex align-items-center gap-2 ">
                <button type="button" wire:click="showCreateDashboard"
                    class="btn {{ $isShowBenchmarkDashboard == 0 ? 'active' : '' }}">
                    Create Dashboard
                </button>

                <button type="button" wire:click="showBenchmarkDashboard"
                    class="btn {{ $isShowBenchmarkDashboard == 1 ? 'active' : '' }}">
                    Benchmark Dashboard
                </button>
            </div>

        </div>

        <main>
            @if (!$isShowBenchmarkDashboard)
                <div class="cardBox mb-3">
                    @if (session()->has('success'))
                        <div class="alert alert-success d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif
                    <form class="surveyForm" wire:submit.prevent="saveBenchmark">

                        {{-- MAIN COMPANY --}}
                        <div class="mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Compare Company</h5>
                                <span class="badge-blue">
                                    Primary
                                </span>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Company Name</label>
                                    <input type="text" class="form-control" placeholder="Enter company name"
                                        wire:model.defer="mainCompany.name">
                                    @error('mainCompany.name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Parameters / Categories</label>

                                    <div class="row">
                                        @foreach ($mainCompany['parameters'] as $index => $param)
                                            <div class="col-md-6 mb-3">
                                                <div class="input-group flex-nowrap">
                                                    <input type="text" class="form-control"
                                                        placeholder="Satisfied with service, Customer Support, etc..."
                                                        wire:model.defer="mainCompany.parameters.{{ $index }}">

                                                    @if ($index)
                                                        <button type="button" class="btn btn-outline-danger fs-8"
                                                            wire:click="removeParameter({{ $index }})">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    @endif
                                                </div>

                                                @error("mainCompany.parameters.$index")
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        @endforeach
                                        <div class="col-md-6">
                                            <button type="button" class="btn btn-outline-primary mt-2 fs-8"
                                                wire:click="addParameter">
                                                <i class="bi bi-plus-circle"></i> Add Parameter
                                            </button>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>

                        <hr class="my-4">

                        {{-- COMPARISON COMPANIES --}}
                        <div class="mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Comparison With</h5>

                                <button type="button" class="btn btn-sm btn-primary fs-8 py-2 px-3"
                                    wire:click="addCompany">
                                    <i class="bi bi-plus-circle"></i> &nbsp; Add Competitor Company
                                </button>
                            </div>

                            <div class="row px-md-1">
                                @foreach ($compareCompanies as $companyIndex => $company)
                                    <div class="col-md-6 px-md-2 mb-3">
                                        <div class="companyBox h-100">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                @php
                                                    $logoClasses = ['logo-orange', 'logo-green', 'logo-purple'];
                                                    $logoClass = $logoClasses[$companyIndex % count($logoClasses)];

                                                    $companyShortName = !empty($company['name'])
                                                        ? strtoupper(substr($company['name'], 0, 2))
                                                        : 'CO';
                                                @endphp

                                                <h6 class="fs-7 fw-semibold mb-0 d-flex align-items-center gap-2">

                                                    <div class="comparison-logo {{ $logoClass }}">

                                                        {{ $companyShortName }}

                                                    </div>

                                                    <span>
                                                        {{ $company['name'] ?: ' Competitor Company ' . ($companyIndex + 1) }}
                                                    </span>

                                                </h6>

                                                @if ($companyIndex)
                                                    <button type="button" class="removeBtn text-red"
                                                        wire:click="removeCompany({{ $companyIndex }})">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </button>
                                                @endif
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Company Name</label>
                                                <input type="text" class="form-control"
                                                    placeholder="Enter company name"
                                                    wire:model.defer="compareCompanies.{{ $companyIndex }}.name">

                                                @error("compareCompanies.$companyIndex.name")
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <label class="form-label">Company URLs</label>
                                            <div class="d-flex flex-column gap-2">
                                                @foreach ($company['urls'] as $urlIndex => $url)
                                                    <input type="text" class="form-control"
                                                        placeholder="https://example.com/reviews"
                                                        wire:model.defer="compareCompanies.{{ $companyIndex }}.urls.{{ $urlIndex }}">

                                                    {{-- <button type="button" class="btn btn-outline-danger"
                                                                    wire:click="removeCompanyUrl({{ $companyIndex }}, {{ $urlIndex }})">
                                                                    <i class="bi bi-trash"></i>
                                                                </button> --}}

                                                    @error("compareCompanies.$companyIndex.urls.$urlIndex")
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                @endforeach
                                            </div>
                                            {{-- <button type="button"
                                                    class="btn btn-sm btn-outline-secondary mt-2"
                                                    wire:click="addCompanyUrl({{ $companyIndex }})">
                                                    <i class="bi bi-plus-circle"></i> Add URL
                                                </button> --}}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn orangeBtn px-4 py-2">
                                <i class="bi bi-save me-1"></i> Save Benchmark
                            </button>
                        </div>

                    </form>
                </div>
            @else
                <!-- SUMMARY -->
                @foreach ($benchmarkData as $benchmarkId => $benchmark)
                    <div class="cardBox mb-3">
                        @php
                            $companySummary = $benchmark['companySummary'];
                            $companyKeywordsSummary = $benchmark['companyKeywordsSummary'];
                            $benchmarkSummary = $benchmark['benchmarkSummary'];
                            $companyNames = $benchmark['companyNames'];
                        @endphp

                        {{-- COMPANY SUMMARY --}}
                        @if (!empty($companySummary))
                            <h5 class="mb-3 fs-4 fw-bold text-capitalize mb-3">
                                {{ $benchmarkId }}
                            </h5>
                            <div class="mb-5">
                                <h5 class="mb-3 fs-7 fw-semibold text-capitalize">
                                    Company Wise Sentiment Score
                                </h5>


                                <div class="table-responsive tableDiv">
                                    <table class="table align-middle mb-0">

                                        <thead>
                                            <tr>
                                                <th>Company</th>
                                                <th>Total Reviews</th>
                                                <th>Positive %</th>
                                                <th>Negative %</th>
                                                <th>Sentiment Score</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach ($companySummary as $company => $data)
                                                <tr>

                                                    <td class="text-black">

                                                        {{ $company }}

                                                        @if (isset($mainCompany) && $mainCompany == $company)
                                                            <span class="badge bg-primary ms-2">
                                                                Main
                                                            </span>
                                                        @endif

                                                    </td>

                                                    <td>
                                                        {{ $data['total'] }}
                                                    </td>

                                                    <td>
                                                        <span class="text-success">
                                                            {{ $data['positive_percent'] }}%
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <span class="text-danger">
                                                            {{ $data['negative_percent'] }}%
                                                        </span>
                                                    </td>

                                                    <td>

                                                        <span
                                                            class="fw-bold
                                                @if ($data['sentiment_score'] > 0) text-success
                                                @elseif($data['sentiment_score'] < 0)
                                                    text-danger
                                                @else
                                                    text-secondary @endif">

                                                            {{ $data['sentiment_score'] }}

                                                        </span>

                                                    </td>

                                                </tr>
                                            @endforeach

                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        @endif

                        {{-- COMPANY KEYWORDS --}}
                        @if (!empty($companyKeywordsSummary))
                            <div class=" mb-5">
                                <h5 class="mb-3 fs-7 fw-semibold text-capitalize">
                                    Company Wise Keywords Summary
                                </h5>
                                <div class="table-responsive tableDiv">

                                    <table class="table align-middle mb-0">

                                        <thead class="table-light">

                                            <tr>
                                                <th>Company</th>
                                                <th>Positive Keywords</th>
                                                <th>Negative Keywords</th>
                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach ($companyKeywordsSummary as $company => $sentiments)
                                                <tr>

                                                    <td class="text-black">

                                                        {{ $company }}

                                                        @if (isset($mainCompany) && $mainCompany == $company)
                                                            <span class="badge bg-primary ms-2">
                                                                Main
                                                            </span>
                                                        @endif

                                                    </td>

                                                    <td>
                                                        <div class="d-flex flex-wrap gap-1">

                                                            @forelse($sentiments['positive'] as $kw => $count)
                                                                {{-- <span class="badge-resolved">

                                                                    {{ $kw }}
                                                                    ({{ $count }})
                                                                </span> --}}
                                                                <span class="badge-resolved" style="cursor:pointer;"
                                                                    wire:click="showKeywordReviews(
        '{{ $benchmarkId }}',
        '{{ addslashes($company) }}',
        '{{ 'positive' }}',
        '{{ addslashes($kw) }}'
    )">

                                                                    {{ $kw }} ({{ $count }})
                                                                </span>

                                                            @empty

                                                                <small class="text-muted">
                                                                    No data
                                                                </small>
                                                            @endforelse

                                                        </div>
                                                    </td>


                                                    <td>
                                                        <div class="d-flex flex-wrap gap-1">

                                                            @forelse($sentiments['negative'] as $kw => $count)
                                                                {{-- <span class="badge-urgent">

                                                                    {{ $kw }}
                                                                    ({{ $count }})
                                                                </span> --}}

                                                                <span class="badge-urgent" style="cursor:pointer;"
                                                                    wire:click="showKeywordReviews(
        '{{ $benchmarkId }}',
        '{{ addslashes($company) }}',
        'negative',
        '{{ addslashes($kw) }}'
    )">

                                                                    {{ $kw }} ({{ $count }})
                                                                </span>

                                                            @empty

                                                                <small class="text-muted">
                                                                    No data
                                                                </small>
                                                            @endforelse

                                                        </div>
                                                    </td>

                                                </tr>
                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>
                            </div>
                        @endif

                        {{-- PARAMETER TABLE --}}

                        <div class="mb-3">
                            <h5 class="mb-0 fs-7 fw-semibold text-capitalize">
                                Company Wise Sentiment Score
                            </h5>
                            <small class="text-muted">
                                Overall performance comparison across companies
                            </small>
                        </div>

                        <div class="table-responsive tableDiv">
                            <table class="table align-middle">

                                <thead>

                                    <tr>

                                        <th>
                                            Benchmark Parameters
                                        </th>

                                        @foreach ($companyNames as $company)
                                            <th>
                                                {{ $company }}
                                            </th>
                                        @endforeach

                                    </tr>

                                </thead>


                                <tbody>

                                    @foreach ($benchmarkSummary as $parameter => $companies)
                                        <tr>

                                            <td class="parameter-name text-black">
                                                {{ $parameter }}
                                            </td>


                                            @foreach ($companyNames as $company)
                                                @php

                                                    $stats = $companies[$company] ?? [
                                                        'total' => 0,
                                                        'positive' => 0,
                                                        'neutral' => 0,
                                                        'negative' => 0,
                                                    ];

                                                @endphp


                                                <td>

                                                    <div class="review-text">
                                                        {{ $stats['total'] }}
                                                        total reviews
                                                    </div>

                                                    <div class="sentiment-bar">

                                                        <div class="sentiment-positive"
                                                            style="width:{{ $stats['positive_percent'] }}%"
                                                            title="Positive Reviews: {{ $stats['positive_count'] }}">
                                                        </div>

                                                        <div class="sentiment-neutral"
                                                            style="width:{{ $stats['neutral_percent'] }}%"
                                                            title="Neutral Reviews: {{ $stats['neutral_count'] }}">
                                                        </div>

                                                        <div class="sentiment-negative"
                                                            style="width:{{ $stats['negative_percent'] }}%"
                                                            title="Negative Reviews: {{ $stats['negative_count'] }}">
                                                        </div>

                                                    </div>


                                                    <div class="sentiment-stats">

                                                        <span>
                                                            <span class="dot dot-green"></span>
                                                            {{ $stats['positive_percent'] }}%
                                                        </span>

                                                        <span>
                                                            <span class="dot dot-yellow"></span>
                                                            {{ $stats['neutral_percent'] }}%
                                                        </span>

                                                        <span>
                                                            <span class="dot dot-red"></span>
                                                            {{ $stats['negative_percent'] }}%
                                                        </span>

                                                    </div>

                                                </td>
                                            @endforeach

                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>
                        </div>
                    </div>
                @endforeach


            @endif

            <!-- Keyword Reviews  Modal -->
            <div wire:ignore.self class="modal fade" id="keywordReviewsModal" tabindex="-1"
                aria-labelledby="keywordReviewsModalLabel" aria-hidden="true">

                <div class="modal-dialog modal-lg">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="keywordReviewsModalLabel">
                                Keyword Reviews
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal">
                            </button>
                        </div>

                        <div class="modal-body">

                            <table class="table align-middle">

                                <thead>

                                    <tr>
                                        <th>Company</th>
                                        <th>Review</th>
                                        <th>Date</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse($keywordReviews as $review)
                                        <tr>

                                            <td>
                                                {{ $review['company_name'] }}
                                            </td>

                                            <td style="max-width:500px">
                                                {{ $review['review_text'] }}
                                            </td>
                                            <td>
                                                {{ $review['review_date'] }}
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="4" class="text-center text-muted">
                                                No reviews found
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="btn btn-secondary" wire:click="closeKeywordReviews">

                                Close

                            </button>

                        </div>

                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    document.addEventListener('livewire:init', () => {

        const modalElement =
            document.getElementById('keywordReviewsModal');

        const modal =
            new bootstrap.Modal(modalElement);

        Livewire.on('open-keyword-reviews-modal', () => {
            modal.show();
        });

        Livewire.on('close-keyword-reviews-modal', () => {
            modal.hide();
        });

    });
</script>
