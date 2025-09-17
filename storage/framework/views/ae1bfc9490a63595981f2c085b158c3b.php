<div>
    <div class="dashboardMain pt-10 ps-4">
        <div class="container-fluid">
            <div class="p-4 bg-white border rounded-lg mb-4 shadow">
                <h2 class="text-center fs-4 fw-bold mb-5">Add Logic</h2>

                <div class="controls mb-4">
                    <div class="mx-auto" style="max-width: 400px;">
                        <label for="question-select" class="form-label">Select Question:</label>
                        <select id="question-select" class="form-select" wire:change="loadQuestion"
                            wire:model="questionId">
                            <!--[if BLOCK]><![endif]--><?php if(!empty($questions) && $questions->count()): ?>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($q->id); ?>" <?php echo e($q->id == $questionId ? 'selected' : ''); ?>>
                                        <?php echo e($q->question); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            <?php else: ?>
                                <option disabled>No questions available</option>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                        </select>
                    </div>
                </div>

                <!--[if BLOCK]><![endif]--><?php if(!empty($currentQuestion)): ?>
                    <div class="text-center mb-4">
                        <span class="badge bg-info text-dark">
                            <?php echo e(ucfirst($currentQuestion->type ?? 'question')); ?>

                        </span>
                        <h3 id="current-question" class="fs-5 fw-semibold mt-2">
                            <?php echo e($currentQuestion->question ?? 'No question found'); ?>

                        </h3>
                    </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->


                <div id="options-container" class="mb-4">
                    
                    <?php if(!empty($currentQuestion) && in_array($currentQuestion->type, ['radio', 'nps'])): ?>
                        <div class="d-flex justify-content-center mb-3">
                            <div class="card add-all-card" style="max-width: 400px;">
                                <div class="card-body text-center">
                                    <div class="form-check d-inline-block">
                                        <input class="form-check-input add-all-checkbox" type="checkbox"
                                            id="addAllCheckbox" wire:model.live="addAllChecked"
                                            wire:change="toggleAddAll">
                                        <label class="form-check-label fw-bold text-info" for="addAllCheckbox">
                                            <i class="fas fa-list-check me-2"></i>Add Logic for All Options
                                        </label>
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <!--[if BLOCK]><![endif]--><?php if($currentQuestion->type === 'radio'): ?>
                                                Check this to apply the same logic rule to all options of this question
                                            <?php else: ?>
                                                Check this to apply the same logic rule to all NPS categories (Promoter,
                                                Passive, Detractor)
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                    <?php if(!empty($currentQuestion) && $currentQuestion->type === 'radio'): ?>
                        <?php
                            // Define the input name here
                            $inputName = 'selectedOption_' . $currentQuestion->id;
                        ?>

                        <div class="d-flex justify-content-center">
                            <div class="w-100" style="max-width: 500px;">
                                <div class="row g-3">
                                    <!--[if BLOCK]><![endif]--><?php if(!empty($options) && count($options)): ?>
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="col-6">
                                                <div class="form-check p-3 text-center border rounded h-100 option-card
                                <?php echo e($selectedOptionId == $data->id ? 'bg-primary text-white' : 'bg-light'); ?>"
                                                    wire:key="option-<?php echo e($currentQuestion->id); ?>-<?php echo e($data->id); ?>"
                                                    wire:click="selectOptionAndLoadLogic(<?php echo e($data->id); ?>, '<?php echo e($data->option); ?>', '<?php echo e($currentQuestion->type); ?>')"
                                                    style="cursor: pointer;">
                                                    <input class="form-check-input d-none" type="radio"
                                                        id="option<?php echo e($currentQuestion->id); ?>_<?php echo e($index); ?>"
                                                        name="<?php echo e($inputName); ?>" value="<?php echo e($data->id); ?>"
                                                        <?php echo e($selectedOptionId == $data->id ? 'checked' : ''); ?>>
                                                    <label class="form-check-label"
                                                        for="option<?php echo e($currentQuestion->id); ?>_<?php echo e($index); ?>">
                                                        <?php echo e($index + 1); ?>. <?php echo e($data->option); ?>

                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                    <?php else: ?>
                                        <div class="text-center text-muted">No options available.</div>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </div>
                            </div>
                        </div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                    <?php if(!empty($currentQuestion) && $currentQuestion->type === 'nps'): ?>
                        <?php
                            $npsOptions = [
                                ['label' => 'Promoter', 'range' => '9-10', 'color' => 'success'],
                                ['label' => 'Passive', 'range' => '7-8', 'color' => 'warning'],
                                ['label' => 'Detractor', 'range' => '0-6', 'color' => 'danger'],
                            ];
                        ?>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $npsOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $optionValue = $opt['label'] . '(' . $opt['range'] . ')';
                                ?>
                                <div class="card border-<?php echo e($opt['color']); ?>" style="min-width: 180px;">
                                    <div class="card-body text-center">
                                        <input type="radio" class="form-check-input mb-2" name="nps"
                                            id="nps_<?php echo e($index); ?>" value="<?php echo e($optionValue); ?>"
                                            wire:click="selectNpsOptionAndLoadLogic('<?php echo e($optionValue); ?>', 'nps')"
                                            <?php echo e($selectedOptionText === $optionValue ? 'checked' : ''); ?>>
                                        <label for="nps_<?php echo e($index); ?>">
                                            <h5 class="text-<?php echo e($opt['color']); ?>"><?php echo e($opt['label']); ?></h5>
                                            <small class="text-muted"><?php echo e($opt['range']); ?></small>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </div>

                
                <!--[if BLOCK]><![endif]--><?php if($logicQuestion === true || $addAllLogicQuestion === true): ?>
                    <div class="d-flex justify-content-center">
                        <div class="card rounded shadow-sm mb-4 logic-card-enter <?php echo e($addAllLogicQuestion ? 'border-info' : 'border-secondary'); ?>"
                            style="width: 100%; max-width: 600px;">
                            <div class="card-header <?php echo e($addAllLogicQuestion ? 'bg-info text-white' : 'bg-light'); ?>">
                                <h6 class="mb-0">
                                    <!--[if BLOCK]><![endif]--><?php if($addAllLogicQuestion): ?>
                                        <i class="fas fa-list-check me-2"></i>Add Logic for All Options
                                    <?php else: ?>
                                        <i class="fas fa-arrow-right me-2"></i>Choose Next Logic Question
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </h6>
                            </div>
                            <div class="card-body">
                                <!--[if BLOCK]><![endif]--><?php if($addAllLogicQuestion): ?>
                                    <div class="alert alert-info" role="alert">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <!--[if BLOCK]><![endif]--><?php if($currentQuestion->type === 'nps'): ?>
                                            This will create logic rules for <strong>all 3 NPS categories</strong>
                                            (Promoter, Passive, Detractor) to jump to the selected next question.
                                        <?php else: ?>
                                            This will create logic rules for <strong>all <?php echo e(count($options ?? [])); ?>

                                                options</strong>
                                            of the current question to jump to the selected next question.
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                                <div class="form-group mb-3">
                                    <label for="logic-question-select" class="form-label fw-semibold">
                                        Next Logic Question <span class="text-danger">*</span>
                                    </label>
                                    <select id="logic-question-select" class="form-select"
                                        wire:model="<?php echo e($addAllLogicQuestion ? 'selectedAllLogicQuestion' : 'selectedLogicQuestion'); ?>">
                                        <option value="">-- Please select a question --</option>
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $nextQuestionsListing; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($q->id); ?>">
                                                <?php echo e($q->question); ?> (<?php echo e(ucfirst($q->type)); ?>)
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="logic-required-select" class="form-label fw-semibold">
                                        Required <span class="text-danger">*</span>
                                    </label>
                                    <select id="logic-required-select" class="form-select"
                                        wire:model="<?php echo e($addAllLogicQuestion ? 'selectAllRequired' : 'selectRequired'); ?>">
                                        <option value="">-- Please select --</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <!--[if BLOCK]><![endif]--><?php if($addAllLogicQuestion): ?>
                                        <button type="button" class="btn btn-secondary btn-sm"
                                            wire:click="resetAddAllState">
                                            <i class="fas fa-times me-1"></i>Cancel
                                        </button>
                                        <button type="button" class="btn btn-info btn-sm"
                                            wire:click="submitAddAllLogic">
                                            <i class="fas fa-check me-1"></i>
                                            <!--[if BLOCK]><![endif]--><?php if($currentQuestion->type === 'nps'): ?>
                                                Add Logic for All NPS Categories
                                            <?php else: ?>
                                                Add Logic for All Options
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-success btn-sm"
                                            wire:click="submitLogic">
                                            <i class="fas fa-check me-1"></i>Submit Logic
                                        </button>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
                    <h3 class="fs-6 fw-bold m-0">Logic Questions Listing</h3>
                </div>
                <div class="px-md-2">
                    <div class="table-responsive tableDiv h-100">
                        <table class="table bordered-table">
                            <thead>
                                <tr>
                                    <th class="text-center border">S. No.</th>
                                    <th class="text-center border">Question</th>
                                    <th class="text-center border">When select Option</th>
                                    <th class="text-center border">Jump to Next Question</th>
                                    <th class="text-center border">Answer Required</th>
                                    <th class="text-center border">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $questionIndex; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="text-center border"><?php echo e($loop->iteration); ?></td>
                                        <td class="text-center border"><?php echo e($data->question->question); ?></td>
                                        <td class="text-center border">
                                            <?php echo e($data->option->option ?? $data->trigger_option); ?>

                                        </td>
                                        <td class="text-center border"><?php echo e($data->nextQuestion->question); ?></td>
                                        <td class="text-center border">
                                            <!--[if BLOCK]><![endif]--><?php if($data->is_required): ?>
                                                <span class="badge bg-success">Yes</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">No</span>
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        </td>
                                        <td class="text-center border">
                                            <button class="btn btn-danger btn-sm"
                                                wire:click="confirmDelete(<?php echo e($data->id); ?>)"
                                                data-bs-toggle="tooltip" title="Delete this logic">
                                                <i class='fa fa-trash'></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No logic rules defined yet</td>
                                    </tr>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="<?php echo e(route('create-survey', base64_encode($surveyId))); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Edit Questions
                        </a>

                        <a href="<?php echo e(route('survey-preview', base64_encode($surveyId))); ?>" class="btn btn-success">
                            Go to Preview Survey <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-hidden="true"
                        wire:ignore.self>
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Confirm Deletion</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to delete this Question Logic? This action cannot be
                                    undone.
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-danger"
                                        wire:click="deleteLogic">Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        .add-all-card {
            transition: all 0.3s ease;
            border: 2px dashed #17a2b8;
        }

        .add-all-card:hover {
            border-style: solid;
            box-shadow: 0 4px 8px rgba(23, 162, 184, 0.2);
        }

        .add-all-checkbox:checked+label {
            color: #17a2b8 !important;
            font-weight: bold;
        }

        .logic-card-enter {
            animation: slideInDown 0.3s ease-out;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .option-card {
            transition: all 0.2s ease;
        }

        .option-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>

    <script>
        document.addEventListener('livewire:load', function() {
            Livewire.on('showDeleteConfirmation', () => {
                const modal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
                modal.show();
            });

            Livewire.on('hideDeleteConfirmation', () => {
                const modal = bootstrap.Modal.getInstance(document.getElementById(
                    'deleteConfirmationModal'));
                modal.hide();
            });

            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(t => new bootstrap.Tooltip(t));
        });
    </script>
</div>
<?php /**PATH C:\laragon\www\surveyCXM\resources\views/livewire/survey/add-logic.blade.php ENDPATH**/ ?>