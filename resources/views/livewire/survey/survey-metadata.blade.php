<div class=" dashboardMain main-wrapper">
    <div class="form-container">
        <form wire:submit.prevent="saveAll">

            {{-- 🔹 Key Fields Section --}}
            <div class="form-section">
                <h3><i class="bi bi-key"></i> Key Fields</h3>
                <small class="info-tag">Field 1 is <strong>required</strong> and Field 2 is
                    <strong>optional</strong>.</small>
                <div class="grid two-col mt-2">
                    @foreach ($keyFields as $index => $field)
                        <input type="text" placeholder="Field 1"
                            wire:model.defer="keyFields.{{ $index }}.key_field_1">
                        <input type="text" placeholder="Field 2"
                            wire:model.defer="keyFields.{{ $index }}.key_field_2">
                    @endforeach
                </div>
            </div>

            <div class="divider"></div>

            {{-- 🔹 Filter Fields Section --}}
            <div class="form-section">
                <h3><i class="bi bi-funnel"></i> Filter Fields</h3>
                <small class="info-tag">
                    Use for <strong>hierarchical mapping</strong> — e.g. Country → State → District.
                    Helps structure your data relationships efficiently.
                </small>
                <div class="grid five-col mt-2">
                    @foreach ($filterFields as $index => $field)
                        <input type="text" placeholder="Field 1"
                            wire:model.defer="filterFields.{{ $index }}.filter_1">
                        <input type="text" placeholder="Field 2"
                            wire:model.defer="filterFields.{{ $index }}.filter_2">
                        <input type="text" placeholder="Field 3"
                            wire:model.defer="filterFields.{{ $index }}.filter_3">
                        <input type="text" placeholder="Field 4"
                            wire:model.defer="filterFields.{{ $index }}.filter_4">
                        <input type="text" placeholder="Field 5"
                            wire:model.defer="filterFields.{{ $index }}.filter_5">
                    @endforeach
                </div>
            </div>

            <div class="divider"></div>

            {{-- 🔹 Custom Fields Section --}}
            <div class="form-section">
                <h3><i class="bi bi-sliders"></i> Custom Fields</h3>
                <small class="info-tag">
                    Add your own <strong>extra custom fields</strong>. You can create up to <strong>15 total</strong>
                    fields. One is shown by default.
                </small>

                <div class="custom-fields mt-2">
                    @foreach ($customFields as $index => $value)
                        <input type="text" placeholder="Enter Custom Field"
                            wire:model.defer="customFields.{{ $index }}">
                    @endforeach
                </div>

                <div class="custom-footer">
                    <button type="button" wire:click="addCustomField"
                        @if (count($customFields) >= 15) disabled @endif>
                        + Add More
                    </button>

                    <div class="progress-box">
                        <div class="progress-bar" style="width: {{ (count($customFields) / 15) * 100 }}%;"></div>
                    </div>
                    <span class="remaining">{{ $remaining }} left</span>
                </div>
            </div>

            <div class="form-footer mt-3">
                <button type="submit" class="save-btn">Save All</button>
            </div>

        </form>
    </div>
</div>
