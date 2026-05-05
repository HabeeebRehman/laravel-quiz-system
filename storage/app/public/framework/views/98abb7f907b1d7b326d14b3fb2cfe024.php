<?php $__env->startSection('title', $quiz->title); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="row">
            <div>
                <h1 style="margin-bottom: 4px;"><?php echo e($quiz->title); ?></h1>
                <div class="muted">Total marks: <?php echo e($quiz->totalMarks()); ?></div>
                <?php if($quiz->description): ?>
                    <p><?php echo e($quiz->description); ?></p>
                <?php endif; ?>
            </div>
            <div class="actions" style="flex: 0 0 auto;">
                <?php if($quiz->questions->isNotEmpty()): ?>
                    <a href="<?php echo e(route('attempts.start', $quiz)); ?>" class="btn">Take Quiz</a>
                <?php endif; ?>
                <a href="<?php echo e(route('quizzes.edit', $quiz)); ?>" class="btn btn-secondary">Edit</a>
                <form method="POST" action="<?php echo e(route('quizzes.destroy', $quiz)); ?>" class="inline" onsubmit="return confirm('Delete this quiz and all its questions?');">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Add a Question</h2>
        <form method="GET" action="<?php echo e(route('questions.create', $quiz)); ?>" class="row">
            <div style="flex: 2;">
                <label for="type">Question Type</label>
                <select id="type" name="type">
                    <?php $__currentLoopData = $typeOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>"><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div style="flex: 0 0 auto; align-self: flex-end;">
                <button type="submit" class="btn">Add Question</button>
            </div>
        </form>
    </div>

    <h2>Questions (<?php echo e($quiz->questions->count()); ?>)</h2>

    <?php $__empty_1 = true; $__currentLoopData = $quiz->questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card">
            <div class="row">
                <div style="flex: 1;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                        <span class="badge">Q<?php echo e($i + 1); ?></span>
                        <span class="badge"><?php echo e($question->questionType()->label()); ?></span>
                        <span class="badge"><?php echo e($question->marks); ?> <?php echo e(Str::plural('mark', $question->marks)); ?></span>
                    </div>
                    <div><?php echo $question->body; ?></div>
                    <?php if($question->imageUrl()): ?>
                        <img src="<?php echo e($question->imageUrl()); ?>" class="preview" alt="">
                    <?php endif; ?>
                    <?php if($question->video_url): ?>
                        <div class="muted" style="margin-top: 8px;">📺 <?php echo e($question->video_url); ?></div>
                    <?php endif; ?>

                    <?php if($question->questionType()->hasOptions() && $question->options->isNotEmpty()): ?>
                        <ul style="margin-top: 12px;">
                            <?php $__currentLoopData = $question->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <?php echo e($option->label ?? '(image option)'); ?>

                                    <?php if($option->is_correct): ?>
                                        <span class="badge badge-success">correct</span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>

                    <?php if($question->questionType()->hasInlineAnswer()): ?>
                        <p class="muted" style="margin-top: 8px;">
                            Expected answer: <strong><?php echo e($question->correct_answer); ?></strong>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="actions" style="flex: 0 0 auto;">
                    <a href="<?php echo e(route('questions.edit', [$quiz, $question])); ?>" class="btn btn-secondary btn-sm">Edit</a>
                    <form method="POST" action="<?php echo e(route('questions.destroy', [$quiz, $question])); ?>" class="inline" onsubmit="return confirm('Delete this question?');">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card">
            <p class="muted">No questions yet — pick a type above and click "Add Question".</p>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\skhab\Downloads\laravel-quiz-system\laravel-quiz-system\resources\views/quizzes/show.blade.php ENDPATH**/ ?>