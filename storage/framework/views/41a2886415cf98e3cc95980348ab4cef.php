<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Birla opus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link href="<?php echo e(asset('template2/t2css/style.css')); ?>" rel="stylesheet">
</head>

<body>
    <div class="mainBg" style="background-image: url(./images/bg-vector.png);background-size: contain;">
        <div class="container">
            <div class="sectionMain">
                <div class="surveyQuestion" wire:key="t2-q-<?php echo e($currentQuestionIndex); ?>">

                    <!--[if BLOCK]><![endif]--><?php if(($question['type'] ?? '') === 'nps'): ?>
                        <h3><?php echo e($question['greeting'] ?? 'Hey there !'); ?></h3>
                        <strong><?php echo e($question['question_text'] ?? ''); ?></strong>
                        <p class="mt-1">
                            <?php echo e($question['description'] ?? '(0 being \'Not likely at all to recommend\' and 10 being \'Extremely likely to recommend\')'); ?>

                        </p>

                        <?php
                            $scores = ($question['design'] ?? '') == 1 ? range(10, 0) : range(0, 10);
                        ?>

                        <div class="npsRating9">
                            <div class="survey_Content">
                                <ul class="ratingList">
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $scores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $liClass =
                                                $score <= 6
                                                    ? 'sademoji'
                                                    : ($score <= 8
                                                        ? 'nuturalemoji'
                                                        : 'happyemoji');

                                            $inputId = 't2_nps_' . $currentQuestionIndex . '_' . $score;
                                            if ($score <= 6) {
                                                $imgSrc = asset('template2/t2images/smiley-sad-white-icon.svg');
                                            } elseif ($score <= 8) {
                                                $imgSrc = asset('template2/t2images/smiley-meh-white-icon.svg');
                                            } else {
                                                $imgSrc = asset('template2/t2images/smiley-white-icon.svg');
                                            }
                                        ?>

                                        <li class="countNumber <?php echo e($liClass); ?>">
                                            <input type="radio" name="t2_nps_<?php echo e($currentQuestionIndex); ?>"
                                                id="<?php echo e($inputId); ?>">
                                            <label for="<?php echo e($inputId); ?>"
                                                wire:click="nextQuestion(<?php echo e($score); ?>)">
                                                <div class="option-bx">
                                                    <img src="<?php echo e($imgSrc); ?>" alt="NPS Emoji <?php echo e($score); ?>"
                                                        width="55">
                                                </div>
                                                <div class="number">
                                                    <h6 class="my-1"><?php echo e($score); ?></h6>
                                                </div>
                                            </label>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </ul>

                                <div class="bottomLagend">
                                    <span class="text-danger">Not at all likely</span>
                                    <span class="text-success">Extremely Likely</span>
                                </div>
                            </div>
                        </div>

                    <?php elseif(($question['type'] ?? '') === 'text'): ?>
                        <strong><?php echo e($question['question_text'] ?? ''); ?></strong>
                        <div class="form-group mb-3 mt-4">
                            <textarea class="form-control mb-1" rows="5"
                                wire:model.defer="currentQuestions.<?php echo e($currentQuestionIndex); ?>.answer"
                                placeholder="<?php echo e($question['placeholder'] ?? 'Enter Feedback or Suggestions'); ?>"></textarea>
                            <b class="d-block text-end opacity-50 fw-medium">0/300</b>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["currentQuestions.$currentQuestionIndex.answer"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                        <div class="text-center">
                            <button type="button" class="btn btn-primary"
                                style="background-color: <?php echo e($survey['button_color'] ?? ''); ?>; border-color: <?php echo e($survey['button_color'] ?? ''); ?>"
                                wire:click.prevent="nextQuestion">Submit</button>
                        </div>

                    <?php elseif(($question['type'] ?? '') === 'mcq'): ?>
                        <strong class="mb-3 d-block"><?php echo e($question['question_text'] ?? ''); ?></strong>
                        <div class="selectMain">
                            <div class="my-3">
                                <!--[if BLOCK]><![endif]--><?php if(!empty($question['category_label'])): ?>
                                    <p class="text-primary mb-0 fs-7"><?php echo e($question['category_label']); ?></p>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                <!--[if BLOCK]><![endif]--><?php if(!empty($question['instruction'])): ?>
                                    <span class="fs-8 text-secondary fw-medium"><?php echo e($question['instruction']); ?></span>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                <ul class="checkUl mt-2">
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $question['options'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $optionId = 't2_mcq_'.$currentQuestionIndex.'_'.$idx; ?>
                                        <li class="border-0">
                                            <div class="cstmCheckbox">
                                                <input type="checkbox" id="<?php echo e($optionId); ?>"
                                                    value="<?php echo e($option['id'] ?? ($option['option'] ?? '')); ?>"
                                                    wire:model="currentQuestions.<?php echo e($currentQuestionIndex); ?>.selected">
                                                <label for="<?php echo e($optionId); ?>"><?php echo e($option['option'] ?? ''); ?></label>
                                            </div>
                                            <!--[if BLOCK]><![endif]--><?php if(!empty($option['nested_options'])): ?>
                                                <ul class="checkUl my-2 ps-4">
                                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $option['nested_options']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nestedIdx => $nestedOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php $nestedId = $optionId.'_nested_'.$nestedIdx; ?>
                                                        <li class="border-0">
                                                            <div class="cstmCheckbox">
                                                                <input type="checkbox" id="<?php echo e($nestedId); ?>">
                                                                <label
                                                                    for="<?php echo e($nestedId); ?>"><?php echo e($nestedOption['option'] ?? ''); ?></label>
                                                            </div>
                                                            <!--[if BLOCK]><![endif]--><?php if(!empty($nestedOption['has_textarea'])): ?>
                                                                <div class="my-2">
                                                                    <textarea class="form-control mb-1 border" rows="2" placeholder="Enter Remarks"></textarea>
                                                                </div>
                                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                                        </li>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                                </ul>
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </ul>
                            </div>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["currentQuestions.$currentQuestionIndex.selected"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            <div class="text-center pb-3 pt-2">
                                <button type="button" class="btn btn-primary"
                                    style="background-color: <?php echo e($survey['button_color'] ?? ''); ?>; border-color: <?php echo e($survey['button_color'] ?? ''); ?>"
                                    wire:click="nextQuestion(<?php echo e(json_encode($question['selected'] ?? [])); ?>)">Save</button>
                            </div>
                        </div>

                    <?php elseif(($question['type'] ?? '') === 'radio'): ?>
                        <!--[if BLOCK]><![endif]--><?php if(!empty($question['section_title'])): ?>
                            <span
                                class="text-center d-block mb-3 text-primary fw-medium fs-6"><?php echo e($question['section_title']); ?></span>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        <strong class="mb-3 d-block"><?php echo e($question['question_text'] ?? ''); ?></strong>

                        <div class="selectMain mt-4">
                            <ul class="selectRadio mb-3">
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $question['options'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $optionId = 't2_radio_'.$currentQuestionIndex.'_'.$idx; ?>
                                    <li>
                                        <input type="radio" name="t2_radio_<?php echo e($currentQuestionIndex); ?>"
                                            id="<?php echo e($optionId); ?>"
                                            value="<?php echo e($option['id'] ?? ($option['option'] ?? '')); ?>"
                                            wire:model="currentQuestions.<?php echo e($currentQuestionIndex); ?>.answer"
                                            wire:change="nextQuestion('<?php echo e($option['id'] ?? ''); ?>')">
                                        <label for="<?php echo e($optionId); ?>"><?php echo e($option['option'] ?? ''); ?></label>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </ul>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["currentQuestions.$currentQuestionIndex.selected"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                           
                        </div>

                    <?php elseif(($question['type'] ?? '') === 'matrix'): ?>
                        <strong class="mb-3 d-block"><?php echo e($question['question_text'] ?? ''); ?></strong>
                        <div class="selectMain">
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $question['categories'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryIdx => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="border rounded-2 mb-3">
                                    <div class="categoryname rounded-2">
                                        <p class="text-primary fs-8 mb-0"><b class="text-black mb-0">Category selected
                                                :</b>
                                            <?php echo e($category['name'] ?? 'Category'); ?></p>
                                    </div>
                                    <div class="p-3">
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $category['fields'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fieldIdx => $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="form-group mb-2">
                                                <label><?php echo e($field['label'] ?? 'Field'); ?></label>
                                                <textarea class="form-control mb-1" rows="3"
                                                    wire:model="currentQuestions.<?php echo e($currentQuestionIndex); ?>.selected.<?php echo e($categoryIdx); ?>.<?php echo e($fieldIdx); ?>"
                                                    placeholder="Enter Remarks"></textarea>
                                                <b class="d-block text-end opacity-50 fw-medium">0/40</b>
                                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["currentQuestions.$currentQuestionIndex.selected.$categoryIdx.$fieldIdx"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                    <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            <div class="text-center pb-3 pt-2">
                                <button type="button" class="btn btn-primary"
                                    style="background-color: <?php echo e($survey['button_color'] ?? ''); ?>; border-color: <?php echo e($survey['button_color'] ?? ''); ?>"
                                    wire:click="nextQuestion">Save</button>
                            </div>
                        </div>
                    <?php else: ?>
                        <strong class="mb-3 d-block"><?php echo e($question['question_text'] ?? 'Question'); ?></strong>
                        <div class="text-center">
                            <p>Question type "<?php echo e($question['type'] ?? 'unknown'); ?>" not yet implemented in Template 2
                            </p>
                            <button type="button" class="btn btn-primary" wire:click="nextQuestion">Skip</button>
                        </div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
    </script>
</body>

</html>
<?php /**PATH C:\laragon\www\surveyCXM\resources\views/livewire/survey/survey-templates/template-2.blade.php ENDPATH**/ ?>