<div class="container">
    @livewire('survey.survey-sidebar', ['campaignId' => $campaignId])
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')
        <style>
            .active-category {
                background: linear-gradient(45deg, rgba(0, 0, 0, .08), transparent), #f5f7ff !important;
                color: #000 !important;
                font-weight: 600;
                border-left: 4px solid #1d4ed8
            }

            .active-category::after {
                filter: none !important
            }

            .rev-positive {
                border-left: 4px solid #22c55e;
                background: rgba(34, 197, 94, .06)
            }

            .rev-negative {
                border-left: 4px solid #ef4444;
                background: rgba(239, 68, 68, .06)
            }

            .rev-neutral {
                border-left: 4px solid #f59e0b;
                background: rgba(245, 158, 11, .06)
            }

            .rev-negative::before,
            .rev-neutral::before,
            .rev-positive::before {
                background: 0 0
            }
        </style>

        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <h2 class="fs-5 mb-1">VOC Deep Dive</h2>
        </div>
        <div class="row px-md-1">
            <div class="col-md-4 px-md-2">
                <div class="cardBox mb-3 themeCardSticy">
                    <h5 class="fs-6 fw-semibold text-capitalize mb-0">Category & Sub-Categories </h5>
                    <hr>
                    <div class="accordion thm-accordion" id="themeAccordion">

                        @forelse ($category as $key => $cate)
                            @php
                                $collapseId = \Illuminate\Support\Str::slug($key);
                            @endphp

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button
                                        class="accordion-button {{ $selectedCategory == $key ? '' : 'collapsed' }}
    {{ $selectedCategory == $key ? 'active-category' : '' }}"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                                        wire:click="filterBy('{{ $key }}')">
                                        {{ $key }} <span class="thm-count">{{ $cate->sum('total') }}</span>
                                    </button>
                                </h2>

                                <div id="{{ $collapseId }}"
                                    class="accordion-collapse collapse {{ $selectedCategory == $key ? 'show' : '' }}"
                                    data-bs-parent="#themeAccordion">
                                    <div class="accordion-body p-0">
                                        <div class="thm-list">
                                            @foreach ($cate as $value)
                                                {{-- Sub category section --}}
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <div class="text-center py-4">
                                <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                                <h6 class="text-muted mb-1">No category found</h6>
                                <small class="text-muted">No VOC records available for this campaign.</small>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>
            <div class="col-md-8 px-md-2">
                <div class="cardBox mb-3">
                    <div class="mb-3">
                        <div class="d-flex align-items-center">
                            <h5 class="fs-6 fw-semibold text-capitalize mb-0">
                                Review Snippets
                            </h5>
                        </div>
                        <hr>

                        <div class="d-flex justify-content-end gap-3 mt-2 flex-wrap align-items-end">
                            <div>
                                <label class="form-label small mb-1">Sort By</label>
                                <select class="form-select form-select-sm w-auto"
                                    wire:change="sortChanged($event.target.value)">
                                    <option value="DESC" @selected($sort === 'DESC')>Newest</option>
                                    <option value="ASC" @selected($sort === 'ASC')>Oldest</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label small mb-1">Sentiment</label>
                                <select class="form-select form-select-sm w-auto" wire:model.live="selectedSentiment">
                                    <option value="">All</option>
                                    <option value="Positive">Positive</option>
                                    <option value="Negative">Negative</option>
                                    <option value="Neutral">Neutral</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label small mb-1">From</label>
                                <input type="date" class="form-control form-control-sm w-auto"
                                    wire:model.live="start_date">
                            </div>
                            <div>
                                <label class="form-label small mb-1">To</label>
                                <input type="date" class="form-control form-control-sm w-auto"
                                    wire:model.live="end_date">
                            </div>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                    wire:click="resetFilters">
                                    Reset
                                </button>
                            </div>

                        </div>

                    </div>

                    <!-- Card 1 -->
                    <div wire:loading.remove wire:target="filterBy">
                        @php
                            $sentimentMap = [
                                'positive' => 'rev-positive',
                                'negative' => 'rev-negative',
                                'neutral' => 'rev-neutral',
                            ];
                        @endphp
                        @forelse ($customerVocs as $customerVoc)
                            <div class="rev-card {{ $sentimentMap[strtolower($customerVoc->sentiment)] }}">
                                <div class="rev-top">
                                    <div class="rev-user">
                                        <img src="https://i.pravatar.cc/40?img=1" class="rev-avatar">
                                        <div>
                                            <div class="rev-name">{{ $customerVoc->cust_name ?? 'Jack' }}</div>
                                            <div class="rev-meta">
                                                {{ date('Y-m-d', strtotime($customerVoc->created_at)) ?? '2026-01-01' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class=" @if ($customerVoc->sentiment == 'Positive') badge-resolved
                                    @elseif($customerVoc->sentiment == 'Neutral') badge-progress
                                    @elseif($customerVoc->sentiment == 'Negative') badge-urgent @endif">
                                        {{ $customerVoc->sentiment }}
                                    </div>
                                </div>
                                <div class="rev-text">{{ $customerVoc->customer_verbatim }}</div>
                                @php
                                    $keywords = '';
                                    if (!empty($customerVoc->keyword)) {
                                        $keywordsArray = array_map('trim', explode(',', $customerVoc->keyword));
                                        $keywords = '#' . implode(' #', $keywordsArray);
                                    }
                                @endphp

                                <div class="rev-tags">{{ $keywords }}</div>
                                <div class="rev-footer">
                                    <a href="#" wire:click.prevent="openModal" class="rev-action">Select for
                                        Action
                                        →</a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                                <h6 class="text-muted mb-1">No reviews found</h6>
                                <small class="text-muted">Try changing category or date filters.</small>
                            </div>
                        @endforelse
                        <div class="mt-3 d-flex justify-content-center">
                            {{ $customerVocs->onEachSide(1)->links() }}
                        </div>
                    </div>

                    <div wire:loading wire:target="filterBy" class="text-center py-2">
                        {{-- <span class="text-muted">Loading reviews...</span> --}}
                        <div class="text-center text-success fw-semibold">
                            <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                            Please wait while data loading ...
                        </div>
                    </div>
                </div>

                @if ($showModal)
                    <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content p-3">

                                <!-- Header -->
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="mb-0">Action Panel</h5>
                                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                                </div>

                                <!-- Your Content START -->
                                <div class="cardBox mb-3">
                                    <div class="d-sm-flex align-items-center justify-content-between">
                                        <div class="mb-3">
                                            <h5 class="fs-6 fw-semibold text-capitalize mb-0">Operational Action</h5>
                                            <small class="text-muted small">
                                                Addressing VOC from Alex Thompson
                                            </small>
                                        </div>

                                        <div class="tp-toggle d-flex gap-2 align-items-center mb-3">
                                            <button type="button" class="{{ $actionType == 'task' ? 'active' : '' }}"
                                                wire:click="setAction('task')">
                                                <i class="bi bi-funnel"></i> Create Task
                                            </button>
                                            <button type="button"
                                                class="{{ $actionType == 'email' ? 'active' : '' }}"
                                                wire:click="setAction('email')">
                                                <i class="bi bi-calendar"></i> Send Email
                                            </button>
                                        </div>
                                    </div>

                                    <div class="surveyForm">

                                        <!-- Assignee -->
                                        <div class="mb-3">
                                            <label class="form-label">Internal Assignee</label>
                                            <input type="text" class="form-control" placeholder="">
                                        </div>

                                        <!-- Row -->
                                        <div class="row">
                                            <div class="col-6 mb-3">
                                                <label class="form-label">Priority</label>
                                                <input type="text" class="form-control">
                                            </div>

                                            <div class="col-6 mb-3">
                                                <label class="form-label">Due Date</label>
                                                <input type="text" class="form-control" value="2024-05-20">
                                            </div>
                                        </div>

                                        <!-- Notes -->
                                        <div class="mb-3">
                                            <label class="form-label">Instructions / Notes</label>
                                            <textarea class="form-control" placeholder="Describe the issue and required resolution..."></textarea>
                                        </div>

                                        <div class="text-center">
                                            <button type="button" class="btn btn-primary mb-2 d-block mx-auto px-5">
                                                <i class="bi bi-check-circle me-1"></i> Assign {{ $actionType }}
                                            </button>

                                            <div class="text-muted small">
                                                Assignment will link back to VOC #REV-001
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!-- Your Content END -->

                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
