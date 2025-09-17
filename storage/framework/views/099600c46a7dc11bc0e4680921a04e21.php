<div class="p-6 bg-white rounded-lg shadow-md">
    <div class="dashboardMain" style="padding-top:120px">
        <div class="container-fluid">
            <div class="p-4 border rounded shadow-sm mb-4 bg-light">
                <h2 class="text-2xl font-bold mb-4">Other Configurations</h2>
                <hr class="form-divider">

                <form wire:submit.prevent="save">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Company Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Company Name"
                                wire:model.lazy="companyName">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['companyName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Number <span
                                    class="text-danger">*</span></label>
                            <input type="number" class="form-control" placeholder="Enter Contact Number"
                                wire:model.lazy="contactNumber">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['contactNumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Company Email <span
                                    class="text-danger">*</span></label>
                            <input type="email" class="form-control" placeholder="Enter Company Email"
                                wire:model.lazy="companyEmail">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['companyEmail'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Company Logo</label>
                            <input type="file" class="form-control" wire:model="companyLogo">

                            <!--[if BLOCK]><![endif]--><?php if($companyLogo): ?>
                                <div class="mt-2">
                                    <img src="<?php echo e($companyLogo->temporaryUrl()); ?>" alt="Logo Preview"
                                        style="height:60px;">
                                </div>
                            <?php elseif(!empty($savedData['logo'])): ?>
                                <div class="mt-2">
                                    <img src="<?php echo e(Storage::url($savedData['logo'])); ?>" alt="Saved Logo"
                                        style="height:60px;">
                                </div>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['companyLogo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">LinkedIn <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter LinkedIn URL"
                                wire:model.lazy="linkedin">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['linkedin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Facebook <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Facebook URL"
                                wire:model.lazy="facebook">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['facebook'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">X (Twitter) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter X/Twitter URL"
                                wire:model.lazy="x">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['x'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Instagram <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Instagram URL"
                                wire:model.lazy="instagram">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['instagram'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Other Details</label>
                            <textarea class="form-control" rows="3" placeholder="Enter any additional information"
                                wire:model.lazy="otherDetails"></textarea>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['otherDetails'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="col-12 text-end mt-3">
                            <button type="submit" class="btn btn-success">Save</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <script>
        window.addEventListener('resetSaved', () => {
            setTimeout(() => {
                document.querySelector('.text-success')?.classList.add('d-none');
            }, 2000);
        });
    </script>

</div>
<?php /**PATH C:\laragon\www\surveyCXM\resources\views/livewire/survey/other-configuration.blade.php ENDPATH**/ ?>