<div class="lw-filter-v1 mb-3">

    <style>.lw-filter-v1 .filter-card{background:#fff;border-radius:14px;padding:20px;box-shadow:0 10px 30px rgba(0,0,0,.05);border:1px solid #e5e7eb}.lw-filter-v1 .filter-header{margin-bottom:16px}.lw-filter-v1 .filter-header h6{font-weight:600;font-size:14px;color:#111827}.lw-filter-v1 .filter-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px}.lw-filter-v1 .filter-group{display:flex;flex-direction:column}.lw-filter-v1 .filter-group label{font-size:12px;color:#6b7280;margin-bottom:6px}.lw-filter-v1 .filter-input{background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:8px 10px;font-size:13px;transition:.2s}.lw-filter-v1 .filter-input:focus{outline:0;border-color:#6366f1;background:#fff;box-shadow:0 0 0 3px rgba(99,102,241,.15)}.lw-filter-v1 .filter-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:0}.lw-filter-v1 .btn-apply{background:linear-gradient(135deg,#6366f1,#4f46e5);border:none;color:#fff;padding:8px 16px;border-radius:10px;font-size:13px;font-weight:600;transition:.25s}.lw-filter-v1 .btn-apply:hover{transform:translateY(-1px);box-shadow:0 8px 20px rgba(99,102,241,.3)}.lw-filter-v1 .btn-reset{background:0 0;border:1px solid #d1d5db;color:#374151;padding:8px 16px;border-radius:10px;font-size:13px;transition:.2s}.lw-filter-v1 .btn-reset:hover{background:#f3f4f6}.lw-filter-v1 .loader{width:14px;height:14px;border:2px solid #fff;border-top:2px solid transparent;border-radius:50%;display:inline-block;animation:.6s linear infinite lwSpin;margin-right:6px}@keyframes lwSpin{to{transform:rotate(360deg)}}.lw-filter-v1 .filter-grid{gap:7px}
    </style>

    <div class="filter-card">

        <!-- HEADER -->
        {{-- <div class="filter-header">
            <h6>Filters</h6>
        </div> --}}

        <!-- GRID -->
        <div class="filter-grid">

            <!-- Start Date -->
            <div class="filter-group">
                <label class="fw-bold">Start Date</label>
                <input type="date" wire:model="start_date" class="filter-input">
            </div>

            <!-- End Date -->
            <div class="filter-group">
                <label class="fw-bold">End Date</label>
                <input type="date" wire:model="end_date" class="filter-input">
            </div>

            <!-- Dynamic Filters -->
            @foreach (collect($filters)->sortBy('level') as $filter)
                <div class="filter-group">
                    <label class="fw-bold">{{ $filter['label'] }}</label>

                    <select wire:model.live="selected.{{ $filter['level'] }}" class="filter-input">
                        <option value="">Select </option>

                        @foreach ($filter['values'] as $id => $value)
                            <option value="{{ $id }}">{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach

        </div>

        <!-- ACTIONS -->
        <div class="filter-actions">

            <!-- APPLY -->
            <button class="btn-apply" wire:click="applyFilters" wire:loading.attr="disabled" wire:target="applyFilters">

                <span wire:loading.remove wire:target="applyFilters">
                    Apply Filters
                </span>

                <span wire:loading wire:target="applyFilters">
                    <span class="loader"></span> Applying...
                </span>
            </button>

            <!-- RESET -->
            <button class="btn-reset" wire:click="resetFilters" wire:loading.attr="disabled" wire:target="resetFilters">

                <span wire:loading.remove wire:target="resetFilters">
                    Reset
                </span>

                <span wire:loading wire:target="resetFilters">
                    <span class="loader"></span> Resetting...
                </span>
            </button>

        </div>

    </div>

</div>
