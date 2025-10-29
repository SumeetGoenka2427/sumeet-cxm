<div class="dashboardMain mainSection">
    <div class="container-fluid">
        <div class="container my-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form wire:submit.prevent="saveAll">
                        {{-- 🔑 Key Fields --}}
                        <div class="mb-4">
                            <h5 class="fw-bold mb-2"><i class="bi bi-key me-1"></i> Key Fields</h5>
                            <small class="text-muted d-block mb-3">
                                Field 1 is <strong>required</strong> and Field 2 is <strong>optional</strong>.
                            </small>

                            <div class="row g-3">
                                @foreach ($keyFields as $index => $field)
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Field 1"
                                            wire:model.defer="keyFields.{{ $index }}.key_field_1" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Field 2"
                                            wire:model.defer="keyFields.{{ $index }}.key_field_2">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <hr>

                        {{-- 🧭 Filter Fields --}}
                        <div class="mb-4">
                            <h5 class="fw-bold mb-2"><i class="bi bi-funnel me-1"></i> Filter Fields</h5>
                            <small class="text-muted d-block mb-3">
                                Use for <strong>hierarchical mapping</strong> — e.g. Country → State → District.
                                Helps structure your data relationships efficiently.
                            </small>

                            <div class="row g-3">
                                @foreach ($filterFields as $index => $field)
                                    @for ($i = 1; $i <= 5; $i++)
                                        <div class="col-md-4 col-lg-2">
                                            <input type="text" class="form-control"
                                                placeholder="Field {{ $i }}"
                                                wire:model.defer="filterFields.{{ $index }}.filter_{{ $i }}">
                                        </div>
                                    @endfor
                                @endforeach
                            </div>
                        </div>

                        <hr>

                        {{-- ⚙️ Custom Fields --}}
                        <div class="mb-4">
                            <h5 class="fw-bold mb-2"><i class="bi bi-sliders me-1"></i> Custom Fields</h5>
                            <small class="text-muted d-block mb-3">
                                Add your own <strong>extra custom fields</strong>. You can create up to <strong>15
                                    total</strong>.
                            </small>

                            <div class="row g-2 mb-3">
                                @foreach ($customFields as $index => $value)
                                    <div class="col-md-6 col-lg-4">
                                        <input type="text" class="form-control" placeholder="Enter Custom Field"
                                            wire:model.defer="customFields.{{ $index }}">
                                    </div>
                                @endforeach
                            </div>

                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <button type="button" class="btn btn-outline-primary btn-sm"
                                    wire:click="addCustomField" @if (count($customFields) >= 15) disabled @endif>
                                    + Add More
                                </button>

                                {{-- <div class="flex-grow-1 mx-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: {{ (count($customFields) / 15) * 100 }}%;"></div>
                                    </div>
                                </div> --}}

                                <span class="text-muted small">{{ $remaining }} left</span>
                            </div>
                        </div>

                        {{-- 💾 Footer --}}
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Save All</button>

                            @if ($hasMetadata)
                                <button type="button" wire:click="downloadSample" class="btn btn-outline-secondary">
                                    <i class="bi bi-download me-1"></i> Download Sample Excel
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
