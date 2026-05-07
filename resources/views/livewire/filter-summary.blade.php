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
        <div class="col-md-3">
            <label class="form-label small mb-1">Group Filter</label>
            <select class="form-select form-select-sm" wire:model.live="groupFilter">
                <option value="">Select Group Filter</option>
                @foreach ($filterData as $id => $value)
                    <option value="{{ $id }}">{{ $value }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="row g-2">

        

        @foreach (collect($filters)->sortBy('level') as $filter)
            @php
                $selectedGroupLevel = str_replace('filter_', '', $groupFilter);
            @endphp
            @if(!in_array($filter['level'], $hiddenLevels))
                <div class="col-md-2">
                    <label class="form-label small mb-1"> {{ $filter['label'] }} </label>
                    <select class="form-select form-select-sm" wire:model.live="selected.{{ $filter['level'] }}">
                        <option value=""> Select {{ $filter['label'] }} </option>
                        @foreach ($filter['values'] as $id => $value)
                            <option value="{{ $id }}"> {{ $value }} </option>
                        @endforeach
                    </select>
                </div>
            @endif
        @endforeach
    </div>
    <div class="d-flex gap-2 mt-4 text-end">
        {{-- <button class="btn btn-sm btn-primary px-3" wire:click="applyFilters">
            <i class="bi bi-check2"></i> Apply
        </button> --}}
        <button class="btn btn-sm btn-primary px-3" wire:click="applyFilters" wire:loading.attr="disabled"
            wire:target="applyFilters">

            <!-- Normal state -->
            <span wire:loading.remove wire:target="applyFilters">
                <i class="bi bi-check2"></i> Apply
            </span>

            <!-- Loading state -->
            <span wire:loading wire:target="applyFilters">
                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                Applying...
            </span>
        </button>

        <button class="btn btn-sm btn-outline-secondary px-3" wire:click="resetFilters" wire:loading.attr="disabled"
            wire:target="resetFilters">

            <!-- Normal state -->
            <span wire:loading.remove wire:target="resetFilters">
                Reset
            </span>

            <!-- Loading state -->
            <span wire:loading wire:target="resetFilters">
                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                Resetting...
            </span>
        </button>
    </div>
    <div class="cardBox p-3 mt-4">

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="mb-0 fw-semibold">NPS Summary</h6>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Filter Name</th>
                    <th class="text-center">Promoter Count</th>
                    <th class="text-center">Passive Count</th>
                    <th class="text-center">Detractor Count</th>
                    <th class="text-center">NPS Score</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($tableResults as $result)
                    <tr>
                        <td>{{ $result['value'] }}</td>
                        <td class="text-center">{{ $result['promoterCount'] }}</td>
                        <td class="text-center">{{ $result['passiveCount'] }}</td>
                        <td class="text-center">{{ $result['dectratorCount'] }}</td>
                        <td class="text-center"><span class="badge bg-success">{{ $result['npsScore'] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</div>
