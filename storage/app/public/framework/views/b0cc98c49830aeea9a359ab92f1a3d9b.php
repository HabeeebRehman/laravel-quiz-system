<input type="text"
       name="answers[<?php echo e($question->id); ?>][value]"
       value="<?php echo e(old("answers.{$question->id}.value")); ?>"
       placeholder="Type your answer" style="max-width: 480px;">
<?php /**PATH C:\Users\skhab\Downloads\laravel-quiz-system\laravel-quiz-system\resources\views/questions/types/text_input.blade.php ENDPATH**/ ?>