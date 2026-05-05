<?php $__env->startSection('title', 'Create Quiz'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Create a New Quiz</h1>
    <div class="card">
        <form method="POST" action="<?php echo e(route('quizzes.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="<?php echo e(old('title')); ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?php echo e(old('description')); ?></textarea>
            </div>
            <div class="actions">
                <button type="submit" class="btn">Create Quiz</button>
                <a href="<?php echo e(route('quizzes.index')); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\skhab\Downloads\laravel-quiz-system\laravel-quiz-system\resources\views/quizzes/create.blade.php ENDPATH**/ ?>