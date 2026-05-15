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
                <div class="">

                    @if ($benchmarks->count() > 0)

                        @foreach ($benchmarks as $benchmark)
                            {{-- <div class="cardBox benchmark-card mb-3">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="company-main">
                                        <div class="company-logo">
                                            AF
                                        </div>
                                        <div>
                                            <h5 class="fs-6 fw-semibold text-capitalize mb-0">
                                                {{ $benchmark->main_company_name }}
                                            </h5>
                                            <small>
                                                Created on {{ $benchmark->created_at->format('d M Y') }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="benchmark-badge">
                                        Benchmark #{{ $benchmark->id }}
                                    </div>
                                </div>
                                <div class="fs-8 mb-2">
                                    Parameters
                                </div>
                                <div class="parameter-tags">
                                    @foreach ($benchmark->parameters as $param)
                                        @php
                                            $colors = ['badge-resolved', 'badge-blue', 'badge-red', 'badge-secondary'];
                                        @endphp

                                        <span class="custom-tag {{ $colors[$loop->index % 4] }}">
                                            ✓ {{ $param->parameter_name }}
                                        </span>
                                    @endforeach
                                </div>

                                <div class="fs-8 mb-2">
                                    Comparison With
                                </div>

                                @foreach ($benchmark->companies as $company)
                                    @php
                                        $firstUrl = $company->urls->first();
                                    @endphp

                                    <a href="{{ $firstUrl?->url }}" target="_blank"
                                        class="text-decoration-none d-block">

                                        <div class="comparison-card">
                                            <div class="comparison-flex">

                                                <div class="comparison-company">

                                                    <div
                                                        class="comparison-logo
                        @if ($loop->index == 0) logo-orange
                        @elseif($loop->index == 1) logo-green
                        @else logo-purple @endif">

                                                        {{ strtoupper(substr($company->company_name, 0, 2)) }}

                                                    </div>

                                                    <div>

                                                        <h6 class="fs-7 fw-medium text-dark mb-1">
                                                            {{ $company->company_name }}d
                                                        </h6>

                                                        @foreach ($company->urls as $url)
                                                            <span class="d-block small text-primary">
                                                                {{ $url->url }}
                                                            </span>
                                                        @endforeach

                                                    </div>

                                                </div>

                                                <div class="comparison-arrow">
                                                    →
                                                </div>

                                            </div>

                                        </div>

                                    </a>
                                @endforeach

                            </div> --}}
                            <!-- SUMMARY -->
                            <div class="cardBox  mb-3">
                                <h5 class="fs-6 fw-semibold text-capitalize mb-3">
                                    Benchmark Comparison Summary
                                </h5>
                                <div class="table-responsive tableDiv">
                                    <table class="table align-middle">
                                        <thead>
                                            <tr>
                                                <th>Parameter</th>
                                                <th>Aavas Finance</th>
                                                <th>Home First Finance</th>
                                                <th>Aptus Value Housing</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="parameter-name">
                                                    Satisfied with service
                                                </td>
                                                <td>
                                                    <div class="review-text">
                                                        <div class="d-flex align-items-center gap-1">
                                                            100 total reviews
                                                        </div>
                                                    </div>
                                                    <div class="sentiment-bar">
                                                        <div class="sentiment-positive" style="width:82%"></div>
                                                        <div class="sentiment-neutral" style="width:12%"></div>
                                                        <div class="sentiment-negative" style="width:6%"></div>
                                                    </div>
                                                    <div class="sentiment-stats">
                                                        <span><span class="dot dot-green"></span>82%</span>
                                                        <span><span class="dot dot-yellow"></span>12%</span>
                                                        <span><span class="dot dot-red"></span>6%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="review-text">
                                                        100 total reviews
                                                    </div>
                                                    <div class="sentiment-bar">
                                                        <div class="sentiment-positive" style="width:61%"></div>
                                                        <div class="sentiment-neutral" style="width:23%"></div>
                                                        <div class="sentiment-negative" style="width:16%"></div>
                                                    </div>
                                                    <div class="sentiment-stats">
                                                        <span><span class="dot dot-green"></span>61%</span>
                                                        <span><span class="dot dot-yellow"></span>23%</span>
                                                        <span><span class="dot dot-red"></span>16%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="review-text">
                                                        100 total reviews
                                                    </div>
                                                    <div class="sentiment-bar">
                                                        <div class="sentiment-positive" style="width:59%"></div>
                                                        <div class="sentiment-neutral" style="width:23%"></div>
                                                        <div class="sentiment-negative" style="width:18%"></div>
                                                    </div>
                                                    <div class="sentiment-stats">
                                                        <span><span class="dot dot-green"></span>59%</span>
                                                        <span><span class="dot dot-yellow"></span>23%</span>
                                                        <span><span class="dot dot-red"></span>18%</span>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="parameter-name">
                                                    Good product Knowledge
                                                </td>
                                                <td>
                                                    <div class="review-text">
                                                        100 total reviews
                                                    </div>
                                                    <div class="sentiment-bar">
                                                        <div class="sentiment-positive" style="width:73%"></div>
                                                        <div class="sentiment-neutral" style="width:20%"></div>
                                                        <div class="sentiment-negative" style="width:7%"></div>
                                                    </div>
                                                    <div class="sentiment-stats">
                                                        <span><span class="dot dot-green"></span>73%</span>
                                                        <span><span class="dot dot-yellow"></span>20%</span>
                                                        <span><span class="dot dot-red"></span>7%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="review-text">
                                                        100 total reviews
                                                    </div>
                                                    <div class="sentiment-bar">
                                                        <div class="sentiment-positive" style="width:57%"></div>
                                                        <div class="sentiment-neutral" style="width:24%"></div>
                                                        <div class="sentiment-negative" style="width:19%"></div>
                                                    </div>
                                                    <div class="sentiment-stats">
                                                        <span><span class="dot dot-green"></span>57%</span>
                                                        <span><span class="dot dot-yellow"></span>24%</span>
                                                        <span><span class="dot dot-red"></span>19%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="review-text">
                                                        100 total reviews
                                                    </div>
                                                    <div class="sentiment-bar">
                                                        <div class="sentiment-positive" style="width:71%"></div>
                                                        <div class="sentiment-neutral" style="width:21%"></div>
                                                        <div class="sentiment-negative" style="width:8%"></div>
                                                    </div>
                                                    <div class="sentiment-stats">
                                                        <span><span class="dot dot-green"></span>71%</span>
                                                        <span><span class="dot dot-yellow"></span>21%</span>
                                                        <span><span class="dot dot-red"></span>8%</span>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="parameter-name">
                                                    Good Behavior
                                                </td>
                                                <td>
                                                    <div class="review-text">
                                                        100 total reviews
                                                    </div>
                                                    <div class="sentiment-bar">
                                                        <div class="sentiment-positive" style="width:85%"></div>
                                                        <div class="sentiment-neutral" style="width:10%"></div>
                                                        <div class="sentiment-negative" style="width:5%"></div>
                                                    </div>
                                                    <div class="sentiment-stats">
                                                        <span><span class="dot dot-green"></span>85%</span>
                                                        <span><span class="dot dot-yellow"></span>10%</span>
                                                        <span><span class="dot dot-red"></span>5%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="review-text">
                                                        100 total reviews
                                                    </div>
                                                    <div class="sentiment-bar">
                                                        <div class="sentiment-positive" style="width:77%"></div>
                                                        <div class="sentiment-neutral" style="width:14%"></div>
                                                        <div class="sentiment-negative" style="width:9%"></div>
                                                    </div>
                                                    <div class="sentiment-stats">
                                                        <span><span class="dot dot-green"></span>77%</span>
                                                        <span><span class="dot dot-yellow"></span>14%</span>
                                                        <span><span class="dot dot-red"></span>9%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="review-text">
                                                        100 total reviews
                                                    </div>
                                                    <div class="sentiment-bar">
                                                        <div class="sentiment-positive" style="width:63%"></div>
                                                        <div class="sentiment-neutral" style="width:25%"></div>
                                                        <div class="sentiment-negative" style="width:12%"></div>
                                                    </div>
                                                    <div class="sentiment-stats">
                                                        <span><span class="dot dot-green"></span>63%</span>
                                                        <span><span class="dot dot-yellow"></span>25%</span>
                                                        <span><span class="dot dot-red"></span>12%</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="score-key sentiment-stats text d-flex justify-content-end gap-3">
                                    <span>
                                        <span class="dot dot-green"></span>
                                        Positive
                                    </span>
                                    <span>
                                        <span class="dot dot-yellow"></span>
                                        Neutral
                                    </span>
                                    <span>
                                        <span class="dot dot-red"></span>
                                        Negative
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="cardBox text-center py-5 mb-3">

                            <i class="bi bi-exclamation-circle text-muted fs-1"></i>

                            <h5 class="mt-2">
                                No Benchmarks Found
                            </h5>

                            <p class="text-muted mb-0">
                                Create a benchmark dashboard first.
                            </p>

                        </div>

                    @endif

                </div>
            @endif
        </main>
    </div>
</div>
