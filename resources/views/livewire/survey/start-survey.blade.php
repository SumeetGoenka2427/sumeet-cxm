<div class="" style="">
    {{-- <header class="headermain"
        style="background: {{ $this->survey->surveyBehaviour->header_bg_color ?? null }};
            border-bottom: 5px solid {{ $this->survey->surveyBehaviour->header_border_color ?? null }};">
        @if (!empty($this->survey->surveyBehaviour))
            <img src="{{ Storage::url($this->survey->surveyTheme->logo) }}"alt="Company Logo" width="120">
        @else
            <img src="{{ asset('dashboard-img/logo-old.svg') }}" alt="Default Logo" width="120">
        @endif
    </header> --}}
    @php
        $theme = $this->survey->surveyTheme;
    @endphp
    <div class="">
        <div class="">
            <div class="preview-container"
                style="display: flex; justify-content: center; margin: 0 auto;font-family:'{{ $theme->font_family ?? 'Arial, sans-serif' }}';
                        font-size: {{ $theme->font_size ?? 16 }}px;
                        color: {{ $theme->header_text_color ?? '#000000' }};">

                <div class="d-flex flex-column"
                    style="height:100vh;width:100%;
                        @if (!empty($theme->color_mode) && $theme->color_mode === 'gradient') background: {{ $theme->background_style ??
                            'linear-gradient(' .
                                ($theme->gradient_angle ?? 90) .
                                'deg, ' .
                                ($theme->gradient_start ?? '#2a7b9b') .
                                ' 0%, ' .
                                (!empty($theme->gradient_middle) ? $theme->gradient_middle . ' 50%, ' : '') .
                                ($theme->gradient_end ?? '#eddd53') .
                                ' 100%)' }};
                                    opacity: {{ $theme->gradient_opacity ?? 1 }}; @endif">
                    @if (!empty($theme->header_text) || !empty($theme->logo))
                        <div class="survey-header text-{{ $theme->logo_alignment ?? 'start' }}"
                            style="background-color: {{ !empty($theme->color_mode) && $theme->color_mode === 'gradient'
                                ? 'transparent'
                                : $theme->header_color ?? '#004182' }};
                                        color: {{ $theme->header_text_color ?? '#ffffff' }};
                                        padding: 10px;
                                    ">
                            @if (!empty($theme->logo))
                                <div class="pt-4">
                                    <img src="{{ Storage::url($theme->logo) }}" alt="Logo"
                                        style="max-height: 40px; margin-bottom: 4px;">
                                </div>
                            @endif
                            @if (!empty($theme->header_text))
                                <p class="m-0 fw-semibold" style="color: {{ $theme->header_text_color ?? '#fff' }}">
                                    {!! $theme->header_text !!}
                                </p>
                            @endif
                        </div>
                    @endif
                    <div class="survey-content-area"
                        style="
                                width: 100%;
                                height:100%;
                                padding: 15px;
                                overflow-y: auto;
                                box-sizing: border-box;
                                background-color: {{ ($theme['color_mode'] ?? null) === 'gradient' ? 'transparent' : $theme['body_color'] ?? '#ffffff' }};
                                color: {{ $theme['body_text_color'] ?? '#000000' }};
                                background: url('{{ !empty($theme['bg_image'] ?? null) ? Storage::url($theme['bg_image']) : '' }}');
                                background-size:cover;
                                background-position:center bottom;
                                background-repeat:no-repeat;
                            ">
                        @if (!$showQuestions)
                            <h2 class="text-xl fw-medium mb-4 fs-5">Start Survey</h2>
                            <form wire:submit.prevent="startSurvey">
                                @if ($infoFields)
                                    <div class="card border-0 shadow-sm p-4 mb-4"
                                        style="max-width: 600px; width: 100%;">
                                        <h5 class="fw-semibold text-primary mb-4 text-center">User Information</h5>

                                        @foreach ($infoFieldsData as $index => $field)
                                            <div class="mb-3">
                                                <label class="form-label">
                                                    {{ $field->label }}
                                                    @if ($field->is_required)
                                                        <span class="text-danger">*</span>
                                                    @endif
                                                </label>

                                                @if ($field->type === 'text')
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ $field->label }}"
                                                        wire:model.lazy="userInfo.{{ $index }}">
                                                @elseif ($field->type === 'number')
                                                    <input type="number" class="form-control"
                                                        placeholder="{{ $field->label }}"
                                                        wire:model.lazy="userInfo.{{ $index }}">

                                                    {{-- Inline error for number --}}
                                                    @error("userInfo.$index")
                                                        <span class="text-danger small">{{ $message }}</span>
                                                    @enderror

                                                    @if ($field->otp_verification == true)
                                                        <div class="mt-2">
                                                            <button type="button" class="btn btn-dark btn-sm"
                                                                wire:click="sendOtp({{ $index }})"
                                                                @if ($otpTimer > 0) disabled @endif
                                                                wire:poll.1000ms="decrementOtpTimer">
                                                                @if ($otpTimer > 0)
                                                                    Resend OTP in
                                                                    <span
                                                                        class="@if ($otpTimer <= 10) blink @endif">{{ $otpTimer }}s</span>
                                                                @else
                                                                    Send OTP
                                                                @endif
                                                            </button>

                                                        </div>

                                                        @if ($otpVerificationField)
                                                            <div class="mt-3">
                                                                <label class="form-label">OTP
                                                                    @if ($field->is_required)
                                                                        <span class="text-danger">*</span>
                                                                    @endif
                                                                </label>
                                                                <div class="col-md-6">
                                                                    <div class="d-flex align-items-center gap-2">
                                                                        <input type="number" class="form-control"
                                                                            placeholder="Enter OTP"
                                                                            wire:model.lazy="otp" maxlength="6"
                                                                            oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6)">
                                                                        <button type="button"
                                                                            class="btn btn-info btn-sm"
                                                                            wire:click="verifyOtp">
                                                                            Verify
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                @error('otp')
                                                                    <span
                                                                        class="text-danger small">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        @endif
                                                    @endif
                                                @elseif ($field->type === 'email')
                                                    <input type="email" class="form-control"
                                                        placeholder="{{ $field->label }}"
                                                        wire:model.lazy="userInfo.{{ $index }}">
                                                @elseif ($field->type === 'date')
                                                    <input type="date" class="form-control"
                                                        wire:model.lazy="userInfo.{{ $index }}">
                                                @elseif ($field->type === 'select')
                                                    <select class="form-select"
                                                        wire:model.lazy="userInfo.{{ $index }}">
                                                        <option value="">Select {{ $field->label }}</option>
                                                        @foreach ($field->options as $option)
                                                            <option value="{{ $option }}">
                                                                {{ $option }}</option>
                                                        @endforeach
                                                    </select>
                                                @elseif ($field->type === 'radio')
                                                    <div>
                                                        @foreach ($field->options as $option)
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio"
                                                                    wire:model.lazy="userInfo.{{ $index }}"
                                                                    value="{{ $option }}">
                                                                <label
                                                                    class="form-check-label">{{ $option }}</label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                                @if ($field->type != 'number' && $field->otp_verification == false)
                                                    @error("userInfo.$index")
                                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                                    @enderror
                                                @endif
                                            </div>
                                        @endforeach

                                        @if ($survey->is_multilingual == 1)
                                            <div class="mb-3 mt-4">
                                                <label class="fw-semibold mb-2 d-block">Choose Language:</label>
                                                <select wire:model="selectedLanguage" class="form-select w-auto">
                                                    <option value="en">English</option>
                                                    @foreach ($survey->languages as $lang)
                                                        <option value="{{ $lang->code }}">{{ $lang->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif

                                        <div class="mt-4">
                                            <button type="submit" class="btn btn-success text-white px-5 py-2 rounded">
                                                Start Survey
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </form>
                        @else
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
                                        style="width: 200px;height: 200px; margin: auto"></lottie-player>
                                    <p class="text-muted">Thank you for completing the survey!</p>
                                </div>

                                @if ($socialSection)
                                    <ul class="mpGTIt"
                                        style="background-color: {{ $survey->surveyBehaviour->footer_color ?? '#457d58' }}">
                                        <li><a href="{{ $survey->surveyBehaviour->instagram ?? null }}" target="_blank"
                                                rel="noreferrer noopener">
                                                <!-- <img src="https://static.wixstatic.com/media/instagram-icon.png"
                                                    width="30" alt="Instagram"> -->
                                                    <i class="fab fa-instagram" style="font-size: 30px; color: #E1306C;"></i>
                                            </a></li>
                                        <li><a href="{{ $survey->surveyBehaviour->facebook ?? null }}" target="_blank"
                                                rel="noreferrer noopener">
                                                <!-- <img src="https://static.wixstatic.com/media/facebook-icon.png"
                                                    width="30" alt="Facebook"> -->
                                                    <i class="fab fa-facebook" style="font-size: 30px; color: #4267B2;"></i>
                                            </a></li>
                                        <li><a href="{{ $survey->surveyBehaviour->linkedin ?? null }}"
                                                target="_blank" rel="noreferrer noopener">
                                                <!-- <img src="https://static.wixstatic.com/media/linkedin-icon.png"
                                                    width="30" alt="LinkedIn"> -->
                                                    <i class="fab fa-linkedin" style="font-size: 30px; color: #0077B5;"></i>
                                            </a>
                                        </li>
                                    </ul>
                                @endif
                            @endif
                        @endif
                        @if (!empty($theme->footer_text) || !empty($theme->branding_text))
                            <div class="survey-footer text-center justify-content-between w-100"
                                style="
                                            background-color: {{ !empty($theme->color_mode) && $theme->color_mode === 'gradient'
                                                ? 'transparent'
                                                : $theme->footer_color ?? '#000000' }};
                                            color: {{ $theme->footer_text_color ?? '#ffffff' }};
                                            padding: 8px 12px;
                                        ">
                                @if (!empty($theme->footer_text))
                                    <div>{!! $theme->footer_text !!}</div>
                                @endif
                                @if (!empty($theme->branding_text))
                                    <small class="d-block fs-8 pt-2 mt-2 border-top">{!! $theme->branding_text !!}</small>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('start-otp-timer', () => {
            const timerEl = document.getElementById('otp-timer');
            let seconds = parseInt(timerEl.textContent);

            const interval = setInterval(() => {
                if (seconds <= 0) {
                    clearInterval(interval);
                    timerEl.textContent = '';
                    return;
                }

                seconds--;
                timerEl.textContent = seconds + 's';

                // Blink effect for last 10 seconds
                if (seconds <= 10) {
                    timerEl.style.visibility = (seconds % 2 === 0) ? 'hidden' : 'visible';
                }
            }, 1000);
        });
    </script>
    <script>
        function initTrustDevice(autoRun = false) {
            const btn = document.getElementById("startSurveyBtn");
            if (btn) {
                btn.disabled = true;
                btn.innerText = "Collecting Device Info...";
            }

            window._fmOpt = {
                success: function(result) {
                    console.log("TrustDevice success:", result);

                    Livewire.dispatch("setDeviceInfo", [{
                        deviceId: result.device_id,
                        deviceInfo: JSON.stringify(result),
                    }]);

                    if (btn) {
                        btn.disabled = false;
                        btn.innerText = "Start Survey";
                    }

                    if (autoRun) {
                        Livewire.dispatch("startSurvey");
                    }
                },
                error: function(err) {
                    console.warn("TrustDevice error:", err);

                    let deviceId = localStorage.getItem("survey_device_id");
                    if (!deviceId) {
                        deviceId = "dev-" + Math.random().toString(36).substr(2, 16);
                        localStorage.setItem("survey_device_id", deviceId);
                    }

                    Livewire.dispatch("setDeviceInfo", {
                        deviceId: deviceId,
                        deviceInfo: navigator.userAgent,
                    });

                    if (btn) {
                        btn.disabled = false;
                        btn.innerText = "Start Survey";
                    }

                    if (autoRun) {
                        Livewire.dispatch("startSurvey");
                    }
                }
            };

            if (!window._fm_loaded) {
                const s = document.createElement("script");
                s.src = "https://cdn.jsdelivr.net/npm/@trustdevicejs/trustdevice-js@1.0.6/dist/fm.js";
                s.async = true;
                document.head.appendChild(s);
                window._fm_loaded = true;
            }
        }

        document.addEventListener("DOMContentLoaded", () => {
            const showQuestions = @json($showQuestions);

            if (showQuestions) {
                initTrustDevice(true);
            } else {
                const btn = document.getElementById("startSurveyBtn");
                if (btn) {
                    btn.addEventListener("click", () => {
                        initTrustDevice(true);
                    });
                }
            }
        });
    </script>
</div>
