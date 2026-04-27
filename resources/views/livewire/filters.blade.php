<div class="cardBox p-3 mb-3">

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="mb-0 fw-semibold">Filters</h6>

        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-primary px-3" wire:click="applyFilters">
                <i class="bi bi-check2"></i> Apply
            </button>

            <button class="btn btn-sm btn-outline-secondary px-3" wire:click="resetFilters">
                Reset
            </button>
        </div>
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

        {{-- Channel --}}
        <div class="col-md-2">
            <label class="form-label small mb-1">Channel</label>
            <select class="form-select form-select-sm" wire:model="channel">
                <option value="">All</option>
                <option value="web">Web</option>
                <option value="email">Email</option>
                <option value="mobile">Mobile</option>
            </select>
        </div>

        {{-- Survey --}}
        <div class="col-md-2">
            <label class="form-label small mb-1">Survey</label>
            <select class="form-select form-select-sm" wire:model="survey">
                <option value="">All</option>
                <option value="nps">NPS</option>
                <option value="csat">CSAT</option>
                <option value="ces">CES</option>
            </select>
        </div>

        {{-- Status --}}
        <div class="col-md-2">
            <label class="form-label small mb-1">Sentiment</label>
            <select class="form-select form-select-sm" wire:model="status">
                <option value="">All</option>
                <option value="positive">Positive</option>
                <option value="neutral">Neutral</option>
                <option value="negative">Negative</option>
            </select>
        </div>

    </div>

    {{-- Footer Actions --}}
    {{-- <div class="d-flex justify-content-end mt-3">
        <button class="btn btn-sm btn-outline-dark px-3" wire:click="export">
            <i class="bi bi-download"></i> Export Data
        </button>
    </div> --}}

</div>
