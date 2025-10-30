<div class="sideBar p-3 bg-gray-100 rounded-lg shadow-md w-64">
    <div class="sideBarMenu">
        <h5 class="fw-semibold mb-3 fs-6">
            Add Question
        </h5>

        <ul class="">
            @php
                $questionTypes = [
                    ['type' => 'nps', 'icon' => 'fas fa-chart-line text-danger', 'label' => 'NPS'],
                    ['type' => 'csat', 'icon' => 'fas fa-smile text-primary', 'label' => 'CSAT'],
                    ['type' => 'ces', 'icon' => 'fas fa-tachometer-alt text-info', 'label' => 'CES'],
                    ['type' => 'mcq', 'icon' => 'fas fa-list-ul text-success', 'label' => 'MCQ'],
                    ['type' => 'radio', 'icon' => 'fa-solid fa-square-check text-warning', 'label' => 'Checkbox'],
                    ['type' => 'text', 'icon' => 'fas fa-align-left text-info', 'label' => 'Text'],
                    ['type' => 'rating', 'icon' => 'fas fa-star text-warning', 'label' => 'Rating'],
                    ['type' => 'matrix', 'icon' => 'fas fa-th text-secondary', 'label' => 'Matrix'],
                    ['type' => 'file', 'icon' => 'fas fa-upload text-success', 'label' => 'File Upload'],
                    ['type' => 'datetime', 'icon' => 'fas fa-calendar-alt text-danger', 'label' => 'Date/Time'],
                ];
            @endphp

            @foreach ($questionTypes as $q)
                <li class="list-group-item d-flex justify-content-between align-items-center draggable-question"
                    draggable="true" data-type="{{ $q['type'] }}">

                    <button type="button" class="btn " wire:click="addQuestion('{{ $q['type'] }}')">
                        <span><i class="{{ $q['icon'] }}"></i> {{ $q['label'] }}</span>
                    </button>
                </li>
            @endforeach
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
