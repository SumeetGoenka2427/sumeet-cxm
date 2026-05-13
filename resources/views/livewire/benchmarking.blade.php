<div class="container">
    @livewire('survey.survey-sidebar')

    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')

        <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
            <div>
                <h2 class="fs-5 mb-1 fw-bold">Benchmark Comparison</h2>
                <p class="mb-0 text-muted small">Manage and monitor multi-channel survey deployments.</p>
            </div>
        </div>

        <main>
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
                                    <input type="text" class="form-control"
                                        placeholder="Enter company name"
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

                                                <button type="button" class="btn btn-outline-danger"
                                                    wire:click="removeParameter({{ $index }})">
                                                    <i class="bi bi-trash"></i>
                                                </button>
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

                                <button type="button" class="btn btn-sm btn-primary"
                                    wire:click="addCompany">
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

                                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                                        wire:click="removeCompany({{ $companyIndex }})">
                                                        <i class="bi bi-x-circle"></i>
                                                    </button>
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

                                                            <button type="button" class="btn btn-outline-danger"
                                                                wire:click="removeCompanyUrl({{ $companyIndex }}, {{ $urlIndex }})">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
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
        </main>
    </div>
</div>
