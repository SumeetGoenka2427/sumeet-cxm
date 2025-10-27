<div class="survey-container mainSection surveyListPage">


    <!-- Header -->
    <div class="survey-card-header surveylistFilter mb-3 border-0">
        <h3 class="fs-5">Survey List</h3>
        <div class="filters">
            <input type="text" class="search-input" placeholder="Search surveys..."
                wire:model.live.debounce.300ms="search" />

            <select class="form-select" wire:model.live="filtPublished">
                <option value="">All Surveys</option>
                <option value="1">Published</option>
                <option value="0">Unpublished</option>
            </select>

            <select class="form-select" wire:model.live="surveyType">
                <option value="">Survey Type</option>
                <option value="excel">Excel</option>
                <option value="qr">QR Code</option>
            </select>

            <button wire:click="openModal" class="btn orangeBtn">
                Create Survey
            </button>
        </div>
    </div>
    <div class="survey-card cardBox">
        <div class="survey-table-wrapper">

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

                                        <li><a href="{{ route('survey-preview', ['surveyId' => base64_encode($survey->id)]) }}"
                                                class="" title="Preview">
                                                Survey Preview
                                            </a></li>

                                        <li> <a href="{{ route('survey-add-logic', ['surveyId' => base64_encode($survey->id)]) }}"
                                                class="" title="Logic">
                                                Logic
                                            </a></li>
                                        <li> <a href="{{ route('survey-other-config', ['surveyId' => base64_encode($survey->id)]) }}"
                                                class="">Config</a></li>
                                        <li><a href="javascript:void(0);"
                                                wire:click="openTemplateModal({{ $survey->id }})"
                                                class="">Template</a></li>
                                        @if (!is_null($survey->type))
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
                                        <h5 class="modal-title" id="qrModalLabel-{{ $survey->id }}">Survey QR Code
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
                                <input type="number" class="form-control" min="1" max="{{ $lastPage }}"
                                    placeholder="Page" wire:model.live="page"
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
                <div class="custom-modal-overlay">
                    <div class="custom-modal-box shadow-lg rounded">

                        {{-- Modal Header --}}
                        <div class="modal-header bg-primary text-white">
                            <h5>Create Survey</h5>
                            <button class="btn-close" wire:click="closeModal"></button>
                        </div>

                        {{-- Modal Body --}}
                        <div class="modal-body">
                            {{-- Step 1: Choose Creation Type --}}
                            @if (!$creationType)
                                <label class="d-block mb-3">How would you like to create your survey?</label>
                                <div class="d-grid gap-3">
                                    <button class="btn btn-outline-primary"
                                        wire:click="$set('creationType', 'blank')">
                                        <strong>Blank</strong><br>
                                        <small>(Start from scratch)</small>
                                    </button>

                                    <button class="btn btn-outline-primary" wire:click="openTemplatesPage">
                                        <strong>Templates</strong><br>
                                        <small>(Select from predefined templates)</small>
                                    </button>

                                    <button class="btn btn-outline-primary" wire:click="$set('creationType', 'ai')">
                                        <strong>Ask AI</strong><br>
                                        <small>(Give your details and let AI do it for you)</small>
                                    </button>

                                    <button class="btn btn-outline-primary"
                                        wire:click="$set('creationType', 'custom')">
                                        <strong>Custom</strong><br>
                                        <small>(Take help from our experts)</small>
                                    </button>
                                </div>
                            @else
                                {{-- Step 2: Ask for survey name and options --}}
                                <input type="text" class="form-control mb-3" placeholder="Survey Name"
                                    wire:model="surveyName">

                                <label class="d-block mb-2">Do you want a detailed form page or language select
                                    page?</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input type="radio" class="form-check-input" id="detailedYes"
                                            name="detailedPage" wire:model="detailedPage" value="1">
                                        <label for="detailedYes" class="form-check-label">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input type="radio" class="form-check-input" id="detailedNo"
                                            name="detailedPage" wire:model="detailedPage" value="0">
                                        <label for="detailedNo" class="form-check-label">No</label>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Modal Footer --}}
                        <div class="modal-footer">
                            @if ($creationType)
                                <button class="btn btn-secondary"
                                    wire:click="$set('creationType', null)">Back</button>
                            @endif
                            <button class="btn btn-secondary" wire:click="closeModal">Cancel</button>
                            @if ($creationType)
                                <button class="btn btn-success" wire:click="saveSurvey">Proceed</button>
                            @endif
                        </div>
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
