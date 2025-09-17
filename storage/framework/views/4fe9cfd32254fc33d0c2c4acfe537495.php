<div class="p-6 bg-gray-100 rounded-lg shadow-md"
    style="font-family: '<?php echo e($survey['font']); ?>'; color: <?php echo e($survey['text_color']); ?>;">
    <div class="" style="padding-top:120px">
        <div class="container-fluid">
            <!--[if BLOCK]><![endif]--><?php if(!$showQuestions): ?>
                <h2 class="text-xl font-bold mb-4 text-center">Survey config</h2>
                <div class="mb-4 text-center">
                    <label class="mr-2">Choose Template:</label>
                    <select wire:model="selectedTemplate" class="border rounded p-2">
                        <option value="default">Default</option>
                        <option value="template-2">Template 2</option>
                    </select>
                </div>
                <!--[if BLOCK]><![endif]--><?php if($this->survey->is_multilingual == 1): ?>
                    <div class="mb-4 text-center">
                        <label>Choose Language:</label>
                        <select wire:model="selectedLanguage" class="border rounded p-2">
                            <option value="en">English</option>
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $survey->languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($lang->code); ?>"><?php echo e($lang->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        </select>
                    </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                <div class="text-center">
                    <button wire:click="startSurvey" class="btn btn-success btn-sm text-white px-4 py-2 rounded">
                        Start Survey
                    </button>
                </div>
            <?php else: ?>
                
                <div class="iframe-preview-section">
                    <h2 class="text-xl font-bold mb-4 text-center"><?php echo e(__('Survey Preview')); ?></h2>

                    
                    <div class="device-controls text-center mb-4">
                        <div class="btn-group" role="group">
                            <button type="button"
                                class="btn btn-sm <?php echo e($previewDevice === 'mobile' ? 'btn-primary' : 'btn-outline-primary'); ?>"
                                wire:click="setPreviewDevice('mobile')">
                                📱 Mobile (375px)
                            </button>
                            <button type="button"
                                class="btn btn-sm <?php echo e($previewDevice === 'tablet' ? 'btn-primary' : 'btn-outline-primary'); ?>"
                                wire:click="setPreviewDevice('tablet')">
                                📱 Tablet (768px)
                            </button>
                            <button type="button"
                                class="btn btn-sm <?php echo e($previewDevice === 'desktop' ? 'btn-primary' : 'btn-outline-primary'); ?>"
                                wire:click="setPreviewDevice('desktop')">
                                🖥️ Desktop (100%)
                            </button>
                        </div>
                    </div>

                    
                    <div class="preview-container" style="display: flex; justify-content: center; margin: 0 auto;">
                        <div class="iframe-simulator" wire:key="iframe-<?php echo e($previewDevice); ?>"
                            style="
                                width: <?php echo e($previewWidth); ?>;
                                max-width: <?php echo e($previewMaxWidth); ?>;
                                height: <?php echo e($previewHeight); ?>;
                                border: 3px solid #dee2e6;
                                border-radius: 12px;
                                background: #ffffff;
                                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
                                overflow: hidden;
                                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                                position: relative;
                                margin: 0 auto;
                            ">


                            
                            <div class="survey-content-area"
                                style="
                                width: 100%;
                                height: 100%;
                                overflow-y: auto;
                                padding: 20px;
                                box-sizing: border-box;
                            ">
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
                                    <div class="text-center py-5">
                                        <h3 class="text-success">✅ <?php echo e(__('Survey Completed')); ?></h3>
                                        <p class="text-muted">Thank you for completing the survey!</p>
                                    </div>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        </div>
                    </div>

                    
                    <div class="dimensions-info text-center mt-3">
                        <span class="badge bg-secondary"><?php echo e($this->getDeviceDisplayText()); ?></span>
                    </div>
                </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    </div>



</div>
<?php /**PATH C:\laragon\www\surveyCXM\resources\views/livewire/survey/survey-preview.blade.php ENDPATH**/ ?>