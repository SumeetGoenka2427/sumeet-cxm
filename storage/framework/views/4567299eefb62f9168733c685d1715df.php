<div class="p-6 bg-white rounded-lg shadow-md">
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('survey.survey-sidebar', ['surveyId' => $surveyId]);

$__html = app('livewire')->mount($__name, $__params, 'lw-1387626533-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>

    <style>
        :root {
            --font-color: <?php echo $fontColor; ?>;
            --font-family: <?php echo $font; ?>, sans-serif;
            --button-color: <?php echo $buttonColor; ?>;
        }

        .question-title {
            color: var(--font-color) !important;
            font-family: var(--font-family) !important;
        }

        .question-description {
            color: var(--font-color) !important;
            font-family: var(--font-family) !important;
        }

        .save-button {
            background-color: var(--button-color) !important;
        }

        .error-message {
            color: #e53e3e;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>

    <div class="dashboardMain" style="padding-top:76px">
        <div class="container-fluid">


            <form wire:submit.prevent="saveSurvey" class="mt-4 space-y-4 text-black">
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-4 border rounded shadow-sm mb-4 bg-light">
                        <input name="page_number" type="hidden" value=<?php echo e($question['page_number'] ?? null); ?>>
                        <input name="survey_page_id" type="hidden" value=<?php echo e($question['survey_page_id'] ?? null); ?>>
                        <h5 class="mb-3 text-capitalize">
                            <i class="fas fa-question-circle text-primary me-2"></i>
                            <?php echo e(ucfirst($question['type'])); ?> Question
                        </h5>

                        <textarea class="form-control mb-3 <?php $__errorArgs = ['questions.' . $index . '.question_text'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="2"
                            wire:model="questions.<?php echo e($index); ?>.question_text" placeholder="Enter your question here..."></textarea>
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['questions.' . $index . '.question_text'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="error-message mb-3"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->

                        <!--[if BLOCK]><![endif]--><?php if($question['type'] === 'nps'): ?>
                            <div class="row align-items-center mb-3">

                                <!-- Rating Scale Selector -->
                                <div class="col-md-5">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-sliders-h me-1"></i> Rating Scale
                                    </label>
                                    <select wire:change="updateNPSScale(<?php echo e($index); ?>, $event.target.value)"
                                        class="form-select">
                                        <option value="1" <?php echo e($question['rating_scale'] == 1 ? 'selected' : ''); ?>>
                                            🔢 Standard (0-10)
                                        </option>
                                        <option value="2" <?php echo e($question['rating_scale'] == 2 ? 'selected' : ''); ?>>
                                            😊 Smiley (0-10)
                                        </option>
                                        <option value="3" <?php echo e($question['rating_scale'] == 3 ? 'selected' : ''); ?>>
                                            🎭 Emoji (0-10)
                                        </option>
                                    </select>
                                </div>

                                <!-- Reverse Rating Toggle -->
                                <div class="col-md-4 mt-3 mt-md-0">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-random me-1"></i> Reverse Rating
                                    </label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox"
                                            wire:change="updateNPSReverseRating(<?php echo e($index); ?>, $event.target.checked)"
                                            <?php echo e($question['rating_design'] ?? false ? 'checked' : ''); ?>>
                                        <span class="ms-2 small text-muted">Flip score order</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Live Preview -->
                            <div class="p-3 border rounded bg-white">
                                <strong class="d-block mb-2 text-muted">
                                    <i class="fas fa-eye me-1"></i> Live Preview
                                </strong>

                                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('survey.nps-question',
                                    [
                                        'ratingScale' => $question['rating_scale'],
                                        'reverseRating' => $question['rating_design'] ?? false,
                                        'index' => $index,
                                    ]);

$__html = app('livewire')->mount($__name, $__params, 'rating-scale-' . $index, $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                            </div>
                        <?php elseif(in_array($question['type'], ['mcq', 'radio'])): ?>
                            <div class="p-3 border rounded shadow-sm bg-light">
                                <div class="row g-3">
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $question['options']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $optionIndex => $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-4">
                                            <div class="card position-relative shadow-sm">
                                                <!--[if BLOCK]><![endif]--><?php if($optionIndex > 1): ?>
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2"
                                                        wire:click="removeOption(<?php echo e($index); ?>, <?php echo e($optionIndex); ?>)"
                                                        title="Remove Option">
                                                        Remove Option
                                                    </button>
                                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                                                <div class="card-body">
                                                    <label class="form-label fw-bold">Option
                                                        <?php echo e($optionIndex + 1); ?></label>
                                                    <input type="text"
                                                        class="form-control <?php $__errorArgs = ['questions.' . $index . '.options.' . $optionIndex . '.text'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                        wire:model="questions.<?php echo e($index); ?>.options.<?php echo e($optionIndex); ?>.text"
                                                        placeholder="Enter option text">
                                                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['questions.' . $index . '.options.' . $optionIndex . '.text'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <div class="error-message mb-3 mb-3"><?php echo e($message); ?></div>
                                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->

                                                    <!--[if BLOCK]><![endif]--><?php if(!empty($option['image'])): ?>
                                                        <div class="mb-2 text-center">
                                                            <img src="<?php echo e(is_object($option['image'])
                                                                ? $option['image']->temporaryUrl()
                                                                : (Str::startsWith($option['image'], 'http')
                                                                    ? $option['image']
                                                                    : asset('storage/' . $option['image']))); ?>"
                                                                class="img-fluid rounded border"
                                                                style="max-height: 100px; object-fit: cover;"
                                                                alt="Option Image">
                                                        </div>
                                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                                    <input type="hidden"
                                                        wire:model="questions.<?php echo e($index); ?>.options.<?php echo e($optionIndex); ?>.id">
                                                    <input type="file"
                                                        wire:model="questions.<?php echo e($index); ?>.options.<?php echo e($optionIndex); ?>.image"
                                                        class="form-control <?php $__errorArgs = ['questions.' . $index . '.options.' . $optionIndex . '.image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['questions.' . $index . '.options.' . $optionIndex .
                                                        '.image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <div class="error-message mb-3"><?php echo e($message); ?></div>
                                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </div>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['questions.' . $index . '.options'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="error-message mb-3 mt-2"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                <div class="text-center mt-4">
                                    <button type="button" class="btn btn-success"
                                        wire:click="addOption(<?php echo e($index); ?>)">
                                        <i class="fas fa-plus me-1"></i> Add Option
                                    </button>
                                </div>
                            </div>
                        <?php elseif($question['type'] === 'rating'): ?>
                            <div class="card shadow-sm mb-3">
                                <div class="card-body">

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="fas fa-sliders-h me-1 text-primary"></i> Select Scale
                                        </label>
                                        <select class="form-select"
                                            wire:change="updateRatingScale(<?php echo e($index); ?>, $event.target.value)">
                                            <option value="5"
                                                <?php echo e($question['rating_scale'] == 5 ? 'selected' : ''); ?>>1 - 5</option>
                                            <option value="10"
                                                <?php echo e($question['rating_scale'] == 10 ? 'selected' : ''); ?>>1 - 10</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="fas fa-paint-brush me-1 text-info"></i> Select Design
                                        </label>
                                        <select class="form-select"
                                            wire:change="updateRatingDesign(<?php echo e($index); ?>, $event.target.value)">
                                            <option value="buttons"
                                                <?php echo e($question['rating_design'] == 'buttons' ? 'selected' : ''); ?>>Buttons
                                            </option>
                                            <option value="slider"
                                                <?php echo e($question['rating_design'] == 'slider' ? 'selected' : ''); ?>>Slider
                                            </option>
                                            <option value="stars"
                                                <?php echo e($question['rating_design'] == 'stars' ? 'selected' : ''); ?>>Stars
                                            </option>
                                        </select>
                                    </div>

                                    <div class="p-3 border rounded bg-light">
                                        <strong class="text-muted d-block mb-2">
                                            <i class="fas fa-eye me-1"></i> Live Preview
                                        </strong>

                                        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('survey.rating-scale-component',
                                            [
                                                'ratingScale' => $question['rating_scale'],
                                                'ratingDesign' => $question['rating_design'],
                                                'index' => $index,
                                            ]);

$__html = app('livewire')->mount($__name, $__params, 'rating-scale-' . $index, $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                                    </div>
                                </div>
                            </div>
                        <?php elseif($question['type'] === 'matrix'): ?>
                            <div class="card shadow-sm mb-3">
                                <div class="card-body">
                                    <div class="row">
                                        <!-- Rows Section -->
                                        <div class="col-md-6 border-end pe-4">
                                            <h5 class="fw-bold mb-3 text-primary">
                                                <i class="fas fa-list me-1"></i> Rows
                                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['questions.' . $index . '.rows'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                    <span class="text-danger fs-6">(<?php echo e($message); ?>)</span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                            </h5>

                                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $question['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rowIndex => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="mb-3">
                                                    <div class="input-group">
                                                        <input type="text"
                                                            class="form-control <?php $__errorArgs = ['questions.' . $index . '.rows.' . $rowIndex . '.text'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                            wire:model="questions.<?php echo e($index); ?>.rows.<?php echo e($rowIndex); ?>.text"
                                                            placeholder="Enter row name">
                                                        <!--[if BLOCK]><![endif]--><?php if($rowIndex > 0): ?>
                                                            <button class="btn btn-outline-danger" type="button"
                                                                title="Remove Row"
                                                                wire:click="removeMatrixRow(<?php echo e($index); ?>, <?php echo e($rowIndex); ?>)">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                                    </div>
                                                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['questions.' . $index . '.rows.' . $rowIndex . '.text'];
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

                                            <button type="button" class="btn btn-success btn-sm mt-2"
                                                wire:click="addMatrixRow(<?php echo e($index); ?>)">
                                                <i class="fas fa-plus me-1"></i> Add Row
                                            </button>
                                        </div>

                                        <!-- Columns Section -->
                                        <div class="col-md-6 ps-4">
                                            <h5 class="fw-bold mb-3 text-info">
                                                <i class="fas fa-columns me-1"></i> Columns
                                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['questions.' . $index . '.columns'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                    <span class="text-danger fs-6">(<?php echo e($message); ?>)</span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                            </h5>

                                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $question['columns']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $colIndex => $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="mb-3">
                                                    <div class="input-group">
                                                        <input type="text"
                                                            class="form-control <?php $__errorArgs = ['questions.' . $index . '.columns.' . $colIndex . '.text'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                            wire:model="questions.<?php echo e($index); ?>.columns.<?php echo e($colIndex); ?>.text"
                                                            placeholder="Enter column name">
                                                        <!--[if BLOCK]><![endif]--><?php if($colIndex > 0): ?>
                                                            <button class="btn btn-outline-danger" type="button"
                                                                title="Remove Column"
                                                                wire:click="removeMatrixColumn(<?php echo e($index); ?>, <?php echo e($colIndex); ?>)">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                                    </div>
                                                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['questions.' . $index . '.columns.' . $colIndex . '.text'];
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

                                            <button type="button" class="btn btn-success btn-sm mt-2"
                                                wire:click="addMatrixColumn(<?php echo e($index); ?>)">
                                                <i class="fas fa-plus me-1"></i> Add Column
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php elseif($question['type'] === 'input'): ?>
                            <div>
                                <input type="text" class="w-full p-2 border rounded mt-2"
                                    wire:model="questions.<?php echo e($index); ?>.input" placeholder="Enter Input">
                            </div>
                        <?php elseif($question['type'] === 'file'): ?>
                            <div class="col-md-4">
                                <input type="file" class="w-full p-2 border rounded mt-2 form-control">
                            </div>
                        <?php elseif($question['type'] === 'text'): ?>
                            <div>
                                <textarea class="w-full p-2 border rounded mt-2" wire:model="questions.<?php echo e($index); ?>.text"
                                    placeholder="Enter Text Here .........."></textarea>
                            </div>
                        <?php elseif($question['type'] === 'datetime'): ?>
                            <div class="col-md-4">
                                <input type="datetime-local" class="w-full border rounded mt-2 form-control"
                                    wire:model="questions.<?php echo e($index); ?>.datetime">
                            </div>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                        <button type="button" class="remove-btn mt-2 text-red-500"
                            wire:click="removeQuestion(<?php echo e($index); ?>)"
                            title="Remove <?php echo e(Str::title($question['type'])); ?>"><i class="fas fa-trash"></i>
                        </button>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

                <!--[if BLOCK]><![endif]--><?php if($questions): ?>
                    <div class="d-flex justify-content-end gap-2 mb-3">
                        <button type="submit" class="btn btn-primary save-button">
                            Save Survey
                        </button>
                    </div>
                <?php else: ?>
                    <h3>Please select Question to create Survey</h3>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </form>
        </div>
    </div>
    <script>
        document.addEventListener('livewire:load', function() {
            Livewire.on('toastr', (event) => {
                toastr[event.type](event.message);
            });
        });
    </script>
</div>
<?php /**PATH C:\laragon\www\surveyCXM\resources\views/livewire/survey/create-survey.blade.php ENDPATH**/ ?>