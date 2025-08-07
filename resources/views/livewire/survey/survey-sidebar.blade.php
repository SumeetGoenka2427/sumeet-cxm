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

        </ul>

    </div>

</div>
