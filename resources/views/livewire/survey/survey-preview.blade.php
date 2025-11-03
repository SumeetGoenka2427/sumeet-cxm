<div class="" style="font-family: '{{ $survey['font'] }}'; color: {{ $survey['text_color'] }};">
    {{-- Iframe-Style Survey Preview --}}
    <div class="iframe-preview-section">
        <div class="d-flex justify-content-end align-items-center mb-3">
            {{-- <h2 class="fs-5 fw-bold mb-0 text-center">{{ __('Survey Preview') }}</h2> --}}

            {{-- Device Size Controls --}}
            @if (!$onlyMobile)
                <div class="device-controls text-center">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn {{ $previewDevice === 'mobile' ? 'active' : '' }}"
                            wire:click="setPreviewDevice('mobile')" title="Mobile View (375px)">
                            <i class="fa-solid fa-mobile-screen-button"></i>
                        </button>
                        <button type="button" class="btn {{ $previewDevice === 'tablet' ? 'active' : '' }}"
                            wire:click="setPreviewDevice('tablet')" title="Tablet View (768px)">
                            <i class="fa-solid fa-tablet-screen-button"></i>
                        </button>
                        <button type="button" class="btn {{ $previewDevice === 'desktop' ? 'active' : '' }}"
                            wire:click="setPreviewDevice('desktop')" title="Desktop View (100%)">
                            <i class="fa-solid fa-laptop"></i>
                        </button>
                    </div>
                </div>
            @endif
        </div>

        {{-- Preview Container --}}
        <div class="preview-container" style="display: flex; justify-content: center; margin: 0 auto;">
            <div class="iframe-simulator cardBox iframe-{{ $previewDevice }}" wire:key="iframe-{{ $previewDevice }}"
                style="
            width: {{ $previewWidth }};
            max-width: {{ $previewMaxWidth }};
            height: {{ $previewHeight }};
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            margin: 0 auto;
            font-family: '{{ $theme['font_family'] ?? 'Arial, sans-serif' }}';
            font-size: {{ $theme['font_size'] ?? 16 }}px;
            background-color: {{ $theme['background_color'] ?? '#ffffff' }};
            color: {{ $theme['text_color'] ?? '#000000' }};
        ">

                {{-- Header --}}
                @if (!empty($theme['header_text']) || !empty($theme['logo']))
                    <div class="survey-header text-center"
                        style="background-color: {{ $theme['header_color'] ?? '#000000' }}; color: #fff;    border-bottom: 4px solid #004182;">
                        @if (!empty($theme['logo']))
                                <img src="{{ Storage::url($theme['logo']) }}" alt="Logo"
                                    style="max-height: 25px;">
                        @endif

                        @if (!empty($theme['header_text']))
                            <span class="m-0 mt-1 d-block" style="color: #000">{{ $theme['header_text'] }}</span>
                        @endif
                    </div>
                @endif

                {{-- Survey Content Area --}}
                <div class="survey-content-area"
                    style="
                width: 100%;
                height: calc(100% - 100px);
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
                            <lottie-player src="{{ asset('dashboard-img/thank-you.json') }}" loop autoplay
                                style="width: 200px;height: 200px; margin: auto">
                            </lottie-player>
                            <p class="fw-semibold mt-3" style="color: {{ $survey['header_color'] ?? '#000' }}">
                                {{ $survey['thankyou_screen_text'] ?? 'Thank you for completing the survey!' }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Footer --}}
                @if (!empty($theme['footer_text']) || !empty($theme['branding_text']))
                    <div class="survey-footer text-center d-flex align-items-center gap-2 justify-content-between position-absolute bottom-0 w-100 start-0"
                        style="background-color: {{ $theme['footer_color'] ?? '#000000' }}; color: #fff;">
                        @if (!empty($theme['footer_text']))
                            <div>{{ $theme['footer_text'] }}</div>
                        @endif
                        @if (!empty($theme['branding_text']))
                            <small class="d-block">{{ $theme['branding_text'] }}</small>
                        @endif
                    </div>
                @endif
            </div>
        </div>


        {{-- Dimensions Display --}}
        <div class="dimensions-info text-center mt-3">
            <span class="badge bg-secondary">{{ $this->getDeviceDisplayText() }}</span>
        </div>
    </div>
</div>
