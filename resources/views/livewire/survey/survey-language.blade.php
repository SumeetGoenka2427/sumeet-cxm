            <div class="container surveyForm">
                @livewire('survey.survey-sidebar', ['surveyId' => $surveyId])
                <div class="dashboardMain mainSection pb-4">
@include('layouts.survey-nav-header')
                    <h2 class="fs-5 fw-semibold mb-4 text-center">Survey: {{ $survey->name }}</h2>

                    @if (empty($availableLanguages) || count($availableLanguages) === 0)
                        <div class="alert alert-warning d-flex justify-content-between align-items-center" role="alert">
                            <span>Please add languages from settings.</span>

                            @if (!empty($surveyId))
                                <a href="{{ route('survey.behavior', ['surveyId' => base64_encode($surveyId)]) }}"
                                    class="btn btn-sm btn-primary">
                                    Go to Settings
                                </a>
                            @else
                                <button class="btn btn-sm btn-secondary" disabled>Go to Settings</button>
                            @endif
                        </div>
                    @else
                        <div class="cardBox mb-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="mb-1 text-orange">
                                        <i class="fas fa-language me-2"></i>Translate New Content
                                    </h6>
                                    <small class="text-muted">
                                        Translate any new questions or options that were added after the initial
                                        translation.
                                        @php
                                            $newQuestionCount = count($newContent['questions'] ?? []);
                                            $newOptionCount = count($newContent['options'] ?? []);
                                            $totalNew = $newQuestionCount + $newOptionCount;
                                        @endphp
                                        @if ($totalNew > 0)
                                            <br><strong class="text-warning fw-medium">
                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                {{ $totalNew }} new items need translation:
                                                {{ $newQuestionCount }} questions, {{ $newOptionCount }} options
                                            </strong>
                                        @else
                                            <br><span class="text-success">
                                                <i class="fas fa-check-circle me-1"></i>All content is translated
                                            </span>
                                        @endif
                                    </small>
                                </div>
                                <div class="d-flex gap-2">
                                    <button wire:click="refreshContent" class="btn orangeOutlineBtn btn-sm"
                                        wire:loading.attr="disabled" wire:target="refreshContent">
                                        <i class="fas fa-sync me-1"></i>
                                        <span wire:loading.remove wire:target="refreshContent">Refresh</span>
                                        <span wire:loading wire:target="refreshContent">
                                            <span class="spinner-border spinner-border-sm me-1"></span>Refreshing...
                                        </span>
                                    </button>
                                    @if ($totalNew > 0)
                                        <button wire:click="autoTranslateNewOptions" class="orangeBtn"
                                            wire:loading.attr="disabled" wire:target="autoTranslateNewOptions">
                                            <i class="fas fa-language me-1"></i>
                                            <span wire:loading.remove wire:target="autoTranslateNewOptions">Translate
                                                Now</span>
                                            <span wire:loading wire:target="autoTranslateNewOptions">
                                                <span
                                                    class="spinner-border spinner-border-sm me-1"></span>Translating...
                                            </span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="row px-md-1">
                        {{-- LEFT SIDEBAR: Dynamic Language List --}}
                        <div class="col-md-3 px-md-2">
                            <div class="cardBox languageFilter">
                                <div class="card-header pb-3 bg-white border-bottom">
                                    <h5 class="mb-0 fs-6">Language</h5>
                                </div>
                                <div class="card-body p-0">
                                    <ul class="list-group list-group-flush tamplateListing">
                                        @foreach ($availableLanguages as $code => $language)
                                            <li wire:key="lang-{{ $code }}"
                                                wire:click="selectLanguage('{{ $code }}')"
                                                style="cursor:pointer;" @class([
                                                    'list-group-item',
                                                    'list-group-item-action',
                                                    'active' => $selectedLanguage === $code,
                                                ])>
                                                {{ $language }}
                                            </li>
                                        @endforeach
                                    </ul>

                                </div>
                            </div>
                        </div>

                        {{-- RIGHT SIDE: Translation Form --}}
                        <div wire:key="translation-table-{{ $selectedLanguage }}-{{ $translationVersion }}"
                            class="col-md-9 px-md-2">
                            @if (!empty($selectedLanguage) && isset($translations[$selectedLanguage]))
                                @php
                                    $lang = $selectedLanguage;
                                    $data = $translations[$lang];
                                @endphp

                                <div class="cardBox mb-3">

                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h4 class="fs-6 font-bold mb-4">Language: {{ $availableLanguages[$lang] }}</h4>
                                        <button class="orangeBtn mb-4" type="button" wire:click="surveyPreview"
                                            data-bs-toggle="modal" data-bs-target="#surveyPreviewModal">Preview</button>
                                    </div>

                                    <div class="table-responsive tableDivBox h-100">
                                        <table class="table bordered-table">
                                            <thead>
                                                <tr>
                                                    <th class="text-center border">S No.</th>
                                                    <th class="text-center border">Translated Question</th>
                                                    <th class="text-center border">Translated Options</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($questions as $q)
                                                    <tr>
                                                        <td class="text-center border">{{ $loop->iteration }}</td>
                                                        <td class="text-center border position-relative">
                                                            @php
                                                                $isNewQuestion = collect(
                                                                    $newContent['questions'] ?? [],
                                                                )->contains(function ($item) use ($q, $lang) {
                                                                    return $item['question_id'] == $q->id &&
                                                                        $item['language'] == $lang;
                                                                });
                                                            @endphp
                                                            @if ($isNewQuestion)
                                                                <div class="position-absolute top-0 end-0 mt-1 me-1">
                                                                    <span class="badge bg-warning text-dark"
                                                                        title="New content - needs translation">
                                                                        <i class="fas fa-exclamation-triangle"></i> NEW
                                                                    </span>
                                                                </div>
                                                            @endif
                                                            <input type="text"
                                                                wire:model="translations.{{ $lang }}.questions.{{ $q->id }}"
                                                                class="form-control text-center "
                                                                placeholder="{{ $isNewQuestion ? 'Auto-translate or enter manually' : '' }}"
                                                                data-bs-toggle="tooltip"
                                                                title="{{ $q->question ?? null }}" />
                                                        </td>
                                                        <td class="text-center border">
                                                            <ul class="list-unstyled">
                                                                @foreach ($q->options as $opt)
                                                                    @php
                                                                        $isNewOption = collect(
                                                                            $newContent['options'] ?? [],
                                                                        )->contains(function ($item) use ($opt, $lang) {
                                                                            return $item['option_id'] == $opt->id &&
                                                                                $item['language'] == $lang;
                                                                        });
                                                                    @endphp
                                                                    <li class="mb-2 position-relative">
                                                                        @if ($isNewOption)
                                                                            <div class="position-absolute top-0 end-0 mt-1 me-1"
                                                                                style="z-index: 10;">
                                                                                <span class="badge bg-warning text-dark"
                                                                                    title="New option - needs translation">
                                                                                    <i class="fas fa-plus"></i> NEW
                                                                                </span>
                                                                            </div>
                                                                        @endif
                                                                        <input type="text"
                                                                            wire:model="translations.{{ $lang }}.options.{{ $opt->id }}"
                                                                            class="form-control {{ $isNewOption ? 'border-warning' : '' }}"
                                                                            placeholder="{{ $isNewOption ? 'Auto-translate or enter manually' : '' }}"
                                                                            data-bs-toggle="tooltip"
                                                                            title="{{ $opt->option ?? null }}" />
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="text-end mt-3">
                                        <button wire:click="saveLanguage('{{ $lang }}')" class="btn orangeBtn">
                                            Save
                                        </button>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-info">Please select a language to view translations.</div>
                            @endif
                        </div>
                        <div wire:ignore.self class="modal fade" id="surveyPreviewModal" tabindex="-1"
                            aria-labelledby="surveyPreviewModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered modalDesign">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="surveyPreviewModalLabel">Survey Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        @if ($preview)
                                            <livewire:survey.survey-preview :surveyId="$surveyId" :onlyLanguage="$previewLanguage"
                                                :onlyMobile="true" wire:key="survey-preview-{{ $surveyId }}" />
                                        @else
                                            <div class="text-center py-4">
                                                <div class="spinner-border" role="status"></div>
                                                <p>Loading preview...</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @push('scripts')
                    <script>
                        function initCustomTooltips() {
                            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
                                const existing = bootstrap.Tooltip.getInstance(el);
                                if (existing) existing.dispose();
                            });

                            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
                                new bootstrap.Tooltip(el, {
                                    template: `
                    <div class="tooltip custom-tooltip" role="tooltip">
                        <div class="tooltip-arrow"></div>
                        <div class="tooltip-inner"></div>
                    </div>`
                                });
                            });
                        }

                        document.addEventListener("DOMContentLoaded", initCustomTooltips);

                        if (window.Livewire) {
                            Livewire.hook('morph.updated', initCustomTooltips);
                            Livewire.hook('message.processed', initCustomTooltips);
                            document.addEventListener('livewire:navigated', initCustomTooltips);
                        }
                    </script>
                @endpush
            </div>
