<input type="text" inputmode="decimal"
       name="answers[<?php echo e($question->id); ?>][value]"
       value="<?php echo e(old("answers.{$question->id}.value")); ?>"
       placeholder="Enter a number" style="max-width: 240px;">
<?php /**PATH C:\Users\skhab\Downloads\laravel-quiz-system\laravel-quiz-system\resources\views/questions/types/number_input.blade.php ENDPATH**/ ?>