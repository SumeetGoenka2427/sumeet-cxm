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
                <h2 class="fs-5 mb-1 fw-bold">Benchmark Comparison</h2>
                <p class="mb-0 text-muted small">Manage and monitor benchmark comparison.</p>
            </div>

            <div class="tp-toggle">
                <button type="button" wire:click="showCreateDashboard"
                    class="{{ $isShowBenchmarkDashboard == 0 ? 'active' : '' }}">
                    Create Dashboard
                </button>

                <button type="button" wire:click="showBenchmarkDashboard"
                    class="{{ $isShowBenchmarkDashboard == 1 ? 'active' : '' }}">
                    Benchmark Dashboard
                </button>
            </div>

        </div>

        <main>
            @if (!$isShowBenchmarkDashboard)
                <div class="card shadow-sm border-0 rounded-3 mb-3">
                    <div class="card-body p-4">

                        @if (session()->has('success'))
                            <div class="alert alert-success d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        <form wire:submit.prevent="saveBenchmark">

                            {{-- MAIN COMPANY --}}
                            <div class="mb-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h5 class="fw-bold mb-0">Compare Company</h5>
                                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                                        Primary
                                    </span>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Company Name</label>
                                        <input type="text" class="form-control" placeholder="Enter company name"
                                            wire:model.defer="mainCompany.name">
                                        @error('mainCompany.name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Parameters / Categories</label>

                                        <div class="d-flex flex-column gap-2">
                                            @foreach ($mainCompany['parameters'] as $index => $param)
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light">
                                                        <i class="bi bi-tag"></i>
                                                    </span>

                                                    <input type="text" class="form-control"
                                                        placeholder="Satisfied with service, Customer Support, etc..."
                                                        wire:model.defer="mainCompany.parameters.{{ $index }}">

                                                    @if ($index)
                                                        <button type="button" class="btn btn-outline-danger"
                                                            wire:click="removeParameter({{ $index }})">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    @endif
                                                </div>

                                                @error("mainCompany.parameters.$index")
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            @endforeach
                                        </div>

                                        <button type="button" class="btn btn-sm btn-outline-primary mt-2"
                                            wire:click="addParameter">
                                            <i class="bi bi-plus-circle"></i> Add Parameter
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            {{-- COMPARISON COMPANIES --}}
                            <div class="mb-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h5 class="fw-bold mb-0">Comparison With</h5>

                                    <button type="button" class="btn btn-sm btn-primary" wire:click="addCompany">
                                        <i class="bi bi-plus-circle"></i> &nbsp; Add Company
                                    </button>
                                </div>

                                <div class="row g-3">
                                    @foreach ($compareCompanies as $companyIndex => $company)
                                        <div class="col-md-12">
                                            <div class="card border-0 shadow-sm rounded-3 h-100">
                                                <div class="card-body p-3">

                                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                                        <h6 class="fw-bold mb-0">
                                                            <i class="bi bi-building"></i>
                                                            Company {{ $companyIndex + 1 }}
                                                        </h6>

                                                        @if ($companyIndex)
                                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                                wire:click="removeCompany({{ $companyIndex }})">
                                                                <i class="bi bi-x-circle"></i>
                                                            </button>
                                                        @endif
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Company Name</label>
                                                        <input type="text" class="form-control"
                                                            placeholder="Enter company name"
                                                            wire:model.defer="compareCompanies.{{ $companyIndex }}.name">

                                                        @error("compareCompanies.$companyIndex.name")
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <label class="form-label fw-semibold">Company URLs</label>

                                                    <div class="d-flex flex-column gap-2">
                                                        @foreach ($company['urls'] as $urlIndex => $url)
                                                            <div class="input-group">
                                                                <span class="input-group-text bg-light">
                                                                    <i class="bi bi-link-45deg"></i>
                                                                </span>

                                                                <input type="text" class="form-control"
                                                                    placeholder="https://example.com/reviews"
                                                                    wire:model.defer="compareCompanies.{{ $companyIndex }}.urls.{{ $urlIndex }}">

                                                                {{-- <button type="button" class="btn btn-outline-danger"
                                                                    wire:click="removeCompanyUrl({{ $companyIndex }}, {{ $urlIndex }})">
                                                                    <i class="bi bi-trash"></i>
                                                                </button> --}}
                                                            </div>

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
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-success px-4 py-2">
                                    <i class="bi bi-save"></i> Save Benchmark
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            @else
                <div class="card shadow-sm border-0 rounded-3 mb-3">
                    <div class="card-body p-4">

                        @if ($benchmarks->count() > 0)
                            @foreach ($benchmarks as $benchmark)
                                <div class="border rounded p-3 mb-3 bg-light">

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h5 class="fw-bold mb-0">
                                            <i class="bi bi-building"></i>
                                            {{ $benchmark->main_company_name }}
                                        </h5>

                                        <span class="badge bg-primary">
                                            Benchmark #{{ $benchmark->id }}
                                        </span>
                                    </div>

                                    <p class="mb-2 text-muted small">
                                        Created On: {{ $benchmark->created_at->format('d M Y') }}
                                    </p>

                                    {{-- PARAMETERS --}}
                                    <div class="mb-3">
                                        <h6 class="fw-semibold mb-2">Parameters</h6>
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach ($benchmark->parameters as $param)
                                                <span class="badge bg-secondary">
                                                    {{ $param->parameter_name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>

                                    {{-- COMPARISON COMPANIES --}}
                                    <div>
                                        <h6 class="fw-semibold mb-2">Comparison With</h6>

                                        @foreach ($benchmark->companies as $company)
                                            <div class="border rounded p-2 mb-2 bg-white">
                                                <h6 class="mb-1 fw-bold text-dark">
                                                    <i class="bi bi-building-check"></i>
                                                    {{ $company->company_name }}
                                                </h6>

                                                <ul class="mb-0 ps-3">
                                                    @foreach ($company->urls as $url)
                                                        <li>
                                                            <a href="{{ $url->url }}" target="_blank"
                                                                class="text-primary">
                                                                {{ $url->url }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endforeach
                                    </div>

                                </div>


                                {{-- STATIC SCRAP DATA (DEMO FOR AAVAS FINANCE) --}}
                                <div class="mt-4">
                                    {{-- PARAMETER SUMMARY --}}
                                    <div class="mt-3">
                                        <h6 class="fw-semibold mb-2">Parameter Summary</h6>

                                        <table class="table table-sm table-bordered align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Parameter</th>
                                                    <th>Aavas Finance</th>
                                                    <th>Home First Finance</th>
                                                    <th>Aptus Value Housing Finance</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                {{-- ===================== ROW 1 ===================== --}}
                                                <tr>
                                                    <td>Satisfied with service</td>

                                                    {{-- AAVAS --}}
                                                    <td>
                                                        <div class="small text-muted">Total Reviews - 100</div>

                                                        <div class="sentiment-bar">
                                                            <div class="sentiment-positive" style="width:82%"
                                                                title="Positive: 28 (82%)"></div>
                                                            <div class="sentiment-neutral" style="width:12%"
                                                                title="Neutral: 4 (12%)"></div>
                                                            <div class="sentiment-negative" style="width:6%"
                                                                title="Negative: 2 (6%)"></div>
                                                        </div>
                                                    </td>

                                                    {{-- HOME FIRST --}}
                                                    <td>
                                                        <div class="small text-muted">Total Reviews - 100</div>

                                                        <div class="sentiment-bar">
                                                            <div class="sentiment-positive" style="width:61%"
                                                                title="Positive: 16 (61%)"></div>
                                                            <div class="sentiment-neutral" style="width:23%"
                                                                title="Neutral: 6 (23%)"></div>
                                                            <div class="sentiment-negative" style="width:16%"
                                                                title="Negative: 4 (16%)"></div>
                                                        </div>
                                                    </td>

                                                    {{-- APTUS --}}
                                                    <td>
                                                        <div class="small text-muted">Total Reviews - 100</div>

                                                        <div class="sentiment-bar">
                                                            <div class="sentiment-positive" style="width:59%"
                                                                title="Positive: 13 (59%)"></div>
                                                            <div class="sentiment-neutral" style="width:23%"
                                                                title="Neutral: 5 (23%)"></div>
                                                            <div class="sentiment-negative" style="width:18%"
                                                                title="Negative: 4 (18%)"></div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                {{-- ===================== ROW 2 ===================== --}}
                                                <tr>
                                                    <td>Good product Knowledge</td>

                                                    <td>
                                                        <div class="small text-muted">Total Reviews - 100</div>

                                                        <div class="sentiment-bar">
                                                            <div class="sentiment-positive" style="width:73%"
                                                                title="Positive: 22 (73%)"></div>
                                                            <div class="sentiment-neutral" style="width:20%"
                                                                title="Neutral: 6 (20%)"></div>
                                                            <div class="sentiment-negative" style="width:7%"
                                                                title="Negative: 2 (7%)"></div>
                                                        </div>
                                                    </td>

                                                    <td>
                                                        <div class="small text-muted">Total Reviews - 100</div>

                                                        <div class="sentiment-bar">
                                                            <div class="sentiment-positive" style="width:57%"
                                                                title="Positive: 12 (57%)"></div>
                                                            <div class="sentiment-neutral" style="width:24%"
                                                                title="Neutral: 5 (24%)"></div>
                                                            <div class="sentiment-negative" style="width:19%"
                                                                title="Negative: 4 (19%)"></div>
                                                        </div>
                                                    </td>

                                                    <td>
                                                        <div class="small text-muted">Total Reviews - 100</div>

                                                        <div class="sentiment-bar">
                                                            <div class="sentiment-positive" style="width:71%"
                                                                title="Positive: 20 (71%)"></div>
                                                            <div class="sentiment-neutral" style="width:21%"
                                                                title="Neutral: 6 (21%)"></div>
                                                            <div class="sentiment-negative" style="width:8%"
                                                                title="Negative: 2 (8%)"></div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                {{-- ===================== ROW 3 ===================== --}}
                                                <tr>
                                                    <td>Good Behavior</td>

                                                    <td>
                                                        <div class="small text-muted">Total Reviews - 100</div>

                                                        <div class="sentiment-bar">
                                                            <div class="sentiment-positive" style="width:85%"
                                                                title="Positive: 34 (85%)"></div>
                                                            <div class="sentiment-neutral" style="width:10%"
                                                                title="Neutral: 4 (10%)"></div>
                                                            <div class="sentiment-negative" style="width:5%"
                                                                title="Negative: 2 (5%)"></div>
                                                        </div>
                                                    </td>

                                                    <td>
                                                        <div class="small text-muted">Total Reviews - 100</div>

                                                        <div class="sentiment-bar">
                                                            <div class="sentiment-positive" style="width:77%"
                                                                title="Positive: 27 (77%)"></div>
                                                            <div class="sentiment-neutral" style="width:14%"
                                                                title="Neutral: 5 (14%)"></div>
                                                            <div class="sentiment-negative" style="width:9%"
                                                                title="Negative: 3 (9%)"></div>
                                                        </div>
                                                    </td>

                                                    <td>
                                                        <div class="small text-muted">Total Reviews - 100</div>

                                                        <div class="sentiment-bar">
                                                            <div class="sentiment-positive" style="width:63%"
                                                                title="Positive: 15 (63%)"></div>
                                                            <div class="sentiment-neutral" style="width:25%"
                                                                title="Neutral: 6 (25%)"></div>
                                                            <div class="sentiment-negative" style="width:12%"
                                                                title="Negative: 3 (12%)"></div>
                                                        </div>
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-exclamation-circle text-muted fs-1"></i>
                                <h5 class="mt-2">No Benchmarks Found</h5>
                                <p class="text-muted mb-0">Create a benchmark dashboard first.</p>
                            </div>
                        @endif

                    </div>
                </div>
            @endif


        </main>
    </div>
</div>
