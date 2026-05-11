<div class="surveyForm cardBox mb-3">

    <!-- HEADER -->
    <div class="row">
        <div class="col-12">
            <div class="filter-header">
                <h6>Apply Filters</h6>
            </div>
        </div>
    </div>

    <!-- GRID -->
    <div class="row">
        <div class="col-md-3">
            <!-- Start Date -->
            <div class="filter-group">
                <label class="form-label">Start Date</label>
                <input type="date" wire:model="start_date" class="form-control">
            </div>
        </div>
        <div class="col-md-3">
            <!-- End Date -->
            <div class="filter-group">
                <label class="form-label">End Date</label>
                <input type="date" wire:model="end_date" class="form-control">
            </div>
        </div>

        <!-- Dynamic Filters -->
        @foreach (collect($filters)->sortBy('level') as $filter)
            <div class="col-md-3">
                <div class="filter-group">
                    <label class="form-label">{{ $filter['label'] }}</label>

                    <select wire:model.live="selected.{{ $filter['level'] }}" class="form-select">
                        <option value="">Select </option>

                        @foreach ($filter['values'] as $id => $value)
                            <option value="{{ $id }}">{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        @endforeach

    </div>

    <!-- ACTIONS -->
    <div class="d-flex gap-2  justify-content-end pt-3 border-top">

        <!-- APPLY -->
        <button class="btn btn-sm btn-primary px-3" wire:click="applyFilters" wire:loading.attr="disabled"
            wire:target="applyFilters">

            <span wire:loading.remove wire:target="applyFilters">
                Apply Filters
            </span>

            <span wire:loading wire:target="applyFilters">
                <span class="loader"></span> Applying...
            </span>
        </button>

        <!-- RESET -->
        <button class="btn btn-sm btn-outline-secondary px-3" wire:click="resetFilters" wire:loading.attr="disabled"
            wire:target="resetFilters">

            <span wire:loading.remove wire:target="resetFilters">
                Reset
            </span>

            <span wire:loading wire:target="resetFilters">
                <span class="loader"></span> Resetting...
            </span>
        </button>

    </div>

</div>
