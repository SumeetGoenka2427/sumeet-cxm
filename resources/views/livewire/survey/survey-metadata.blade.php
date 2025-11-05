<div class="dashboardMain mainSection bg-light pb-4 ps-0">
    <div class="container-fluid">
    <div class="row px-md-1">
        <div class="col-md-3 px-md-2">
             <div class="cardBox languageFilter">
                        {{-- <div class="card-header pb-3 bg-white border-bottom">
                            <h5 class="mb-0 fw-semibold fs-6"></h5>
                        </div> --}}
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush tamplateListing">
                                <!--[if BLOCK]><![endif]-->
                                <li wire:key="lang-hi" wire:click="$set('selectedLanguage', 'hi')"
                                    style="cursor:pointer;" class="list-group-item list-group-item-action active">
                                    Dashboard
                                </li>
                                <li wire:key="lang-gu" wire:click="$set('selectedLanguage', 'gu')"
                                    style="cursor:pointer;" class="list-group-item list-group-item-action">
                                    Dashboard
                                </li>
                             
                                <!--[if ENDBLOCK]><![endif]-->
                            </ul>

                        </div>
                    </div>
        </div>
        <div class="col-md-9 px-md-2">
            <form wire:submit.prevent="saveAll" class="surveyForm">

                {{-- 🔑 Key Fields --}}
                <div class="cardBox mb-3">
                    <h5 class="fs-6 fw-semibold mb-3">Key Fields</h5>
                    <small class="text-muted d-block mb-3">
                        Field 1 is <strong>required</strong> and Field 2 is <strong>optional</strong>.
                    </small>

                    <div class="row g-3">
                        @foreach ($keyFields as $index => $field)
                            <div class="col-md-6 d-flex align-items-center gap-2">
                                <input type="text" class="form-control" placeholder="Field 1"
                                    wire:model.defer="keyFields.{{ $index }}.key_field_1" required>

                                <select class="form-select"
                                    wire:model.defer="keyFields.{{ $index }}.validation_1"
                                    style="max-width: 130px;">
                                    <option value="">Validation</option>
                                    <option value="string">String</option>
                                    <option value="number">Number</option>
                                    <option value="email">Email</option>
                                    <option value="phone">Phone</option>
                                </select>
                            </div>

                            <div class="col-md-6 d-flex align-items-center gap-2">
                                <input type="text" class="form-control" placeholder="Field 2"
                                    wire:model.defer="keyFields.{{ $index }}.key_field_2">

                                <select class="form-select"
                                    wire:model.defer="keyFields.{{ $index }}.validation_2"
                                    style="max-width: 130px;">
                                    <option value="">Validation</option>
                                    <option value="string">String</option>
                                    <option value="number">Number</option>
                                    <option value="email">Email</option>
                                    <option value="phone">Phone</option>
                                </select>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- 🧭 Filter Fields --}}
                <div class="cardBox mb-3">
                    <h5 class="fs-6 fw-semibold mb-3">Filter Fields</h5>
                    <small class="text-muted d-block mb-3">
                        Use for <strong>hierarchical mapping</strong> — e.g. Country → State → District.
                        Helps structure your data relationships efficiently.
                    </small>

                    <div class="row g-3">
                        @foreach ($filterFields as $index => $field)
                            @for ($i = 1; $i <= 5; $i++)
                                <div class="col-md-5 col-lg-2 d-flex align-items-center gap-2">
                                    <input type="text" class="form-control" placeholder="Field {{ $i }}"
                                        wire:model.defer="filterFields.{{ $index }}.filter_{{ $i }}">

                                    <select class="form-select"
                                        wire:model.defer="filterFields.{{ $index }}.validation_{{ $i }}"
                                        style="max-width: 130px;">
                                        <option value="">Validation</option>
                                        <option value="string">String</option>
                                        <option value="number">Number</option>
                                        <option value="email">Email</option>
                                        <option value="phone">Phone</option>
                                    </select>
                                </div>
                            @endfor
                        @endforeach
                    </div>
                </div>

                {{-- ⚙️ Custom Fields --}}
                <div class="cardBox mb-3">
                    <h5 class="fs-6 fw-semibold mb-3">Custom Fields</h5>
                    <small class="text-muted d-block mb-3">
                        Add your own <strong>extra custom fields</strong>. You can create up to <strong>15
                            total</strong>.
                    </small>

                    <div class="row g-2 mb-3">
                        @foreach ($customFields as $index => $field)
                            <div class="col-md-6 col-lg-4 d-flex align-items-center gap-2">
                                <input type="text" class="form-control" placeholder="Enter Custom Field"
                                    wire:model.defer="customFields.{{ $index }}.name">

                                <select class="form-select"
                                    wire:model.defer="customFields.{{ $index }}.validation"
                                    style="max-width: 130px;">
                                    <option value="">Validation</option>
                                    <option value="string">String</option>
                                    <option value="number">Number</option>
                                    <option value="email">Email</option>
                                    <option value="phone">Phone</option>
                                </select>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <button type="button" class="btn btn-success btn-sm" wire:click="addCustomField"
                            @if (count($customFields) >= 15) disabled @endif>
                            + Add More
                        </button>

                        <div class="flex-grow-1 mx-3">
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar" role="progressbar"
                                    style="width: {{ (count($customFields) / 15) * 100 }}%;"></div>
                            </div>
                        </div>

                        <span class="text-muted small">{{ $remaining }} left</span>
                    </div>
                </div>



                {{-- 💾 Footer --}}
                <div class="mt-4 d-flex gap-2 justify-content-center">
                    <button type="submit" class="btn orangeBtn">Save All</button>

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
