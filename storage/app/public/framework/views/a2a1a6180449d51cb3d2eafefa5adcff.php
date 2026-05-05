
<span style="display: inline-flex; gap: 8px; align-items: center;">
    <?php if($option->imageUrl()): ?>
        <img src="<?php echo e($option->imageUrl()); ?>" style="max-width: 80px; max-height: 60px; border-radius: 4px;" alt="">
    <?php endif; ?>
    <?php if($option->label): ?>
        <span><?php echo e($option->label); ?></span>
    <?php endif; ?>
</span>
<?php /**PATH C:\Users\skhab\Downloads\laravel-quiz-system\laravel-quiz-system\resources\views/questions/types/_option_body.blade.php ENDPATH**/ ?>