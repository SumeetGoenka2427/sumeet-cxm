<div style="padding: 1rem; border: 1px solid #ccc; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">

    <div style="margin-top: 1rem; display: flex; gap: 0.5rem; justify-content: center;">
        <?php
            $scores = $reverseRating ? range(10, 0) : range(0, 10);
        ?>

        <!--[if BLOCK]><![endif]--><?php if($ratingScale == 1): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $scores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $color = '#e5e7eb'; 
                    if ($score <= 6) {
                        $color = '#ef4444'; 
                    } elseif ($score <= 8) {
                        $color = '#facc15'; 
                    } else {
                        $color = '#22c55e'; 
                    }

                    $isSelected = $selectedScore === $score;
                    $selectedStyle = $isSelected ? 'box-shadow:0 0 10px rgba(0,0,0,0.3); transform:scale(1.1);' : '';
                ?>

                <button type="button" wire:click="selectScore(<?php echo e($score); ?>)"
                    style="
                        padding:0.5rem 1rem;
                        border-radius:0.5rem;
                        transition:all 0.2s ease;
                        background: <?php echo e($color); ?>;
                        color:white;
                        border:none;
                        cursor:pointer;
                        <?php echo e($selectedStyle); ?>

                    "
                    onmouseover="this.style.opacity='0.8';" onmouseout="this.style.opacity='1';">
                    <?php echo e($score); ?>

                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

        <?php elseif($ratingScale == 2): ?>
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

                    $isSelected = $selectedScore === $score;
                    $selectedStyle = $isSelected ? 'transform:scale(1.3); text-shadow:0 0 5px #000;' : '';
                ?>

                <button type="button" wire:click="selectScore(<?php echo e($score); ?>)"
                    style="
                        font-size:2rem;
                        background:none;
                        border:none;
                        cursor:pointer;
                        transition:transform 0.2s;
                        <?php echo e($selectedStyle); ?>

                    "
                    onmouseover="this.style.transform='scale(1.3)'"
                    onmouseout="if(!<?php echo e($isSelected ? 'true' : 'false'); ?>) this.style.transform='scale(1)'">
                    <?php echo e($smiley); ?>

                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

        <?php elseif($ratingScale == 3): ?>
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

                    $isSelected = $selectedScore === $score;
                    $selectedStyle = $isSelected ? 'transform:scale(1.3); text-shadow:0 0 5px orange;' : '';
                ?>

                <button type="button" wire:click="selectScore(<?php echo e($score); ?>)"
                    style="
                        font-size:2rem;
                        background:none;
                        border:none;
                        cursor:pointer;
                        transition:transform 0.2s;
                        <?php echo e($selectedStyle); ?>

                    "
                    onmouseover="this.style.transform='scale(1.3)'"
                    onmouseout="if(!<?php echo e($isSelected ? 'true' : 'false'); ?>) this.style.transform='scale(1)'">
                    <?php echo e($emoji); ?>

                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>
</div>
<?php /**PATH C:\laragon\www\surveyCXM\resources\views/livewire/survey/nps-question.blade.php ENDPATH**/ ?>