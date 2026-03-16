            <div class="container">
                @livewire('survey.survey-sidebar', ['surveyId' => $surveyId])
                <div class="dashboardMain mainSection pb-4">
                    @include('layouts.survey-nav-header')
                    {{-- ======================== EDIT MODE ======================== --}}
                    @if (!$viewMode)
                        <form wire:submit.prevent="saveAll" class="surveyForm">

                            {{-- 🔑 Key Fields --}}
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-body">
                                    <h5 class="fw-semibold mb-3">Key Fields</h5>
                                    <small class="text-muted d-block mb-4">
                                        Field 1 is <strong>required</strong> and Field 2 is
                                        <strong>optional</strong>.
                                    </small>

                                    <div class="row g-3">
                                        @foreach ($keyFields as $index => $field)
                                            <div class="col-md-6 d-flex align-items-center gap-2">
                                                <input type="text" class="form-control" placeholder="Field 1"
                                                    wire:model.defer="keyFields.{{ $index }}.key_field_1"
                                                    required>
                                                <select class="form-select"
                                                    wire:model.defer="keyFields.{{ $index }}.validation_1"
                                                    style="max-width:130px;">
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
                                                    style="max-width:130px;">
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
                            </div>

                            {{-- 🧭 Filter Fields --}}
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-body">

                                    <h5 class="fw-semibold mb-2">Filter Fields</h5>

                                    <small class="text-muted d-block mb-4">
                                        Use for <strong>hierarchical mapping</strong> — e.g. Country → State → District.
                                    </small>

                                    <div class="row gy-4 gx-3">
                                        @foreach ($filterFields as $index => $field)
                                            @for ($i = 1; $i <= 5; $i++)
                                                <div class="col-md-6 col-lg-3">

                                                    <div class="d-flex flex-column gap-2">

                                                        <input type="text" class="form-control"
                                                            placeholder="Field {{ $i }}"
                                                            wire:model.defer="filterFields.{{ $index }}.filter_{{ $i }}">

                                                        <select class="form-select"
                                                            wire:model.defer="filterFields.{{ $index }}.validation_{{ $i }}">
                                                            <option value="">Validation</option>
                                                            <option value="string">String</option>
                                                            <option value="number">Number</option>
                                                            <option value="email">Email</option>
                                                            <option value="phone">Phone</option>
                                                        </select>

                                                    </div>

                                                </div>
                                            @endfor
                                        @endforeach
                                    </div>

                                </div>
                            </div>

                            {{-- ⚙️ Custom Fields --}}
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-body">
                                    <h5 class="fw-semibold mb-3">Custom Fields</h5>
                                    <small class="text-muted d-block mb-4">
                                        Add your own <strong>extra custom fields</strong>.
                                        You can create up to <strong>15 total</strong>.
                                    </small>

                                    <div class="row g-3 mb-3">
                                        @foreach ($customFields as $index => $field)
                                            <div class="col-md-6 col-lg-4 d-flex align-items-center gap-2">
                                                <input type="text" class="form-control"
                                                    placeholder="Enter Custom Field"
                                                    wire:model.defer="customFields.{{ $index }}.name">
                                                <select class="form-select"
                                                    wire:model.defer="customFields.{{ $index }}.validation"
                                                    style="max-width:130px;">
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
                                        <button type="button" class="btn btn-success btn-sm"
                                            wire:click="addCustomField"
                                            @if (count($customFields) >= 15) disabled @endif>
                                            + Add More
                                        </button>

                                        <div class="flex-grow-1 mx-3">
                                            <div class="progress" style="height:6px;">
                                                <div class="progress-bar" role="progressbar"
                                                    style="width:{{ (count($customFields) / 15) * 100 }}%;">
                                                </div>
                                            </div>
                                        </div>

                                        <span class="text-muted small">{{ $remaining }} left</span>
                                    </div>
                                </div>
                            </div>

                            {{-- 💾 Footer --}}
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-warning px-5 fw-semibold">
                                    <i class="bi bi-save me-1"></i> Save All
                                </button>
                            </div>
                        </form>

                        {{-- ======================== VIEW MODE ======================== --}}
                    @else
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-semibold mb-0">Saved Metadata</h5>
                                    <button class="btn btn-outline-primary btn-sm" wire:click="editMetaFields">
                                        <i class="bi bi-pencil me-1"></i> Edit Meta
                                    </button>
                                </div>

                                <div class="mb-3">
                                    <strong>Key Fields:</strong>
                                    <ul class="mb-0 mt-1">
                                        <li>{{ $keyFields[0]['key_field_1'] ?? '-' }}
                                            ({{ $keyFields[0]['validation_1'] ?? 'string' }})</li>
                                        <li>{{ $keyFields[0]['key_field_2'] ?? '-' }}
                                            ({{ $keyFields[0]['validation_2'] ?? 'string' }})</li>
                                    </ul>
                                </div>

                                <div class="mb-3">
                                    <strong>Filters:</strong>
                                    <ul class="mb-0 mt-1">
                                        @foreach ($filterFields[0] as $f)
                                            @if ($f)
                                                <li>{{ $f }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="mb-3">
                                    <strong>Custom Fields:</strong>
                                    <ul class="mb-0 mt-1">
                                        @foreach ($customFields as $cf)
                                            @if ($cf['name'])
                                                <li>{{ $cf['name'] }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="mt-3">
                                    <button type="button" wire:click="downloadSample"
                                        class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-download me-1"></i> Download Sample Excel
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- 🔐 Token + API Docs --}}
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <h5 class="fw-semibold mb-3">API Access & One-Time Token</h5>

                                <div class="row g-3 align-items-end mb-3">
                                    <div class="col-md-6">
                                        <button type="button" class="btn btn-primary" wire:click="generateToken"
                                            @if ($token_exists) disabled @endif>
                                            <i class="bi bi-key me-1"></i> Generate Token (one-time)
                                        </button>

                                        @if ($token_exists)
                                            <span class="badge bg-success ms-2">Token exists (metadata
                                                locked)</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Access Token (masked)</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" readonly
                                            value="{{ $token_masked ?? 'Not generated yet' }}">
                                        @if ($token_plain_once)
                                            <button class="btn btn-outline-secondary" type="button"
                                                id="copyPlainToken"
                                                onclick="navigator.clipboard.writeText('{{ $token_plain_once }}').then(()=>toastr.success('Token copied to clipboard'))">
                                                Copy Plain Token
                                            </button>
                                        @endif
                                    </div>
                                    <small class="text-muted">
                                        The plain token is shown only once after generation — save it securely.
                                    </small>
                                </div>

                                <hr>

                                {{-- 📘 API Docs Section --}}
                                <h6 class="fw-semibold mb-2">API Documentation (example)</h6>

                                <div class="mb-3">
                                    <strong>Metadata Endpoint</strong>
                                    <pre class="bg-light p-2 rounded small mb-3">
