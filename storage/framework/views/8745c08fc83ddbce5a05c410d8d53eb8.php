<div class="mt-4">
    <!--[if BLOCK]><![endif]--><?php if($ratingDesign == 'buttons'): ?>
        <div class="button-rating">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = range(1, $ratingScale); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button" wire:click="setRating(<?php echo e($score); ?>)">
                    <?php echo e($score); ?>

                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    <?php elseif($ratingDesign == 'slider'): ?>
        <div class="slider-rating">
            <label>Select Rating:</label>
            <input type="range" min="1" max="<?php echo e($ratingScale); ?>" wire:model="selectedRating">
            <p>Selected Rating: <?php echo e($selectedRating); ?></p>
        </div>
    <?php elseif($ratingDesign == 'stars'): ?>
        <div class="star-rating">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = range(1, $ratingScale); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span wire:click="setRating(<?php echo e($score); ?>)">
                    <?php echo e($selectedRating >= $score ? '⭐' : '☆'); ?>

                </span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div>
<?php /**PATH C:\laragon\www\surveyCXM\resources\views/livewire/survey/rating-scale-component.blade.php ENDPATH**/ ?>