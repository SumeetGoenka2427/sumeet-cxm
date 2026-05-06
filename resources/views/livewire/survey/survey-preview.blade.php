<div class="" style="">

    <div class="iframe-preview-section">
        @if (!$onlyMobile)
            <div class="d-flex justify-content-end align-items-center mb-3">
                <div class="device-controls text-center d-flex align-items-center">
                    <div class="pageViewSelect me-3">
                        <select class="form-select" wire:model="surveyPageType" wire:change="updateSurveyPageType">
                            <option value="single">Single Page</option>
                            <option value="multi">Multi Page</option>
                        </select>

                    </div>
                    <div class="btn-group" role="group">

                        <button type="button" class="deviceBtn {{ $previewDevice === 'mobile' ? 'active' : '' }}"
                            wire:click="setPreviewDevice('mobile')" title="Mobile View (375px)">
                            <i class="fa-solid fa-mobile-screen-button"></i>
                        </button>
                        <button type="button" class="deviceBtn {{ $previewDevice === 'tablet' ? 'active' : '' }}"
                            wire:click="setPreviewDevice('tablet')" title="Tablet View (768px)">
                            <i class="fa-solid fa-tablet-screen-button"></i>
                        </button>
                        <button type="button" class="deviceBtn {{ $previewDevice === 'desktop' ? 'active' : '' }}"
                            wire:click="setPreviewDevice('desktop')" title="Desktop View (100%)">
                            <i class="fa-solid fa-laptop"></i>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <div class="preview-container themeClass themeSelelcted-{{ $selectedThemeId }}"
            style="display: flex; justify-content: center; margin: 0 auto;font-family: '{{ $theme['font_family'] ?? 'Arial, sans-serif' }}';
           font-size: {{ $theme['font_size'] ?? 16 }}px;
           color: {{ $theme['header_text_color'] ?? '#000000' }};">
            <div class="iframe-simulator cardBox iframe-{{ $previewDevice }}" wire:key="iframe-{{ $previewDevice }}"
                style="
                    width: {{ $previewWidth }};
                    max-width: {{ $previewMaxWidth }};
                    height: {{ $previewHeight }};
                    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                    position: relative;
                    margin: 0 auto;
                ">
                <div class="d-flex flex-column iframeInnerMain"
                    style="height:100%;width:100%;  {{-- 🌈 Apply gradient or solid background --}}
                    @if (!empty($theme['color_mode']) && $theme['color_mode'] === 'gradient') background: {{ $theme['background_style'] ??
                        'linear-gradient(' .
                            ($theme['gradient_angle'] ?? 90) .
                            'deg, ' .
                            ($theme['gradient_start'] ?? '#2a7b9b') .
                            ' 0%, ' .
                            (!empty($theme['gradient_middle']) ? $theme['gradient_middle'] . ' 50%, ' : '') .
                            ($theme['gradient_end'] ?? '#eddd53') .
                            ' 100%)' }};
                                opacity: {{ $theme['gradient_opacity'] ?? 1 }}; @endif">
                    {{-- Header --}}
                    @if (!empty($theme['header_text']) || !empty($theme['logo']))
                        <div class="survey-header text-{{ $theme['logo_alignment'] ?? 'start' }} "
                            style="
                            background-color: {{ !empty($theme['color_mode']) && $theme['color_mode'] === 'gradient'
                                ? 'transparent'
                                : $theme['header_color'] ?? '#004182' }};
                            color: {{ $theme['header_text_color'] ?? '#ffffff' }};
                            padding: 10px;
                        ">
                            @if (!empty($theme['logo']))
                                <div class="">
                                    <img src="{{ Storage::url($theme['logo']) }}" alt="Logo"
                                        style="max-height: 25px;">
                                </div>
                            @endif
                            @if (!empty($theme['header_text']))
                                <p class="m-0 fw-semibold" style="color: {{ $theme['header_text_color'] ?? '#fff' }}">
                                    {!! $theme['header_text'] !!}
                                </p>
                            @endif
                        </div>
                    @endif

                    {{-- Survey Content Area --}}
                    <div class="survey-content-area "
                        style="
                        width: 100%;
                            height:100%;
                            padding: 15px;
                            overflow-y: auto;
                            box-sizing: border-box;
                            background-color: {{ !empty($theme['color_mode']) && $theme['color_mode'] === 'gradient'
                                ? 'transparent'
                                : $theme['body_color'] ?? '#ffffff' }};
                                        color: {{ $theme['body_text_color'] ?? '#000000' }};
                                        background: {{ !empty($theme['bg_image']) ? "url('".Storage::url($theme['bg_image'])."')" : 'none' }};
                                        background-size:cover;
                                        background-position:center center;
                                        background-repeat:no-repeat;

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
                              <p class="fw-semibold mt-3" style="color: {{ $theme['header_text_color'] ?? '#000' }}">
                                    {{ $theme['thankyou_screen_text'] ?? 'Thank you for completing the survey!' }}
                                </p>
                            </div>
                        @endif

                        {{-- BG Image at bottom --}}
                        {{-- @if (!empty($theme['bg_image']))
                            <div
                                style="
                                    width:100%;
                                    height:120px;
                                    margin-top:20px;
                                    background:url('{{ Storage::url($theme['bg_image']) }}') center / cover no-repeat;
                                ">
                            </div>
                        @endif --}}
                    </div>

                    {{-- Footer --}}
                    @if (!empty($theme['footer_text']) || !empty($theme['branding_text']))
                        <div class="survey-footer text-center justify-content-between w-100"
                            style="
                            background-color: {{ !empty($theme['color_mode']) && $theme['color_mode'] === 'gradient'
                                ? 'transparent'
                                : $theme['footer_color'] ?? '#000000' }};
                            color: {{ $theme['footer_text_color'] ?? '#ffffff' }};
                            padding: 8px 12px;
                        ">
                            @if (!empty($theme['footer_text']))
                                <div>{!! $theme['footer_text'] !!}</div>
                            @endif
                            @if (!empty($theme['branding_text']))
                                <small class="d-block fs-8 pt-2 mt-2 border-top">{!! $theme['branding_text'] !!}</small>
                            @endif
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
</div>
