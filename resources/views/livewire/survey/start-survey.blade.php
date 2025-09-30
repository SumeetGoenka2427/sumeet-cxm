<div class="p-6 bg-gray-100 rounded-lg shadow-md"
    style="font-family: '{{ $survey['font'] }}'; color: {{ $survey['text_color'] }};">
    <header class="headermain"
        style="background: {{ $this->survey->otherConfig->header_bg_color ?? '#000000' }};
            border-bottom: 5px solid {{ $this->survey->otherConfig->header_border_color ?? '#457d58' }};">
        @if (!empty($this->survey->otherConfig))
            <img src="{{ Storage::url($this->survey->otherConfig->logo) }}"alt="Company Logo" width="120">
        @else
            <img src="{{ asset('dashboard-img/logo.png') }}" alt="Default Logo" width="120">
        @endif
    </header>

    <div class="mainSurvey">
        <div class="container-fluid">
            @if (!$showQuestions)
                @if ($this->survey->is_multilingual == 1)
                    <h2 class="text-xl fw-medium mb-4 fs-5 ">Start Survey</h2>
                    <div class="mb-4 text-center">
                        <label>Choose Language:</label>
                        <select wire:model="selectedLanguage" class="border rounded p-2">
                            <option value="en">English</option>
                            @foreach ($survey->languages as $lang)
                                <option value="{{ $lang->code }}">{{ $lang->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="">
                        <button type="button" id="startSurveyBtn"
                            class="btn btn-success btn-sm text-white px-4 py-2 rounded">
                            Start Survey
                        </button>
                    </div>
                @endif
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
                            style="background-color: {{ $this->survey->otherConfig->footer_color ?? '#457d58' }}">
                            <li id="dataItem-lcsqm86h1-comp-lcsqm832" class="O6KwRn"><a data-testid="linkElement"
                                    href="{{ $this->survey->otherConfig->instagram }}" target="_blank"
                                    rel="noreferrer noopener" class="oRtuWN" aria-label="Instagram   "><img
                                        sizes="undefinedpx"
                                        srcset="https://static.wixstatic.com/media/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png 1x, https://static.wixstatic.com/media/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png/v1/fill/w_60,h_60,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png 2x"
                                        id="img_0_comp-lcsqm832"
                                        src="https://static.wixstatic.com/media/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png"
                                        alt="Instagram   " style="object-fit:cover" class="YaS0jR Tj01hh"></a></li>
                            <li id="dataItem-lcsqm86h3-comp-lcsqm832" class="O6KwRn"><a data-testid="linkElement"
                                    href="{{ $this->survey->otherConfig->facebook }}" target="_blank"
                                    rel="noreferrer noopener" class="oRtuWN" aria-label="Facebook      "><img
                                        sizes="undefinedpx"
                                        srcset="https://static.wixstatic.com/media/11062b_ef6a6ac194704911951645990055c2ce~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_ef6a6ac194704911951645990055c2ce~mv2.png 1x, https://static.wixstatic.com/media/11062b_ef6a6ac194704911951645990055c2ce~mv2.png/v1/fill/w_60,h_60,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_ef6a6ac194704911951645990055c2ce~mv2.png 2x"
                                        id="img_1_comp-lcsqm832"
                                        src="https://static.wixstatic.com/media/11062b_ef6a6ac194704911951645990055c2ce~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_ef6a6ac194704911951645990055c2ce~mv2.png"
                                        alt="Facebook      " style="object-fit:cover" width="40"
                                        class="YaS0jR Tj01hh"></a></li>
                            <li id="dataItem-lcsqm86i2-comp-lcsqm832" class="O6KwRn"><a data-testid="linkElement"
                                    href="{{ $this->survey->otherConfig->linkedin }}" target="_blank"
                                    rel="noreferrer noopener" class="oRtuWN" aria-label="LinkedIn"><img
                                        sizes="undefinedpx"
                                        srcset="https://static.wixstatic.com/media/11062b_7dcffe5daf2944b7be0a46ac6d472634~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_7dcffe5daf2944b7be0a46ac6d472634~mv2.png 1x, https://static.wixstatic.com/media/11062b_7dcffe5daf2944b7be0a46ac6d472634~mv2.png/v1/fill/w_60,h_60,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_7dcffe5daf2944b7be0a46ac6d472634~mv2.png 2x"
                                        id="img_2_comp-lcsqm832"
                                        src="https://static.wixstatic.com/media/11062b_7dcffe5daf2944b7be0a46ac6d472634~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_7dcffe5daf2944b7be0a46ac6d472634~mv2.png"
                                        alt="LinkedIn" style="object-fit:cover" class="YaS0jR Tj01hh"></a></li>
                        </ul>
                    @endif

                @endif
            @endif
        </div>
    </div>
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
