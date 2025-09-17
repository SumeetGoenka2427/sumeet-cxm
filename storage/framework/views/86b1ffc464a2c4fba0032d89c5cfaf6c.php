<div>

    <h6 class="text-lg font-semibold bgClr m-0">
        <strong><?php echo e(Str::upper($question['displayType'])); ?> <?php echo e(__('Question')); ?></strong>
    </h6>
    <!--[if BLOCK]><![endif]--><?php if($question['type'] === 'radio'): ?>
        <div wire:key="radio-question-<?php echo e($currentQuestionIndex); ?>">
            <p class="mb-3"><?php echo e($question['question_text']); ?></p>
            <div class="d-flex flex-column gap-2 radio-toolbar">
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $question['options']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="radio" name="question_<?php echo e($currentQuestionIndex); ?>" value="<?php echo e($option['id']); ?>"
                            wire:model="currentQuestions.<?php echo e($currentQuestionIndex); ?>.answer"
                            wire:change="nextQuestion('<?php echo e($option['id']); ?>')" class="hidden">
                        <span class="" style="background-color: <?php echo e($survey['button_color']); ?>; color: white;">
                            <?php echo e($option['option']); ?>

                        </span>
                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["currentQuestions.{$currentQuestionIndex}.answer"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger mt-2"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </div>
    <?php elseif($question['type'] === 'mcq'): ?>
        <div wire:key="mcq-question-<?php echo e($currentQuestionIndex); ?>">
            <p class="mb-3"><?php echo e($question['question_text']); ?></p>
            <div class="flex flex-wrap gap-2 radio-toolbar text-center">
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $question['options']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $optionIndex => $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" value="<?php echo e($option['id']); ?>"
                            wire:model="currentQuestions.<?php echo e($currentQuestionIndex); ?>.selected" class="hidden">
                        <span class="px-4 py-2 border rounded hover:bg-gray-300 transition"
                            style="background-color: <?php echo e($survey['button_color']); ?>; color: white;">
                            <?php echo e($option['option']); ?>

                        </span>
                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["currentQuestions.{$currentQuestionIndex}.selected"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger mt-2"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->

                <div class="mt-4">
                    <button class="btn btn-success btn-sm"
                        wire:click="nextQuestion(currentQuestions.<?php echo e($currentQuestionIndex); ?>.selected)">
                        <?php echo e(__('Submit')); ?>

                    </button>
                </div>
            </div>
        </div>
    <?php elseif($question['type'] === 'rating'): ?>
        <p class="mb-3"><?php echo e($question['question_text']); ?></p>
        <div class="mt-4 text-center">
            <!--[if BLOCK]><![endif]--><?php if($question['design'] === 'buttons'): ?>
                <div class="flex justify-center gap-2">
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = range(1, $question['scale']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" wire:click="nextQuestion(<?php echo e($score); ?>)"
                            class="px-3 py-2 rounded bg-blue-500 text-black hover:bg-blue-600 transition">
                            <?php echo e($score); ?>

                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </div>
            <?php elseif($question['design'] === 'slider'): ?>
                <div class="inline-block text-center">
                    <label class="block mb-2 font-medium"><?php echo e(__('Select Rating')); ?>:</label>
                    <input type="range" min="1" max="<?php echo e($question['scale']); ?>"
                        wire:model.live="selectedRating" class="w-full max-w-xs">
                    <p class="mt-2"><?php echo e(__('Selected Rating:')); ?> <strong><?php echo e($selectedRating ?: 1); ?></strong>
                    </p>
                    <button type="button"
                        class="mt-3 px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 transition"
                        wire:click="nextQuestion(<?php echo e($selectedRating ?: 1); ?>)">
                        <?php echo e(__('Next')); ?>

                    </button>
                </div>
            <?php elseif($question['design'] == 'stars'): ?>
                <div class="star-rating">
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = range(1, $question['scale']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <input type="radio" id="star<?php echo e($score); ?>" name="rating" value="<?php echo e($score); ?>"
                            wire:click="nextQuestion(<?php echo e($score); ?>)" <?php if(($selectedRating ?? 0) == $score): echo 'checked'; endif; ?>>
                        <label for="star<?php echo e($score); ?>">★</label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->


        </div>
    <?php elseif($question['type'] === 'nps'): ?>
        <p class="mb-4"><?php echo e($question['question_text']); ?></p>
        <div class="">
            <?php
                $scores = $question['design'] == 1 ? range(10, 0) : range(0, 10);
            ?>
            <div class="ratimgs">
                <!--[if BLOCK]><![endif]--><?php if($question['scale'] == 1): ?>
                    <div class="topRating" style="display:flex; gap:0.5rem;">
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $scores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <!--[if BLOCK]><![endif]--><?php if($score <= 6): ?>
                                <?php
                                    $color = '#e5e7eb';
                                    if ($score <= 6) {
                                        $color = '#ef4444';
                                    } elseif ($score <= 8) {
                                        $color = '#facc15';
                                    } else {
                                        $color = '#22c55e';
                                    }
                                ?>
                                <button type="button" wire:click="nextQuestion(<?php echo e($score); ?>)"
                                    style="padding:0.5rem 1rem; border-radius:0.5rem; background: <?php echo e($color); ?>; color:white; border:none; cursor:pointer;"
                                    onmouseover="this.style.opacity='0.8';" onmouseout="this.style.opacity='1';">
                                    <?php echo e($score); ?>

                                </button>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="btmRating" style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $scores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <!--[if BLOCK]><![endif]--><?php if($score >= 7): ?>
                                <?php
                                    $color = '#22c55e';
                                    if ($score <= 6) {
                                        $color = '#ef4444';
                                    } elseif ($score <= 8) {
                                        $color = '#facc15';
                                    } else {
                                        $color = '#22c55e';
                                    }
                                ?>
                                <button type="button" wire:click="nextQuestion(<?php echo e($score); ?>)"
                                    style="padding:0.5rem 1rem; border-radius:0.5rem; background: <?php echo e($color); ?>; color:white; border:none; cursor:pointer;"
                                    onmouseover="this.style.opacity='0.8';" onmouseout="this.style.opacity='1';">
                                    <?php echo e($score); ?>

                                </button>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                <?php elseif($question['scale'] == 2): ?>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $scores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $smiley = match (true) {
                                $score === 0 => '😡',
                                in_array($score, [1, 2]) => '😞',
                                in_array($score, [3, 4]) => '😟',
                                $score === 5 => '😐',
                                in_array($score, [6, 7]) => '🙂',
                                $score === 8 => '😊',
                                $score === 9 => '😁',
                                default => '😍',
                            };
                        ?>
                        <button type="button" wire:click="nextQuestion(<?php echo e($score); ?>)"
                            style="font-size:2rem; background:none; border:none; cursor:pointer; transition:transform 0.2s;"
                            onmouseover="this.style.transform='scale(1.3)'"
                            onmouseout="this.style.transform='scale(1)'">
                            <?php echo e($smiley); ?>

                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                <?php elseif($question['scale'] == 3): ?>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $scores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $emoji = match (true) {
                                $score === 0 => '👎',
                                in_array($score, [1, 2]) => '😟',
                                in_array($score, [3, 4]) => '😐',
                                $score === 5 => '🙂',
                                in_array($score, [6, 7]) => '👍',
                                $score === 8 => '😊',
                                $score === 9 => '🤩',
                                default => '🔥',
                            };
                        ?>
                        <button type="button" wire:click="nextQuestion(<?php echo e($score); ?>)"
                            style="font-size:2rem; background:none; border:none; cursor:pointer; transition:transform 0.2s;"
                            onmouseover="this.style.transform='scale(1.3)'"
                            onmouseout="this.style.transform='scale(1)'">
                            <?php echo e($emoji); ?>

                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </div>
    <?php elseif($question['type'] === 'datetime'): ?>
        <p class="mb-3"><?php echo e($question['question_text']); ?></p>
        <div class="col-md-4 mx-auto text-center">
            <input type="datetime-local" class="form-control mt-2 mx-auto" style="max-width: 250px;"
                wire:model="currentQuestions.<?php echo e($currentQuestionIndex); ?>.datetime">
            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["currentQuestions.$currentQuestionIndex.datetime"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="text-danger"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->

            <button class="btn btn-success btn-sm mt-2" wire:click="nextQuestion">
                <?php echo e(__('Submit')); ?>

            </button>
        </div>
    <?php elseif($question['type'] === 'text'): ?>
        <p class="mb-3"><?php echo e($question['question_text']); ?></p>
        <div class="">
            <textarea class="textMain form-control" wire:model.defer="currentQuestions.<?php echo e($currentQuestionIndex); ?>.answer"
                placeholder="<?php echo e(__('Enter Text Here ..........')); ?>" style="height: 80px"></textarea>

            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["currentQuestions.$currentQuestionIndex.answer"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="text-danger"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->

            <div class="submit mt-3 mt-md-5">
                <button class="btn btn-success btn-sm mt-2" wire:click.prevent="nextQuestion">
                    <?php echo e(__('Submit')); ?>

                </button>
            </div>
        </div>
    <?php elseif($question['type'] === 'file'): ?>
        <p class="mb-3"><?php echo e($question['question_text']); ?></p>
        <div class="col-md-4 mx-auto text-center">
            <input type="file" class="form-control mt-2 mx-auto" style="max-width: 250px;"
                wire:model.defer="currentQuestions.<?php echo e($currentQuestionIndex); ?>.file">
            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["currentQuestions.$currentQuestionIndex.file"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="text-danger"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->

            <button class="btn btn-success btn-sm mt-2" wire:click="nextQuestion">
                <?php echo e(__('Submit')); ?>

            </button>
        </div>
    <?php elseif($question['type'] === 'matrix'): ?>
        <p class="mb-4 text-center"><?php echo e($question['question_text']); ?></p>
        <div class="mx-auto text-center" style="max-width: 90%;">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="overflow-x-auto">
                    <table class="table-auto mx-auto border border-gray-200">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b">
                                    
                                </th>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $question['matrixColumn']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <th class="px-4 py-3 text-center text-sm font-medium text-gray-700 border-b">
                                        <?php echo e($column); ?>

                                    </th>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </tr>
                        </thead>
                        <tbody>
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $question['matrixRow']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rowIndex => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900 text-left">
                                        <?php echo e($row); ?>

                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["currentQuestions.$currentQuestionIndex.selected.$rowIndex"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                    </td>
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $question['matrixColumn']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $colIndex => $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <td class="px-4 py-3 text-center">
                                            <input type="radio"
                                                name="matrix_<?php echo e($question['id']); ?>_<?php echo e($rowIndex); ?>"
                                                value="<?php echo e($colIndex); ?>::<?php echo e($column); ?>"
                                                class="h-4 w-4 text-blue-600 focus:ring-blue-500"
                                                wire:model="currentQuestions.<?php echo e($currentQuestionIndex); ?>.selected.<?php echo e($rowIndex); ?>">
                                        </td>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        </tbody>
                    </table>
                </div>
            </div>
            <button class="btn btn-success btn-sm mt-2" wire:click="nextQuestion">
                <?php echo e(__('Submit')); ?>

            </button>
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div>
<?php /**PATH C:\laragon\www\surveyCXM\resources\views/livewire/survey/survey-templates/default.blade.php ENDPATH**/ ?>