<div class="sideBar p-4 bg-gray-100 rounded-lg shadow-md w-64">
    <div class="sideBarMenu">
        <h5 class="fw-bold mb-3">
            Add Question
        </h5>

        <ul class="list-group list-group-flush">

            {{-- NPS --}}



            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-chart-line text-danger me-2"></i> NPS</span>
                <button type="button" class="btn btn-sm btn-primary" wire:click="addQuestion('nps')">
                    <i class="fas fa-plus"></i>
                </button>
            </li>

            {{-- MCQ --}}
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list-ul text-success me-2"></i> MCQ</span>
                <button type="button" class="btn btn-sm btn-primary" wire:click="addQuestion('mcq')">
                    <i class="fas fa-plus"></i>
                </button>
            </li>

            {{-- Radio --}}
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="far fa-dot-circle text-warning me-2"></i> Radio</span>
                <button type="button" class="btn btn-sm btn-primary" wire:click="addQuestion('radio')">
                    <i class="fas fa-plus"></i>
                </button>
            </li>

            {{-- Text --}}
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-align-left text-info me-2"></i> Text</span>
                <button type="button" class="btn btn-sm btn-primary" wire:click="addQuestion('text')">
                    <i class="fas fa-plus"></i>
                </button>
            </li>

            {{-- Rating --}}
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-star text-warning me-2"></i> Rating</span>
                <button type="button" class="btn btn-sm btn-primary" wire:click="addQuestion('rating')">
                    <i class="fas fa-plus"></i>
                </button>
            </li>

            {{-- Matrix --}}
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-th text-secondary me-2"></i> Matrix</span>
                <button type="button" class="btn btn-sm btn-primary" wire:click="addQuestion('matrix')">
                    <i class="fas fa-plus"></i>
                </button>
            </li>

            {{-- File Upload --}}
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-upload text-success me-2"></i> File Upload</span>
                <button type="button" class="btn btn-sm btn-primary" wire:click="addQuestion('file')">
                    <i class="fas fa-plus"></i>
                </button>
            </li>

            {{-- Date/Time --}}
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-calendar-alt text-danger me-2"></i> Date/Time</span>
                <button type="button" class="btn btn-sm btn-primary" wire:click="addQuestion('datetime')">
                    <i class="fas fa-plus"></i>
                </button>
            </li>
            <livewire:survey.survey-config />
            @if ($showModal)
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
                                        <button type="button" class="btn btn-primary"
                                            wire:click="savePages">Save</button>
                                    </div>
                                @else
                                    <div class="text-center p-3">
                                        <p class="mb-2 fw-bold">Do you want to add another page?</p>
                                        <button class="btn btn-danger me-2" wire:click="addAnotherPage('yes')">Create
                                            New</button>
                                        <select class="form-select d-inline-block w-auto"
                                            wire:model="selectedPageNumber" wire:change="addAnotherPage('no')">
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
            @endif
        </ul>
    </div>
</div>
