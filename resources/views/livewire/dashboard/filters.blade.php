<div class="sideBar bg-dark text-white rounded-3 shadow-lg w-64 d-flex flex-column">

    <style>
        .sideBar {
            min-height: 100vh;
        }

        .sideBar input::placeholder {
            color: #ccc;
        }

        .sideBar .form-control:focus {
            box-shadow: none;
            border: 1px solid #0d6efd;
            background-color: #444;
            color: #fff;
        }

        .sideBar::-webkit-scrollbar {
            width: 5px;
        }

        .sideBar::-webkit-scrollbar-thumb {
            background: #555;
            border-radius: 10px;
        }
    </style>
    <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom border-secondary">

        <!-- LEFT: Back + Toggle -->
        <div class="d-flex align-items-center gap-2">

            <!-- BACK BUTTON -->
            <button onclick="history.back()" class="btn btn-sm btn-outline-light">
                <i class="bi bi-arrow-left"></i>
            </button>

            <!-- TOGGLE -->
            <button id="sidebarToggle" class="btn btn-sm btn-outline-light">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <!-- LOGO -->
        <img src="{{ asset('dashboard-img/logo-old.svg') }}" alt="logo" width="120">

    </div>

    <!-- FILTERS -->
    <div id="surveySidebar" class="sideBarMenu p-3 flex-grow-1 overflow-auto">

        <h6 class="mb-3 fw-semibold text-light">Filters</h6>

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