/api/surveys/{{ $surveyHash }}/metadata
                                </pre>

                                    <strong>Submit Responses Endpoint</strong>
                                    <pre class="bg-light p-2 rounded small mb-3">
POST /api/surveys/{{ $surveyHash }}/responses
                                </pre>

                                    <strong>Headers</strong>
                                    <pre class="bg-light p-2 rounded small mb-3">
Access-Token: &lt;ACCESS_TOKEN&gt;
Content-Type: application/json
                                </pre>

                                    <strong>Example cURL</strong>
                                    <pre class="bg-light p-2 rounded small mb-3">
curl -X POST \
  -H "Access-Token: {{ $token_masked ?? '&lt;ACCESS_TOKEN&gt;' }}" \
  -H "Content-Type: application/json" \
  -d '[
    {
      "key_fields": {
        @if (!empty($keyFields[0]['key_field_1']))
"{{ $keyFields[0]['key_field_1'] }}": "sample_{{ $keyFields[0]['key_field_1'] }}@example.com"
@endif
        @if (!empty($keyFields[0]['key_field_2']))
, "{{ $keyFields[0]['key_field_2'] }}": "value_{{ $keyFields[0]['key_field_2'] }}"
@endif
      },
      "filter_fields": {
        @php
            $filters = collect($filterFields[0] ?? [])->filter(fn($f) => !empty($f));
        @endphp
        @foreach ($filters as $i => $f)
"{{ $f }}": "sample_{{ $f }}"@if (!$loop->last)
,
@endif
@endforeach
      },
      "metadata": {
        @php
            $customs = collect($customFields ?? [])->filter(fn($cf) => !empty($cf['name']));
        @endphp
        @foreach ($customs as $i => $cf)
"{{ $cf['name'] }}": "value_{{ $cf['name'] }}"@if (!$loop->last)
,
@endif
@endforeach
      }
    }
  ]' \
  https://your-app.test/api/surveys/{{ $surveyHash }}/responses
                                </pre>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
