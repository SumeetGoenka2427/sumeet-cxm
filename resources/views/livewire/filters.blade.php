<div class="cardBox p-3 mb-3">

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="mb-0 fw-semibold">Filters</h6>


    </div>

    <div class="row g-2">

        {{-- Date Range --}}
        <div class="col-md-3">
            <label class="form-label small mb-1">Start Date</label>
            <input type="date" class="form-control form-control-sm" wire:model="start_date">
        </div>

        <div class="col-md-3">
            <label class="form-label small mb-1">End Date</label>
            <input type="date" class="form-control form-control-sm" wire:model="end_date">
        </div>
    </div>
    <div class="row g-2">

        {{-- Channel --}}
        @foreach (collect($filters)->sortBy('level') as $filter)
            <div class="col-md-2">
                <label class="form-label small mb-1">{{ $filter['label'] }}</label>

                <select class="form-select form-select-sm" wire:model.live="selected.{{ $filter['level'] }}">
                    <option value="">Select {{ $filter['label'] }}</option>
                    @foreach ($filter['values'] as $id => $value)
                        <option value="{{ $id }}">{{ $value }}</option>
                    @endforeach
                </select>
            </div>
        @endforeach
    </div>
    <div class="d-flex gap-2 mt-4 text-end">
        <button class="btn btn-sm btn-primary px-3" wire:click="applyFilters">
            <i class="bi bi-check2"></i> Apply
        </button>

        <button class="btn btn-sm btn-outline-secondary px-3" wire:click="resetFilters">
            Reset
        </button>
    </div>
    <!-- <div class="col-md-2">
            <label class="form-label small mb-1">Channel</label>
            <select class="form-select form-select-sm" wire:model="channel">
                <option value="">All</option>
                <option value="web">Web</option>
                <option value="email">Email</option>
                <option value="mobile">Mobile</option>
            </select>
        </div> -->




    {{-- Footer Actions --}}
    {{-- <div class="d-flex justify-content-end mt-3">
        <button class="btn btn-sm btn-outline-dark px-3" wire:click="export">
            <i class="bi bi-download"></i> Export Data
        </button>
    </div> --}}

</div>
