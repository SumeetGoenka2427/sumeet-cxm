<div class=""
    style="font-family: '{{ $theme['font_family'] ?? 'Arial, sans-serif' }}';
           font-size: {{ $theme['font_size'] ?? 16 }}px;
           color: {{ $theme['header_text_color'] ?? '#000000' }};">

    <div class="iframe-preview-section">
        <div class="d-flex justify-content-end align-items-center mb-3">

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
                    background-color: {{ $theme['background_color'] ?? '#ffffff' }};
                    color: {{ $theme['footer_text_color'] ?? '#000000' }};
                ">

                {{-- Header --}}
                @if (!empty($theme['header_text']) || !empty($theme['logo']))
                    {{-- Logo --}}
                    @if (!empty($theme['logo']))
                        <div class="d-flex justify-content-{{ $theme['logo_alignment'] ?? 'start' }}">
                            <img src="{{ Storage::url($theme['logo']) }}" alt="Logo"
                                style="max-height: 40px; margin-bottom: 8px;">
                        </div>
                    @endif
                    <div class="survey-header text-center"
                        style="
                            background-color: {{ $theme['header_color'] ?? '#004182' }};
                            color: {{ $theme['header_text_color'] ?? '#ffffff' }};
                            border-bottom: 4px solid #004182;
                            padding: 10px;
                        ">

                        {{-- Header Text --}}
                        @if (!empty($theme['header_text']))
                            <p class="m-0 fw-semibold" style="color: {{ $theme['header_text_color'] ?? '#fff' }}">
                                {!! $theme['header_text'] !!}
                            </p>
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

                    {{-- Caption & Sub-Caption (Moved outside header) --}}
                    @if (!empty($theme['caption']) || !empty($theme['sub_caption']))
                        <div class="text-center mb-3">
                            @if (!empty($theme['caption']))
                                <h6 class="mb-1 fw-semibold">
                                    {{ $theme['caption'] }}
                                </h6>
                            @endif
                            @if (!empty($theme['sub_caption']))
                                <small class="d-block">
                                    {{ $theme['sub_caption'] }}
                                </small>
                            @endif

                        </div>
                    @endif

                    {{-- Question or Completion --}}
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
                            <p class="fw-semibold mt-3" style="color: {{ $theme['header_color'] ?? '#000' }}">
                                {{ $theme['thankyou_screen_text'] ?? 'Thank you for completing the survey!' }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Footer --}}
                @if (!empty($theme['footer_text']) || !empty($theme['branding_text']))
                    <div class="survey-footer text-center d-flex align-items-center gap-2 justify-content-between position-absolute bottom-0 w-100 start-0"
                        style="
                            background-color: {{ $theme['footer_color'] ?? '#000000' }};
                            color: {{ $theme['footer_text_color'] ?? '#ffffff' }};
                            padding: 8px 12px;
                        ">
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
