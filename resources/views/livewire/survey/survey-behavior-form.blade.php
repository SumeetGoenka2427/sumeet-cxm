    <div class="container">
        @livewire('survey.survey-sidebar', ['surveyId' => $surveyId])
        <div class="dashboardMain mainSection pb-4">
            @include('layouts.survey-nav-header')


            @if (session()->has('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @endif
            <div class="row px-md-1">
                <div class="col-md-12 px-md-2">
                    <form wire:submit.prevent="save" class="surveyForm">
                        {{-- Captions --}}
                        <div class="cardBox mb-3">
                            <h5 class="fs-6 mb-3">Language</h5>
                            <div class="cstmCheckbox mb-3">
                                <input class="form-check-input" type="checkbox" id="multilingualToggle"
                                    wire:model="is_multilingual" wire:change="updateMultilingual"
                                    @checked($is_multilingual)>
                                <label class="form-check-label" for="multilingualToggle">
                                    Enable Multilingual Survey
                                </label>
                            </div>

                            @if ($is_multilingual)
                                <div class="multilingual-settings">
                                    <h5 class="mb-3 fs-6">Survey Languages</h5>

                                    @if (count($selectedLanguages) > 0)
                                        <div class="mb-3">
                                            <label class="form-label">Selected Languages:</label>
                                            <div class="d-flex flex-wrap gap-2 selectedLanguage">
                                                @foreach ($selectedLanguages as $index => $langId)
                                                    @php
                                                        $language = $languages->firstWhere('id', $langId);
                                                    @endphp
                                                    @if ($language)
                                                        <div
                                                            class="badge bg-primary d-flex align-items-center gap-2 p-2">
                                                            <span>{{ $language->name }} ({{ $language->code }})</span>
                                                            <button type="button" class="btn-close btn-close-white"
                                                                wire:click="removeLanguage({{ $index }})"
                                                                style="font-size: 0.7rem;"></button>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <div class="row align-items-end">
                                        <div class="col-md-3">
                                            <label class="form-label">Add Language</label>
                                            <select class="form-select mb-0" wire:model="newLanguageId"
                                                wire:change='selectLang'>
                                                <option value="">-- Select a Language --</option>
                                                @foreach ($this->availableLanguages as $lang)
                                                    <option value="{{ $lang->id }}">
                                                        {{ $lang->name }} ({{ $lang->code }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('newLanguageId')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <button type="button" class="btn btn-primary" wire:click="addLanguage"
                                                wire:loading.attr="disabled" wire:target="addLanguage"
                                                @disabled(!$newLanguageId)>
                                                <i class="fas fa-plus me-1"></i>
                                                <span wire:loading.remove wire:target="addLanguage">Add Language</span>
                                                <span wire:loading wire:target="addLanguage">Adding...</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Navigation --}}
                        <div class="row  px-md-1">
                            <div class="col-lg-6 mb-3 px-md-2">
                                <div class="cardBox h-100">
                                    <h5 class="fs-6 mb-3">Navigation & Incomplete Surveys</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Incomplete Survey Action</label>
                                        <select wire:model="incomplete_action" class="form-select">
                                            <option value="save_progress">Save Progress</option>
                                            <option value="discard">Discard Responses</option>
                                            <option value="remind_later">Remind Later</option>
                                        </select>
                                    </div>
                                    {{-- <div class="d-flex align-items-center justify-content-between">
                            <span class="fs-8 fw-medium">Show Back/Next Buttons</span>
                            <input type="checkbox" class="form-check-input d-none" wire:model="show_back_next_buttons"
                                id="showNav">
                            <label class="form-check-label toggleSwitch" for="showNav"></label>
                        </div> --}}
                                </div>
                            </div>
                            <div class="col-md-6 mb-3 px-md-2">
                                <div class="cardBox">
                                    <h5 class="fs-6 mb-3">Survey Validity & Deduplication</h5>

                                    <div class="mb-3">
                                        <label class="form-label">Survey Validity (Days)</label>
                                        <input type="number" wire:model="validity_days" class="form-control"
                                            placeholder="e.g. 7">
                                    </div>

                                    <div class="mb-3">
                                        <div class="cstmCheckbox d-flex align-items-center gap-2">
                                            <input class="form-check-input dedupe-checkbox d-none" type="checkbox"
                                                id="dedupeToggle" wire:model.live="dedupe_enabled"
                                                @checked($dedupe_enabled)>

                                            <label class="form-check-label mb-0" for="dedupeToggle">
                                                Enable Deduplication
                                            </label>
                                        </div>
                                        @if ($dedupe_enabled)
                                            <div class="mt-2">
                                                <label class="form-label">Deduplication Period (Days)</label>
                                                <input type="number" wire:model="dedupe_days" class="form-control"
                                                    placeholder="e.g. 30">
                                            </div>
                                            {{-- NEW: Deduplication Type --}}
                                            <div class="mt-3">
                                                <label class="form-label">Deduplication Type</label>

                                                <div class="customRadioGroup mb-2">
                                                    <input class="form-check-input d-none" type="radio"
                                                        wire:model="dedupe_type" value="trigger_based"
                                                        id="triggerBased">
                                                    <label class="form-check-label fw-medium" for="triggerBased">
                                                        Trigger Based
                                                    </label>
                                                </div>

                                                <div class="customRadioGroup mb-2">
                                                    <input class="form-check-input d-none" type="radio"
                                                        wire:model="dedupe_type" value="response_based"
                                                        id="responseBased">
                                                    <label class="form-check-label fw-medium" for="responseBased">
                                                        Response Based
                                                    </label>
                                                </div>

                                                <div class="customRadioGroup mb-2">
                                                    <input class="form-check-input d-none" type="radio"
                                                        wire:model="dedupe_type" value="within_journey"
                                                        id="withinJourney">
                                                    <label class="form-check-label fw-medium" for="withinJourney">
                                                        Within Journey
                                                    </label>
                                                </div>

                                                <div class="customRadioGroup mb-2">
                                                    <input class="form-check-input d-none" type="radio"
                                                        wire:model="dedupe_type" value="across_journey"
                                                        id="acrossJourney">
                                                    <label class="form-check-label fw-medium" for="acrossJourney">
                                                        Across Journey
                                                    </label>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>

                        {{-- Social Media --}}
                        <div class="cstmCheckbox mb-3">
                            <input type="checkbox" class="form-check-input d-none" wire:click="showSocial"
                                id="socialToggle" @checked($social_enabled)>
                            <label class="form-check-label" for="socialToggle">
                                Enable Social Media Push for Promoters (NPS rating 9–10)
                            </label>
                        </div>

                        @if ($social_enabled)
                            <div class="cardBox mb-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">LinkedIn URL</label>
                                        <input type="url" wire:model="linkedin_url" class="form-control"
                                            placeholder="https://linkedin.com/...">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">YouTube URL</label>
                                        <input type="url" wire:model="youtube_url" class="form-control"
                                            placeholder="https://youtube.com/...">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Instagram URL</label>
                                        <input type="url" wire:model="instagram_url" class="form-control"
                                            placeholder="https://instagram.com/...">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Google Page URL</label>
                                        <input type="url" wire:model="google_page_url" class="form-control"
                                            placeholder="https://g.page/...">
                                    </div>
                                </div>

                            </div>
                        @endif
                        <div class="text-center">
                            <button type="submit" class="btn orangeBtn px-4">Save Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
