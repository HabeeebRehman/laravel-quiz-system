<?php $__env->startSection('title', 'All Quizzes'); ?>

<?php $__env->startSection('content'); ?>
    <h1>All Quizzes</h1>

    <?php $__empty_1 = true; $__currentLoopData = $quizzes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quiz): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card">
            <div class="row">
                <div>
                    <h3 style="margin: 0 0 4px;"><a href="<?php echo e(route('quizzes.show', $quiz)); ?>"><?php echo e($quiz->title); ?></a></h3>
                    <div class="muted"><?php echo e($quiz->questions_count); ?> <?php echo e(Str::plural('question', $quiz->questions_count)); ?></div>
                    <?php if($quiz->description): ?>
                        <p style="margin: 8px 0 0;"><?php echo e($quiz->description); ?></p>
                    <?php endif; ?>
                </div>
                <div class="actions" style="flex: 0 0 auto;">
                    <a href="<?php echo e(route('attempts.start', $quiz)); ?>" class="btn">Take Quiz</a>
                    <a href="<?php echo e(route('quizzes.show', $quiz)); ?>" class="btn btn-secondary">Manage</a>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card" style="text-align: center;">
            <p class="muted">No quizzes yet. Create your first one!</p>
            <a href="<?php echo e(route('quizzes.create')); ?>" class="btn">Create Quiz</a>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\skhab\Downloads\laravel-quiz-system\laravel-quiz-system\resources\views/quizzes/index.blade.php ENDPATH**/ ?>