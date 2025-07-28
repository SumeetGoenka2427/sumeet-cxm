<div>
    <div class="dashboardMain">
        <div class="profileHeader">
            <div class="d-flex align-items-center gap-2">
                <span id="greeting"></span>
            </div>
            <livewire:date-filter :filters="['survey', 'month', 'year', 'dateRange']" />
        </div>
        <div class="container-fluid">

            <div class="cardBox mb-3 border-0 p-2">

                <div class="table-responsive tableDiv p-1 border-0">
                    <div class="d-flex align-items-center gap-3 mb-4 pt-2">
                        <input type="text" class="form-control fs-7" wire:model.defer="search.lead_id"
                            placeholder="Lead ID" class="border p-2 rounded w-full">
                        <input type="text" class="form-control fs-7" wire:model.defer="search.state"
                            placeholder="State" class="border p-2 rounded w-full">
                        <input type="text" class="form-control fs-7" wire:model.defer="search.city"
                            placeholder="City" class="border p-2 rounded w-full">
                        <input type="text" class="form-control fs-7" wire:model.defer="search.source"
                            placeholder="Source" class="border p-2 rounded w-full">
                        <input type="text" class="form-control fs-7" wire:model.defer="search.nps_rating"
                            placeholder="NPS Rating" class="border p-2 rounded w-full">
                        <div>
                            <button wire:click="searchNow" class="btn btn-primary">
                                Search
                            </button>
                        </div>
                    </div>

                    <table class="table">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="border px-4 py-2">Lead ID</th>
                                <th class="border px-4 py-2">State</th>
                                <th class="border px-4 py-2">City</th>
                                <th class="border px-4 py-2">Source</th>
                                <th class="border px-4 py-2">Status</th>
                                <th class="border px-4 py-2">Project</th>
                                <th class="border px-4 py-2">NPS Rating</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($results as $row)
                                <tr>
                                    <td class="border px-4 py-2">{{ $row['Lead ID'] }}</td>
                                    <td class="border px-4 py-2">{{ $row['Lead State'] }}</td>
                                    <td class="border px-4 py-2">{{ $row['Lead City'] }}</td>
                                    <td class="border px-4 py-2">{{ $row['Lead Source'] }}</td>
                                    <td class="border px-4 py-2">{{ $row['Lead Status'] }}</td>
                                    <td class="border px-4 py-2">{{ $row['Project Description'] }}</td>
                                    <td class="border px-4 py-2">{{ $row['NPS Rating'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="border px-4 py-2 text-center">No results found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4 d-flex justify-content-center align-items-center gap-3 flex-wrap">
                        <button wire:click="prevPage" class="btn btn-sm btn-primary"
                            @if ($currentPage == 1) disabled @endif>
                            Previous
                        </button>

                        <span class="text-muted small">Page {{ $currentPage }} of {{ $totalPages }}</span>

                        <button wire:click="nextPage" class="btn btn-sm btn-primary"
                            @if ($currentPage == $totalPages) disabled @endif>
                            Next
                        </button>
                    </div>


                </div>
            </div>

            <div class="cardBox mb-3 border-0 p-2">
                <div class="alert alert-info mt-4" role="alert">
                    Search customer feedback using available meta field
                </div>
            </div>

        </div>
    </div>
</div>
