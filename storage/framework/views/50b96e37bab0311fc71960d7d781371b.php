<div class="p-4 bg-gray-100 rounded-lg shadow-md w-64">
    <h5 class="dashboard-heading text-lg font-semibold mb-4">Survey Configuration</h5>

    <!-- Font Selection -->
    <div class="mb-3">
        <label class="block font-medium">Font Selection:</label>
        <select wire:model.live="font" class="w-full p-2 border rounded">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $fontOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($option); ?>"><?php echo e($option); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </select>
    </div>

    <!-- Font Color Selection -->
    <div class="mb-3">
        <label class="block font-medium">Font Color:</label>
        <select wire:model.live="fontColor" class="w-full p-2 border rounded">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $colorOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($color); ?>" style="color: <?php echo e($color); ?>"><?php echo e($color); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </select>
    </div>

    <!-- Button Color Selection -->
    <div class="mb-3">
        <label class="block font-medium">Button Color:</label>
        <select wire:model.live="buttonColor" class="w-full p-2 border rounded">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $colorOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($color); ?>" style="color: <?php echo e($color); ?>"><?php echo e($color); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </select>
    </div>

    <button class="p-2 rounded text-white" style="background-color: <?php echo e($buttonColor); ?>">
        Preview Button
    </button>
</div>
<?php /**PATH C:\laragon\www\surveyCXM\resources\views/livewire/survey/survey-config.blade.php ENDPATH**/ ?>