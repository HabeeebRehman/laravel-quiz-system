<?php $__env->startSection('title', 'Take: '.$quiz->title); ?>

<?php $__env->startSection('content'); ?>
    <h1><?php echo e($quiz->title); ?></h1>
    <?php if($quiz->description): ?>
        <p class="muted"><?php echo e($quiz->description); ?></p>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('attempts.submit', $quiz)); ?>">
        <?php echo csrf_field(); ?>

        <div class="card">
            <div class="form-group">
                <label for="participant_name">Your name (optional)</label>
                <input type="text" id="participant_name" name="participant_name" value="<?php echo e(old('participant_name')); ?>">
            </div>
        </div>

        <?php $__currentLoopData = $quiz->questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card question-block">
                <div style="margin-bottom: 8px;">
                    <span class="badge">Q<?php echo e($i + 1); ?></span>
                    <span class="badge"><?php echo e($question->marks); ?> <?php echo e(Str::plural('mark', $question->marks)); ?></span>
                </div>

                <div style="margin-bottom: 12px;"><?php echo $question->body; ?></div>

                <?php if($question->imageUrl()): ?>
                    <img src="<?php echo e($question->imageUrl()); ?>" class="preview" alt="">
                <?php endif; ?>

                <?php echo $__env->make('questions._video', ['question' => $question], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <div style="margin-top: 16px;">
                    
                    <?php echo $__env->make($question->questionType()->attemptView(), ['question' => $question], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div class="actions">
            <button type="submit" class="btn">Submit Quiz</button>
            <a href="<?php echo e(route('quizzes.index')); ?>" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\skhab\Downloads\laravel-quiz-system\laravel-quiz-system\resources\views/attempts/start.blade.php ENDPATH**/ ?>