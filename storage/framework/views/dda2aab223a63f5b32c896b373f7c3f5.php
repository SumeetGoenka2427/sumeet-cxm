<div class="p-6 bg-gray-100 rounded-lg shadow-md"
    style="font-family: '<?php echo e($survey['font']); ?>'; color: <?php echo e($survey['text_color']); ?>;">
    <header class="headermain">
        <!--[if BLOCK]><![endif]--><?php if(!empty($this->survey->otherConfig)): ?>
            <img src="<?php echo e(Storage::url($this->survey->otherConfig->logo)); ?>"alt="Company Logo" width="120">
        <?php else: ?>
            <img src="<?php echo e(asset('dashboard-img/logo.png')); ?>" alt="Default Logo" width="120">
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </header>

    <div class="mainSurvey">
        <div class="container-fluid">
            <!--[if BLOCK]><![endif]--><?php if(!$showQuestions): ?>
                <!--[if BLOCK]><![endif]--><?php if($this->survey->is_multilingual == 1): ?>
                    <h2 class="text-xl fw-medium mb-4 fs-5 ">Start Survey</h2>
                    <div class="mb-4 text-center">
                        <label>Choose Language:</label>
                        <select wire:model="selectedLanguage" class="border rounded p-2">
                            <option value="en">English</option>
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $survey->languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($lang->code); ?>"><?php echo e($lang->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        </select>
                    </div>
                    <div class="">
                        <button type="button" id="startSurveyBtn"
                            class="btn btn-success btn-sm text-white px-4 py-2 rounded">
                            Start Survey
                        </button>
                    </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            <?php else: ?>
                <!--[if BLOCK]><![endif]--><?php if(!$completed): ?>
                    <?php
                        $question = $currentQuestions[$currentQuestionIndex] ?? null;
                    ?>

                    <!--[if BLOCK]><![endif]--><?php if($question): ?>
                        <?php echo $__env->make($templateView, [
                            'question' => $question,
                            'survey' => $survey,
                            'currentQuestionIndex' => $currentQuestionIndex,
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                <?php else: ?>
                    <div class="text-center py-5 pb-3">
                        <lottie-player src="<?php echo e(asset('dashboard-img/thank-you.json')); ?>" loop autoplay
                            style="width: 200px;height: 200px; margin: auto"></lottie-player>
                        <p class="text-muted">Thank you for completing the survey!</p>
                    </div>
                    <!--[if BLOCK]><![endif]--><?php if($socialSection): ?>
                        <ul class="mpGTIt" aria-label="Social Bar">
                            <li id="dataItem-lcsqm86h1-comp-lcsqm832" class="O6KwRn"><a data-testid="linkElement"
                                    href="<?php echo e($this->survey->otherConfig->instagram); ?>" target="_blank"
                                    rel="noreferrer noopener" class="oRtuWN" aria-label="Instagram   "><img
                                        sizes="undefinedpx"
                                        srcset="https://static.wixstatic.com/media/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png 1x, https://static.wixstatic.com/media/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png/v1/fill/w_60,h_60,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png 2x"
                                        id="img_0_comp-lcsqm832"
                                        src="https://static.wixstatic.com/media/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_603340b7bcb14e7785c7b65b233cd9f9~mv2.png"
                                        alt="Instagram   " style="object-fit:cover" class="YaS0jR Tj01hh"></a></li>
                            <li id="dataItem-lcsqm86h3-comp-lcsqm832" class="O6KwRn"><a data-testid="linkElement"
                                    href="<?php echo e($this->survey->otherConfig->facebook); ?>" target="_blank"
                                    rel="noreferrer noopener" class="oRtuWN" aria-label="Facebook      "><img
                                        sizes="undefinedpx"
                                        srcset="https://static.wixstatic.com/media/11062b_ef6a6ac194704911951645990055c2ce~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_ef6a6ac194704911951645990055c2ce~mv2.png 1x, https://static.wixstatic.com/media/11062b_ef6a6ac194704911951645990055c2ce~mv2.png/v1/fill/w_60,h_60,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_ef6a6ac194704911951645990055c2ce~mv2.png 2x"
                                        id="img_1_comp-lcsqm832"
                                        src="https://static.wixstatic.com/media/11062b_ef6a6ac194704911951645990055c2ce~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_ef6a6ac194704911951645990055c2ce~mv2.png"
                                        alt="Facebook      " style="object-fit:cover" width="40"
                                        class="YaS0jR Tj01hh"></a></li>
                            <li id="dataItem-lcsqm86i2-comp-lcsqm832" class="O6KwRn"><a data-testid="linkElement"
                                    href="<?php echo e($this->survey->otherConfig->linkedin); ?>" target="_blank"
                                    rel="noreferrer noopener" class="oRtuWN" aria-label="LinkedIn"><img
                                        sizes="undefinedpx"
                                        srcset="https://static.wixstatic.com/media/11062b_7dcffe5daf2944b7be0a46ac6d472634~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_7dcffe5daf2944b7be0a46ac6d472634~mv2.png 1x, https://static.wixstatic.com/media/11062b_7dcffe5daf2944b7be0a46ac6d472634~mv2.png/v1/fill/w_60,h_60,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_7dcffe5daf2944b7be0a46ac6d472634~mv2.png 2x"
                                        id="img_2_comp-lcsqm832"
                                        src="https://static.wixstatic.com/media/11062b_7dcffe5daf2944b7be0a46ac6d472634~mv2.png/v1/fill/w_30,h_30,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/11062b_7dcffe5daf2944b7be0a46ac6d472634~mv2.png"
                                        alt="LinkedIn" style="object-fit:cover" class="YaS0jR Tj01hh"></a></li>
                        </ul>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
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
                        ip: "<?php echo e(request()->ip()); ?>"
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
            <!--[if BLOCK]><![endif]--><?php if($showQuestions): ?>
                initTrustDevice(true);
            <?php else: ?>
                const btn = document.getElementById("startSurveyBtn");
                if (btn) {
                    btn.addEventListener("click", () => {
                        initTrustDevice(true);
                    });
                }
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        });
    </script>





</div>
<?php /**PATH C:\laragon\www\surveyCXM\resources\views/livewire/survey/start-survey.blade.php ENDPATH**/ ?>