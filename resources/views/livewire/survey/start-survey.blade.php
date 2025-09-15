<div class="p-6 bg-gray-100 rounded-lg shadow-md"
    style="font-family: '{{ $survey['font'] }}'; color: {{ $survey['text_color'] }};">
    <header class="headermain">
        <img src="{{ asset('dashboard-img/logo.png') }}" alt="" width="120">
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
                        <ul class="mpGTIt" aria-label="Social Bar">
                            <li id="dataItem-lcsqm86h1-comp-lcsqm832" class="O6KwRn"><a data-testid="linkElement"
                                    href="https://www.instagram.com/debtworks.in/" target="_blank"
                                    rel="noreferrer noopener" class="oRtuWN" aria-label="Instagram   "><img
                                        sizes="undefinedpx"
                                        srcset="https://static.wixstatic.com/media/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png 1x, https://static.wixstatic.com/media/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png/v1/fill/w_60,h_60,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png 2x"
                                        id="img_0_comp-lcsqm832"
                                        src="https://static.wixstatic.com/media/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png"
                                        alt="Instagram   " style="object-fit:cover" class="YaS0jR Tj01hh"></a></li>
                            <li id="dataItem-lcsqm86h3-comp-lcsqm832" class="O6KwRn"><a data-testid="linkElement"
                                    href="https://www.facebook.com/Debtworks.in/" target="_blank"
                                    rel="noreferrer noopener" class="oRtuWN" aria-label="Facebook      "><img
                                        sizes="undefinedpx"
                                        srcset="https://static.wixstatic.com/media/11062b_ef6a6ac194704911951645990055c2ce~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_ef6a6ac194704911951645990055c2ce~mv2.png 1x, https://static.wixstatic.com/media/11062b_ef6a6ac194704911951645990055c2ce~mv2.png/v1/fill/w_60,h_60,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_ef6a6ac194704911951645990055c2ce~mv2.png 2x"
                                        id="img_1_comp-lcsqm832"
                                        src="https://static.wixstatic.com/media/11062b_ef6a6ac194704911951645990055c2ce~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_ef6a6ac194704911951645990055c2ce~mv2.png"
                                        alt="Facebook      " style="object-fit:cover" width="40"
                                        class="YaS0jR Tj01hh"></a></li>
                            <li id="dataItem-lcsqm86i2-comp-lcsqm832" class="O6KwRn"><a data-testid="linkElement"
                                    href="https://www.linkedin.com/company/debtworks/" target="_blank"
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
        document.addEventListener("DOMContentLoaded", () => {
            const btn = document.getElementById("startSurveyBtn");

            btn.addEventListener("click", function() {
                // Generate or reuse deviceId
                let deviceId = localStorage.getItem("survey_device_id");
                if (!deviceId) {
                    deviceId = 'dev-' + Math.random().toString(36).substr(2, 16);
                    localStorage.setItem("survey_device_id", deviceId);
                }

                // Send device info first
                Livewire.dispatch('setDeviceInfo', [{
                    deviceId: deviceId,
                    deviceInfo: navigator.userAgent,
                    ip: '{{ request()->ip() }}'
                }]);


                // Then start the survey
                Livewire.dispatch('startSurvey');
            });
        });
    </script>
</div>
