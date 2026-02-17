<div class="container ">
    @livewire('survey.survey-sidebar')
    <div class=" mainSection surveyListPage">
        @include('layouts.survey-nav-header')
        <!-- Header -->
        <div class="cardBox survey-card-header surveylistFilter mb-3 border-0">
            <h3 class="fs-6 mb-0">Survey List</h3>
            <div class="filters">
                <input type="text" class="search-input" placeholder="Search surveys..."
                    wire:model.live.debounce.300ms="search" />

                <select class="form-select" wire:model.live="filtPublished">
                    <option value="">All Surveys</option>
                    <option value="1">Published</option>
                    <option value="0">Unpublished</option>
                </select>

                <button wire:click="openModal" class="btn orangeBtn">
                    Create Survey
                </button>

                <button wire:click="openSampleModal" class="btn btn-outline-primary">
                    Send Sample Survey
                </button>
            </div>
        </div>

        @if ($showSampleModal)
            <div class="modal fade show d-block" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Send Sample Survey</h5>
                            <button type="button" class="btn-close" wire:click="closeSampleModal"></button>
                        </div>

                        <div class="modal-body">
                            <input type="text" class="form-control" placeholder="Enter number"
                                wire:model.defer="sampleNumber">

                            @error('sampleNumber')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-secondary" wire:click="closeSampleModal">
                                Cancel
                            </button>
                            <button class="btn btn-primary" wire:click="sendSampleSurvey">
                                Submit
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-backdrop fade show"></div>
        @endif
        <div class="survey-card cardBox overflow-visible">
            <div class="survey-table-wrapper overflow-visible">
                <table class="table align-middle tableDivBox">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th style="width: 5%;">#</th>
                            <th class="text-start">Survey Name</th>
                            <th class="text-start" style="width: 25%;">Created At</th>
                            <th class="text-start" style="width: 15%;">Publish</th>
                            <th class="text-start" style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($surveys as $index => $survey)
                            <tr>
                                <td class="text-center fw-semibold">{{ $surveys->firstItem() + $index }}</td>
                                <td class="text-start">{{ $survey->name }}</td>
                                <td class="text-start">{{ $survey->created_at->format('d M Y') }}</td>

                                {{-- ACTIONS --}}
                                <td class="text-start">
                                    <div class="" title="Publish/Unpublish">
                                        <input type="checkbox" id="toggle-{{ $survey->id }}"
                                            class="form-check-input d-none" wire:click="published({{ $survey->id }})"
                                            @checked($survey->is_published == '1')>
                                        <label for="toggle-{{ $survey->id }}" class="toggleSwitch"></label>
                                    </div>
                                </td>
                                <td>
                                    <div class="dropdown actionDropdown">
                                        <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <i class="fa-solid fa-ellipsis"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a href="{{ route('create-survey', ['surveyId' => base64_encode($survey->id)]) }}"
                                                    class="">
                                                    Survey Edit
                                                </a></li>
                                            {{--
                                        <li><a href="{{ route('survey-preview', ['surveyId' => base64_encode($survey->id)]) }}"
                                                class="" title="Preview">
                                                Survey Preview
                                            </a></li> --}}

                                            {{-- <li> <a href="{{ route('survey-add-logic', ['surveyId' => base64_encode($survey->id)]) }}"
                                                class="" title="Logic">
                                                Logic
                                            </a></li> --}}
                                            {{-- <li> <a href="{{ route('survey-other-config', ['surveyId' => base64_encode($survey->id)]) }}"
                                                class="">Config</a></li> --}}
                                            {{-- <li><a href="javascript:void(0);"
                                                wire:click="openTemplateModal({{ $survey->id }})"
                                                class="">Template</a></li> --}}
                                            {{-- @if (!is_null($survey->type))
                                            <li>

                                                <a href="{{ route('survey-type', ['surveyId' => base64_encode($survey->id)]) }}"
                                                    class="">Type</a>

                                            </li>
                                        @endif
                                        @if ($survey->is_multilingual == 1)
                                            <li>
                                                <a href="{{ route('survey-language', ['surveyId' => base64_encode($survey->id)]) }}"
                                                    class="">Lang</a>
                                            </li>
                                        @endif
                                         --}}
                                            <li><a class="" data-bs-toggle="modal"
                                                    href="#qrModal-{{ $survey->id }}">
                                                    QR Code
                                                </a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>

                            {{-- ✅ QR MODAL --}}
                            <div class="modal fade modalDesign qrModal" id="qrModal-{{ $survey->id }}" tabindex="-1"
                                aria-labelledby="qrModalLabel-{{ $survey->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="qrModalLabel-{{ $survey->id }}">Survey QR
                                                Code
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            @php
                                                $surveyUrl = route('start-survey', [
                                                    'surveyId' => base64_encode($survey->id),
                                                ]);
                                            @endphp

                                            <div class="mb-3">
                                                {!! QrCode::size(200)->generate($surveyUrl) !!}
                                            </div>

                                            <p class="text-break small mb-0">
                                                <strong>Survey Link:</strong><br>
                                                <a href="{{ $surveyUrl }}" target="_blank"
                                                    class="text-decoration-none text-primary">{{ $surveyUrl }}</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No surveys available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <!-- Custom Pagination Component -->
                @if ($surveys->hasPages())
                    <div class="custom-pagination-wrapper mt-4">
                        <div class="pagination-info mb-2">
                            <span class="text-muted small">
                                Showing <strong>{{ $surveys->firstItem() ?? 0 }}</strong> to
                                <strong>{{ $surveys->lastItem() ?? 0 }}</strong> of
                                <strong>{{ $surveys->total() }}</strong> surveys
                            </span>
                        </div>

                        <div class="pagination-controls d-flex justify-content-between align-items-center">
                            <div class="pagination-perpage">
                                <span class="text-muted small me-2">Show:</span>
                                <select class="form-select form-select-sm d-inline-block w-auto"
                                    wire:model.live="perPage">
                                    <option value="5">5</option>
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>

                            <nav aria-label="Survey pagination">
                                <ul class="pagination custom-pagination mb-0">
                                    {{-- First Page Link --}}
                                    <li class="page-item {{ $surveys->onFirstPage() ? 'disabled' : '' }}">
                                        <button class="page-link" wire:click="gotoPage(1)"
                                            {{ $surveys->onFirstPage() ? 'disabled' : '' }}>
                                            <i class="fas fa-angle-double-left"></i>
                                        </button>
                                    </li>

                                    {{-- Previous Page Link --}}
                                    <li class="page-item {{ $surveys->onFirstPage() ? 'disabled' : '' }}">
                                        <button class="page-link" wire:click="previousPage"
                                            {{ $surveys->onFirstPage() ? 'disabled' : '' }}>
                                            <i class="fas fa-angle-left"></i>
                                        </button>
                                    </li>

                                    {{-- Page Number Links --}}
                                    @php
                                        $currentPage = $surveys->currentPage();
                                        $lastPage = $surveys->lastPage();
                                        $startPage = max($currentPage - 2, 1);
                                        $endPage = min($currentPage + 2, $lastPage);

                                        // Adjust if we're near the beginning
                                        if ($startPage == 1) {
                                            $endPage = min(5, $lastPage);
                                        }

                                        if ($endPage == $lastPage) {
                                            $startPage = max($lastPage - 4, 1);
                                        }
                                    @endphp

                                    {{-- Show first page and ellipsis if needed --}}
                                    @if ($startPage > 1)
                                        <li class="page-item">
                                            <button class="page-link" wire:click="gotoPage(1)">1</button>
                                        </li>
                                        @if ($startPage > 2)
                                            <li class="page-item disabled">
                                                <span class="page-link">...</span>
                                            </li>
                                        @endif
                                    @endif

                                    {{-- Page numbers --}}
                                    @for ($page = $startPage; $page <= $endPage; $page++)
                                        <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                                            <button class="page-link" wire:click="gotoPage({{ $page }})">
                                                {{ $page }}
                                            </button>
                                        </li>
                                    @endfor

                                    {{-- Show last page and ellipsis if needed --}}
                                    @if ($endPage < $lastPage)
                                        @if ($endPage < $lastPage - 1)
                                            <li class="page-item disabled">
                                                <span class="page-link">...</span>
                                            </li>
                                        @endif
                                        <li class="page-item">
                                            <button class="page-link" wire:click="gotoPage({{ $lastPage }})">
                                                {{ $lastPage }}
                                            </button>
                                        </li>
                                    @endif

                                    {{-- Next Page Link --}}
                                    <li class="page-item {{ !$surveys->hasMorePages() ? 'disabled' : '' }}">
                                        <button class="page-link" wire:click="nextPage"
                                            {{ !$surveys->hasMorePages() ? 'disabled' : '' }}>
                                            <i class="fas fa-angle-right"></i>
                                        </button>
                                    </li>

                                    {{-- Last Page Link --}}
                                    <li class="page-item {{ !$surveys->hasMorePages() ? 'disabled' : '' }}">
                                        <button class="page-link" wire:click="gotoPage({{ $lastPage }})"
                                            {{ !$surveys->hasMorePages() ? 'disabled' : '' }}>
                                            <i class="fas fa-angle-double-right"></i>
                                        </button>
                                    </li>
                                </ul>
                            </nav>

                            <div class="pagination-jump">
                                <div class="input-group input-group-sm">
                                    <input type="number" class="form-control" min="1"
                                        max="{{ $lastPage }}" placeholder="Page" wire:model.live="page"
                                        wire:change="$dispatch('goto-page', { page: $event.target.value })">
                                    <span class="input-group-text">of {{ $lastPage }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- ✅ Template Modal --}}
                @if ($showTemplateModal)
                    <div class="custom-modal-overlay modalDesign">
                        <div class="custom-modal-box shadow-lg rounded">
                            <div class="modal-header">
                                <h5>Choose Template</h5>
                                <button class="btn-close" wire:click="closeTemplateModal"><i
                                        class="fa-solid fa-xmark"></i></button>
                            </div>
                            <div class="modal-body text-center">
                                <div class="d-flex justify-content-center gap-2 align-items-center">
                                    <label class="fw-bold mb-0">Select Template:</label>
                                    <select wire:model="selectedTemplate" class="form-select w-auto mx-auto">
                                        <option value="">-- Select Template --</option>
                                        <option value="default">Default</option>
                                        <option value="template-2">Template 2</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer justify-content-center">
                                <button class="btn orangeBtn" wire:click="saveTemplate">Save</button>
                                {{-- <button class="btn btn-secondary" wire:click="closeTemplateModal">Close</button> --}}
                            </div>
                        </div>
                    </div>
                @endif

                {{-- ✅ Create Survey Modal --}}
                @if ($showModal)
                    <div class="custom-modal-overlay createSurveyModal modalDesign ">
                        <div class="custom-modal-box shadow-lg rounded">

                            {{-- Modal Header --}}
                            <div class="d-flex align-items-center justify-content-between px-4 pt-3">
                                <div class="">
                                    <h5 class="fs-5 mb-0">Create Survey</h5>
                                    <label class="d-block mb-0 fs-8">How would you like to create your survey?</label>
                                </div>
                                <button class="btn-close fs-5" wire:click="closeModal"></button>
                            </div>
                            {{-- Modal Body --}}
                            <div class="modal-body">

                                {{-- Step 1: Choose Creation Type --}}
                                @if (!$creationType)
                                    <div class="d-flex flex-wrap gap-2 createSurveyBtns">
                                        <button class="btn btn-outline-primary"
                                            wire:click="$set('creationType', 'blank')">

                                            <svg width="25" height="25" viewBox="0 0 41 41" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M34.2147 0L40.6348 6.42006L35.7406 11.3164L29.3205 4.89637L34.2147 0ZM10.7002 29.9346H17.1203L32.7146 14.3403L26.2945 7.92021L10.7002 23.5145V29.9346Z"
                                                    fill="#3B94F9" />
                                                <path
                                                    d="M34.2403 36.3546H11.0382C10.9826 36.3546 10.9248 36.376 10.8692 36.376C10.7985 36.376 10.7279 36.3567 10.6552 36.3546H4.28004V6.3943H18.9328L23.2128 2.11426H4.28004C1.9196 2.11426 0 4.03172 0 6.3943V36.3546C0 38.7172 1.9196 40.6346 4.28004 40.6346H34.2403C35.3755 40.6346 36.4641 40.1837 37.2668 39.381C38.0694 38.5784 38.5204 37.4897 38.5204 36.3546V17.8049L34.2403 22.0849V36.3546Z"
                                                    fill="#3B95F8" />
                                            </svg>

                                            <div>
                                                <strong>Blank</strong><br>
                                                <small>(Start from scratch)</small>
                                            </div>
                                        </button>

                                        <button class="btn btn-outline-primary"
                                            wire:click="openTemplatesPage('template')">
                                            <svg width="25" height="25" viewBox="0 0 24 24" fill="none"
                                                stroke="#22C55E" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                                <path d="M7 7h10M7 11h10M7 15h6" />
                                            </svg>
                                            <div>
                                                <strong>Templates</strong><br>
                                                <small>(Select from predefined templates)</small>
                                            </div>
                                        </button>

                                        <button class="btn btn-outline-primary" wire:click="openTemplatesPage('ai')">

                                            <svg width="25" height="25" viewBox="0 0 50 46" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M25 0C23.5811 0.00620661 22.2222 0.567401 21.2188 1.56144C20.2155 2.55549 19.6491 3.90192 19.6429 5.30769C19.6429 7.59826 21.1429 9.57036 23.2143 10.3087V12.9744H16.0714C13.5411 12.9796 11.094 13.87 9.16168 15.4885C7.22934 17.1069 5.93591 19.3494 5.50952 21.8205H5.35714C3.93827 21.8267 2.5793 22.3879 1.57599 23.382C0.572688 24.376 0.00626443 25.7224 0 27.1282V31.8462C0.00626443 33.2519 0.572688 34.5984 1.57599 35.5924C2.5793 36.5864 3.93827 37.1476 5.35714 37.1538H5.50952C5.93591 39.6249 7.22934 41.8675 9.16168 43.4859C11.094 45.1043 13.5411 45.9947 16.0714 46H33.9286C36.4589 45.9947 38.906 45.1043 40.8383 43.4859C42.7707 41.8675 44.0641 39.6249 44.4905 37.1538H44.6429C46.0617 37.1476 47.4207 36.5864 48.424 35.5924C49.4273 34.5984 49.9937 33.2519 50 31.8462V27.1282C49.9937 25.7224 49.4273 24.376 48.424 23.382C47.4207 22.3879 46.0617 21.8267 44.6429 21.8205H44.4905C44.0641 19.3494 42.7707 17.1069 40.8383 15.4885C38.906 13.87 36.4589 12.9796 33.9286 12.9744H26.7857V10.3087C27.8268 9.93861 28.7278 9.26028 29.3667 8.3657C30.0056 7.47112 30.3513 6.40354 30.3571 5.30769C30.3509 3.90192 29.7845 2.55549 28.7812 1.56144C27.7778 0.567401 26.4189 0.00620661 25 0ZM18.4524 20.641C20.7333 20.641 22.619 22.5093 22.619 24.7692C22.619 27.0291 20.7333 28.8974 18.4524 28.8974C16.1714 28.8974 14.2857 27.0291 14.2857 24.7692C14.2857 22.5093 16.1714 20.641 18.4524 20.641ZM31.5476 20.641C33.8286 20.641 35.7143 22.5093 35.7143 24.7692C35.7143 27.0291 33.8286 28.8974 31.5476 28.8974C29.2667 28.8974 27.381 27.0291 27.381 24.7692C27.381 22.5093 29.2667 20.641 31.5476 20.641ZM16.0714 34.7949H33.9286C34.919 34.7949 35.7143 35.5828 35.7143 36.5641C35.7143 37.5454 34.919 38.3333 33.9286 38.3333H16.0714C15.5978 38.3333 15.1436 38.1469 14.8087 37.8151C14.4739 37.4833 14.2857 37.0333 14.2857 36.5641C14.2857 35.5828 15.0833 34.7949 16.0714 34.7949Z"
                                                    fill="#338DF4" />
                                            </svg>


                                            <div>
                                                <strong>Ask AI</strong><br>
                                                <small>(Give your details and let AI do it for you)</small>
                                            </div>
                                        </button>

                                        <button class="btn btn-outline-primary"
                                            wire:click="$set('creationType', 'custom')">

                                            <svg width="25" height="25" viewBox="0 0 48 53" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M15.9353 20.7159C18.6824 20.7159 21.317 19.6247 23.2595 17.6822C25.202 15.7397 26.2933 13.1051 26.2933 10.358C26.2933 7.61086 25.202 4.97627 23.2595 3.03378C21.317 1.09128 18.6824 0 15.9353 0C13.1882 0 10.5536 1.09128 8.61114 3.03378C6.66865 4.97627 5.57737 7.61086 5.57737 10.358C5.57737 13.1051 6.66865 15.7397 8.61114 17.6822C10.5536 19.6247 13.1882 20.7159 15.9353 20.7159ZM0 41.4319V43.0254C0 44.7882 1.42422 46.2125 3.18707 46.2125H18.8037C18.0966 44.0612 18.1762 41.7904 19.8694 39.8383C18.475 38.2249 17.8277 35.8844 18.734 33.5339C19.3913 31.8308 20.3176 30.2373 21.4629 28.823C22.0007 28.1657 22.6182 27.6578 23.2855 27.2893C21.0844 26.1439 18.5846 25.4965 15.9353 25.4965C7.13106 25.4965 0 32.6276 0 41.4319ZM46.2722 37.0397C46.8997 36.6811 47.2184 35.9342 46.9495 35.247C46.4714 34.012 45.8041 32.8467 44.9675 31.8209C44.5094 31.2532 43.7026 31.1536 43.0752 31.5221C40.904 32.777 38.2348 31.2432 38.2348 28.7234C38.2348 27.9964 37.7468 27.349 37.0297 27.2395C35.7449 27.0403 34.3606 27.0403 33.0758 27.2395C32.3587 27.349 31.8707 27.9964 31.8707 28.7234C31.8707 31.2333 29.2015 32.777 27.0303 31.5221C26.4029 31.1635 25.5961 31.2631 25.138 31.8209C24.3014 32.8467 23.6341 34.012 23.156 35.247C22.8971 35.9242 23.2058 36.6712 23.8333 37.0297C26.0144 38.2846 26.0144 41.3621 23.8333 42.627C23.2058 42.9856 22.8871 43.7325 23.156 44.4098C23.6341 45.6448 24.3014 46.81 25.138 47.8359C25.5961 48.4036 26.4029 48.5032 27.0303 48.1347C29.2015 46.8798 31.8707 48.4235 31.8707 50.9333C31.8707 51.6604 32.3587 52.3077 33.0758 52.4173C34.3606 52.6165 35.7449 52.6165 37.0297 52.4173C37.7468 52.3077 38.2348 51.6604 38.2348 50.9333C38.2348 48.4235 40.904 46.8798 43.0752 48.1347C43.7026 48.4932 44.5094 48.3936 44.9675 47.8359C45.8041 46.81 46.4714 45.6448 46.9495 44.4098C47.2084 43.7325 46.8997 42.9856 46.2722 42.627C44.0911 41.3721 44.0911 38.2946 46.2722 37.0297V37.0397ZM31.0739 39.8383C31.0739 38.7818 31.4936 37.7684 32.2407 37.0213C32.9879 36.2742 34.0012 35.8545 35.0577 35.8545C36.1143 35.8545 37.1276 36.2742 37.8747 37.0213C38.6218 37.7684 39.0416 38.7818 39.0416 39.8383C39.0416 40.8949 38.6218 41.9082 37.8747 42.6553C37.1276 43.4024 36.1143 43.8222 35.0577 43.8222C34.0012 43.8222 32.9879 43.4024 32.2407 42.6553C31.4936 41.9082 31.0739 40.8949 31.0739 39.8383Z"
                                                    fill="#FAA12D" />
                                            </svg>

                                            <div>
                                                <strong>Custom</strong><br>
                                                <small>(Take help from our experts)</small>
                                            </div>
                                        </button>
                                    </div>
                                @else
                                    {{-- Step 2: Ask for survey name and options --}}
                                    <input type="text" class="form-control mb-3" placeholder="Survey Name"
                                        wire:model="surveyName">

                                    {{-- <label class="d-block mb-2">Do you want a detailed form page or language select
                                    page?</label>
                                <div class="customRadioGroup d-flex align-items-center gap-4">
                                    <div class="">
                                        <input type="radio" class="form-check-input d-none" id="detailedYes"
                                            name="detailedPage" wire:model="detailedPage" value="1">
                                        <label for="detailedYes" class="form-check-label">Yes</label>
                                    </div>
                                    <div class="">
                                        <input type="radio" class="form-check-input d-none" id="detailedNo"
                                            name="detailedPage" wire:model="detailedPage" value="0">
                                        <label for="detailedNo" class="form-check-label">No</label>
                                    </div>
                                </div> --}}
                                @endif
                            </div>

                            {{-- Modal Footer --}}
                            @if ($creationType)
                                <div class="modal-footer">
                                    <button class="btn btn-secondary btn-sm py-2 px-4"
                                        wire:click="$set('creationType', null)">Back</button>

                                    <button class="btn orangeBtn" wire:click="saveSurvey">Proceed</button>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

            </div>
        </div>
        <style>
            /* Overlay */
            .modal-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 1050;
            }

            /* Modal Box */
            .modal-box {
                background: #fff;
                border-radius: 8px;
                width: 100%;
                max-width: 500px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
                overflow: hidden;
                animation: fadeIn 0.3s ease-in-out;
            }

            /* Header */
            .modal-header {
                padding: 12px 20px;
                background: #f8f9fa;
                border-bottom: 1px solid #ddd;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .modal-header h5 {
                margin: 0;
                font-size: 18px;
            }

            .modal-header .btn-close {
                cursor: pointer;
                font-size: 20px;
                border: none;
                background: transparent;
            }

            /* Body */
            .modal-body {
                padding: 20px;
            }

            /* Footer */
            .modal-footer {
                padding: 12px 20px;
                border-top: 1px solid #ddd;
                display: flex;
                justify-content: flex-end;
                gap: 10px;
            }
        </style>
        <script>
            document.addEventListener('livewire:initialized', () => {
                Livewire.on('goto-page', (event) => {
                    @this.set('page', event.page);
                });
            });
        </script>
    </div>
</div>
