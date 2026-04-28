<div class="sideBar bg-gray-100 rounded-lg shadow-md w-64 d-flex flex-column">

    <!-- HEADER -->
    <div class="d-flex gap-3 align-items-center headerleftDiv px-3 py-2 border-bottom">
        <button id="sidebarToggle" class="sidebarToggle" type="button">
            <i class="bi bi-list"></i>
        </button>
        <figure class="mb-0">
            <img src="{{ asset('dashboard-img/logo-old.svg') }}" alt="" width="140">
        </figure>
    </div>

    <!-- FILTERS -->
    <div id="surveySidebar" class="sideBarMenu p-3 flex-grow-1 overflow-auto">

        <h6 class="mb-3 fw-semibold text-dark">Filters</h6>

        <!-- Month 1 -->
        <div class="mb-3">
            <label class="small text-muted mb-1">Month 1</label>
            <input type="month" wire:model.defer="month1" class="form-control form-control-sm">
        </div>

        <!-- Month 2 -->
        <div class="mb-3">
            <label class="small text-muted mb-1">Month 2</label>
            <input type="month" wire:model.defer="month2" class="form-control form-control-sm">
        </div>

        <!-- Category -->
        <div class="mb-3">
            <label class="small text-muted mb-1">Category</label>
            <input type="text" wire:model.defer="category" placeholder="Optional"
                class="form-control form-control-sm">
        </div>

        <!-- APPLY BUTTON (IMPORTANT 🔥) -->
        <button wire:click="applyFilters" class="btn btn-primary btn-sm w-100 mt-2">
            Apply Filters
        </button>

    </div>

</div>
