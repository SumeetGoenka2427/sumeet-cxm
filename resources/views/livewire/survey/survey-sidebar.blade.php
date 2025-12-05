    <div class="sideBar bg-gray-100 rounded-lg shadow-md w-64">

        <div id="surveySidebar" class="sideBarMenu">
            <ul class="">
                @if (Route::is('create-survey*'))
                    @php
                        $questionTypes = [
                            ['type' => 'nps', 'icon' => 'fas fa-chart-line', 'label' => 'NPS'],
                            ['type' => 'csat', 'icon' => 'fas fa-smile', 'label' => 'CSAT'],
                            ['type' => 'ces', 'icon' => 'fas fa-tachometer-alt', 'label' => 'CES'],
                            ['type' => 'mcq', 'icon' => 'fas fa-list-ul', 'label' => 'MCQ'],
                            ['type' => 'radio', 'icon' => 'fa-solid fa-square-check', 'label' => 'Checkbox'],
                            ['type' => 'text', 'icon' => 'fas fa-align-left', 'label' => 'Text'],
                            ['type' => 'rating', 'icon' => 'fas fa-star', 'label' => 'Rating'],
                            ['type' => 'matrix', 'icon' => 'fas fa-th', 'label' => 'Matrix'],
                            ['type' => 'file', 'icon' => 'fas fa-upload', 'label' => 'File Upload'],
                            ['type' => 'datetime', 'icon' => 'fas fa-calendar-alt', 'label' => 'Date/Time'],
                        ];
                    @endphp
                    <li>
                        <a href="#subMenu" class="collapseBtn" data-bs-toggle="collapse"> <img
                                src="{{ asset('dashboard-img/icon12.svg') }}" alt="">Add Question</a>
                        <ul class="accordion-collapse collapse" id="subMenu">
                            @foreach ($questionTypes as $q)
                                <li class="list-group-item d-flex justify-content-between align-items-center draggable-question"
                                    draggable="true" data-type="{{ $q['type'] }}">

                                    <button type="button" class="btn "
                                        wire:click="$dispatch('add-question', { data: '{{ $q['type'] }}' })">
                                        <i class="{{ $q['icon'] }}"></i> {{ $q['label'] }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endif
                <li class="d-flex align-items-center gap-2 navbar-vertical-divider my-2">
                    <span class="fs-8 fw-medium">Setting</span>
                    <span class="w-100">
                        <hr class="my-0" />
                    </span>
                </li>
                @if (Route::is(
                        'create-survey',
                        'survey.theming',
                        'survey.behavior',
                        'survey-add-logic',
                        'survey-language',
                        'survey-metadata'))
                    @include('layouts.survey-nav', ['surveyId' => request()->route('surveyId')])
                @endif
            </ul>



            {{-- @if ($showModal)
            <div class="modal fade show d-block" tabindex="-1" role="dialog"
                style="background: rgba(0,0,0,0.5); z-index: 1050;">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Add Survey Page</h5>
                            <button type="button" class="btn-close" wire:click="closeModal"></button>
                        </div>
                        <div class="modal-body">
                            @if ($askNextPage)
                                <div class="mb-3 border p-3 rounded position-relative">
                                    <div class="row g-2 align-items-start">
                                        <div class="col-md-4">
                                            <label class="form-label">Page Title</label>
                                            <input type="text" class="form-control" wire:model="title"
                                                placeholder="Enter page title">
                                        </div>

                                        <div class="col-md-5">
                                            <label class="form-label">Page Description</label>
                                            <input type="text" class="form-control" wire:model="description"
                                                placeholder="Enter page title">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        wire:click="closeModal">Close</button>
                                    <button type="button" class="btn btn-primary" wire:click="savePages">Save</button>
                                </div>
                            @else
                                <div class="text-center p-3">
                                    <p class="mb-2 fw-bold">Do you want to add another page?</p>
                                    <button class="btn btn-danger me-2" wire:click="addAnotherPage('yes')">Create
                                        New</button>
                                    <select class="form-select d-inline-block w-auto" wire:model="selectedPageNumber"
                                        wire:change="addAnotherPage('no')">
                                        <option value="">Select Page</option>
                                        @foreach ($allPages as $page)
                                            <option value="{{ $page->page_number }}">Page {{ $page->page_number }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-secondary me-2"
                                        wire:click="addAnotherPage('skip')">skip</button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif --}}
        </div>

        {{-- <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.draggable-question').forEach(item => {
                item.addEventListener('dragstart', e => {
                    e.dataTransfer.setData('question-type', e.target.dataset.type);
                });
            });
        });
    </script> --}}
    </div>
