<div class="p-6 bg-gray-100 rounded-lg shadow-md"
    style="font-family: '{{ $survey['font'] }}'; color: {{ $survey['text_color'] }};">
    <div class="" style="padding-top:120px">
        <div class="container-fluid">
            @if ($infoFields)
                <form wire:submit.prevent="saveUserInfo">
                    <div class="d-flex justify-content-center">
                        <div class="card border-0 shadow-sm p-3 mb-3" style="width: 600px;">
                            <h5 class="fw-semibold text-primary mb-3 text-center">User Information</h5>

                            @foreach ($infoFieldsData as $index => $field)
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        {{ $field->label }}
                                        @if (isset($field->is_required))
                                            <span class="text-danger">*</span>
                                        @endif
                                    </label>

                                    @if ($field->type === 'text')
                                        <input type="text" class="form-control" placeholder="{{ $field->label }}"
                                            wire:model.lazy="userInfo.{{ $index }}">
                                    @elseif ($field->type === 'number')
                                        <input type="number" class="form-control" placeholder="{{ $field->label }}"
                                            wire:model.lazy="userInfo.{{ $index }}">
                                    @elseif ($field->type === 'email')
                                        <input type="email" class="form-control" placeholder="{{ $field->label }}"
                                            wire:model.lazy="userInfo.{{ $index }}">
                                    @elseif ($field->type === 'date')
                                        <input type="date" class="form-control"
                                            wire:model.lazy="userInfo.{{ $index }}">
                                    @elseif ($field->type === 'select')
                                        <select class="form-select" wire:model.lazy="userInfo.{{ $index }}">
                                            <option value="">Select {{ $field->label }}</option>
                                            @foreach ($field->options as $option)
                                                <option value="{{ $option }}">{{ $option }}</option>
                                            @endforeach
                                        </select>
                                    @elseif ($field->type === 'radio')
                                        <div>
                                            @foreach ($field->options as $option)
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio"
                                                        wire:model.lazy="userInfo.{{ $index }}"
                                                        value="{{ $option }}">
                                                    <label class="form-check-label">{{ $option }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    @error("userInfo.$index")
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach

                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-success">
                                     Save
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            @else
                @if (!$showQuestions)
                    <h2 class="text-xl font-bold mb-4 text-center">Survey config</h2>
                    <div class="mb-4 text-center">
                        <label class="mr-2">Choose Template:</label>
                        <select wire:model="selectedTemplate" class="border rounded p-2">
                            <option value="default">Default</option>
                            <option value="template-2">Template 2</option>
                        </select>
                    </div>
                    @if ($this->survey->is_multilingual == 1)
                        <div class="mb-4 text-center">
                            <label>Choose Language:</label>
                            <select wire:model="selectedLanguage" class="border rounded p-2">
                                <option value="en">English</option>
                                @foreach ($survey->languages as $lang)
                                    <option value="{{ $lang->code }}">{{ $lang->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="text-center">
                        <button wire:click="startSurvey" class="btn btn-success btn-sm text-white px-4 py-2 rounded">
                            Start Survey
                        </button>
                    </div>
                @else
                    {{-- Iframe-Style Survey Preview --}}
                    <div class="iframe-preview-section">
                        <h2 class="text-xl font-bold mb-4 text-center">{{ __('Survey Preview') }}</h2>

                        {{-- Device Size Controls --}}
                        <div class="device-controls text-center mb-4">
                            <div class="btn-group" role="group">
                                <button type="button"
                                    class="btn btn-sm {{ $previewDevice === 'mobile' ? 'btn-primary' : 'btn-outline-primary' }}"
                                    wire:click="setPreviewDevice('mobile')">
                                    📱 Mobile (375px)
                                </button>
                                <button type="button"
                                    class="btn btn-sm {{ $previewDevice === 'tablet' ? 'btn-primary' : 'btn-outline-primary' }}"
                                    wire:click="setPreviewDevice('tablet')">
                                    📱 Tablet (768px)
                                </button>
                                <button type="button"
                                    class="btn btn-sm {{ $previewDevice === 'desktop' ? 'btn-primary' : 'btn-outline-primary' }}"
                                    wire:click="setPreviewDevice('desktop')">
                                    🖥️ Desktop (100%)
                                </button>
                            </div>
                        </div>

                        {{-- Preview Container --}}
                        <div class="preview-container" style="display: flex; justify-content: center; margin: 0 auto;">
                            <div class="iframe-simulator" wire:key="iframe-{{ $previewDevice }}"
                                style="
                                width: {{ $previewWidth }};
                                max-width: {{ $previewMaxWidth }};
                                height: {{ $previewHeight }};
                                border: 3px solid #dee2e6;
                                border-radius: 12px;
                                background: #ffffff;
                                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
                                overflow: hidden;
                                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                                position: relative;
                                margin: 0 auto;
                            ">


                                {{-- Survey Content Area --}}
                                <div class="survey-content-area"
                                    style="
                                width: 100%;
                                height: 100%;
                                overflow-y: auto;
                                padding: 20px;
                                box-sizing: border-box;
                            ">
                                    @if (!$completed)
                                        @php
                                            $question = $currentQuestions[$currentQuestionIndex] ?? null;
                                        @endphp

                                        @if ($question)
                                            @include($templateView, [
                                                'question' => $question,
                                                'survey' => $survey,
                                                'currentQuestionIndex' => $currentQuestionIndex,
                                            ])
                                        @endif
                                    @else
                                        <div class="text-center py-5 pb-3">
                                            <lottie-player src="{{ asset('dashboard-img/thank-you.json') }}" loop
                                                autoplay
                                                style="width: 200px;height: 200px; margin: auto"></lottie-player>
                                            <p class="text-muted">Thank you for completing the survey!</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Dimensions Display --}}
                        <div class="dimensions-info text-center mt-3">
                            <span class="badge bg-secondary">{{ $this->getDeviceDisplayText() }}</span>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>



</div>
