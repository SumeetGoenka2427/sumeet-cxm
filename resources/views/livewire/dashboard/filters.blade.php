    <div class="sideBar bg-gray-100 rounded-lg shadow-md w-64">
        <div class="d-flex gap-3 align-items-center headerleftDiv">
            <button id="sidebarToggle" class="sidebarToggle" type="button"><i class="bi bi-list"></i></button>
            <figure class="mb-0">
                <img src="{{ asset('dashboard-img/logo-old.svg') }}" alt="" width="150">
            </figure>
        </div>
        <!-- FILTERS -->
        <div id="surveySidebar" class="sideBarMenu p-3 flex-grow-1 overflow-auto">

            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold text-light">Filters</h6>
                <button onclick="history.back()" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-arrow-left"></i>
                </button>
            </div>

            <!-- Month 1 -->
            <div class="mb-3">
                <label class="small text-secondary mb-1">Month 1</label>
                <input type="month" wire:model.defer="month1"
                    class="form-control form-control-sm bg-secondary text-white border-0">
            </div>

            <!-- Month 2 -->
            <div class="mb-3">
                <label class="small text-secondary mb-1">Month 2</label>
                <input type="month" wire:model.defer="month2"
                    class="form-control form-control-sm bg-secondary text-white border-0">
            </div>

            <!-- DYNAMIC FILTERS -->
            @if (!empty($filters))
                @foreach ($filters as $level => $filter)
                    <div class="mb-3">
                        <label class="small text-secondary mb-1">
                            {{ $filter['label'] }}
                        </label>

                        <select wire:model="selected.{{ $level }}"
                            class="form-select form-select-sm bg-secondary text-white border-0">

                            <option value="">Select {{ $filter['label'] }}</option>

                            @foreach ($filter['values'] as $id => $value)
                                <option value="{{ $id }}">{{ $value }}</option>
                            @endforeach

                        </select>
                    </div>
                @endforeach
            @endif

            <!-- APPLY BUTTON -->
            <button wire:click="applyFilters" class="btn btn-primary btn-sm w-100 mt-2 fw-semibold">
                Apply Filters
            </button>

        </div>
    </div>
