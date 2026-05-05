<?php
    $oldChoices = old("answers.{$question->id}.value", []);
    $oldChoices = is_array($oldChoices) ? $oldChoices : [];
?>
<?php $__currentLoopData = $question->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <label style="display: block; padding: 8px; cursor: pointer;">
        <input type="checkbox" name="answers[<?php echo e($question->id); ?>][value][]" value="<?php echo e($option->id); ?>"
               <?php echo e(in_array($option->id, $oldChoices) ? 'checked' : ''); ?>>
        <?php echo $__env->make('questions.types._option_body', ['option' => $option], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </label>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\Users\skhab\Downloads\laravel-quiz-system\laravel-quiz-system\resources\views/questions/types/multiple_choice.blade.php ENDPATH**/ ?>