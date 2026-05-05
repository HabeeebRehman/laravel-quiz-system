<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Quiz System'); ?></title>
    <style>
        :root {
            --bg: #f6f7f9;
            --card: #ffffff;
            --border: #e3e5e8;
            --text: #1f2328;
            --muted: #6e7681;
            --accent: #2563eb;
            --accent-hover: #1d4ed8;
            --danger: #dc2626;
            --success: #16a34a;
            --warn: #d97706;
        }
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        header {
            background: var(--card);
            border-bottom: 1px solid var(--border);
            padding: 16px 0;
        }
        header .inner {
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            font-size: 20px;
            margin: 0;
        }
        header h1 a { color: var(--text); text-decoration: none; }
        main {
            max-width: 1080px;
            margin: 32px auto;
            padding: 0 24px;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 16px;
        }
        h1, h2, h3 { margin-top: 0; }
        a { color: var(--accent); }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        .btn:hover { background: var(--accent-hover); }
        .btn-secondary { background: #fff; color: var(--text); border: 1px solid var(--border); }
        .btn-secondary:hover { background: #f3f4f6; }
        .btn-danger { background: var(--danger); }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { padding: 4px 10px; font-size: 13px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: 500; margin-bottom: 6px; font-size: 14px; }
        input[type=text], input[type=number], input[type=url], textarea, select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
        }
        textarea { min-height: 100px; font-family: inherit; }
        .muted { color: var(--muted); font-size: 14px; }
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        ul.errors { margin: 0; padding-left: 20px; }
        .row { display: flex; gap: 16px; align-items: center; flex-wrap: wrap; }
        .row > * { flex: 1; min-width: 0; }
        .question-block {
            border-left: 3px solid var(--accent);
            padding: 16px 20px;
            background: #fafbfc;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .option-row {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 8px;
            padding: 8px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 6px;
        }
        .option-row input[type=text] { flex: 2; }
        .option-row input[type=file] { flex: 1; }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            background: #e5e7eb;
            color: var(--muted);
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
        .badge-success { background: #dcfce7; color: var(--success); }
        .badge-danger { background: #fee2e2; color: var(--danger); }
        img.preview { max-width: 200px; max-height: 150px; border-radius: 6px; margin-top: 8px; }
        .video-embed { margin-top: 8px; }
        .video-embed iframe { width: 100%; max-width: 560px; aspect-ratio: 16 / 9; border: 0; border-radius: 6px; }
        .score-display {
            text-align: center;
            padding: 32px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            border-radius: 8px;
            margin-bottom: 24px;
        }
        .score-display .score { font-size: 48px; font-weight: bold; }
        .score-display .label { font-size: 14px; opacity: 0.9; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        hr { border: 0; border-top: 1px solid var(--border); margin: 24px 0; }
        form.inline { display: inline; }
    </style>
</head>
<body>
    <header>
        <div class="inner">
            <h1><a href="<?php echo e(route('quizzes.index')); ?>">Quiz System</a></h1>
            <a href="<?php echo e(route('quizzes.create')); ?>" class="btn">New Quiz</a>
        </div>
    </header>
    <main>
        <?php if(session('status')): ?>
            <div class="alert alert-success"><?php echo e(session('status')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <strong>Please fix the following:</strong>
                <ul class="errors">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</body>
</html>
<?php /**PATH C:\Users\skhab\Downloads\laravel-quiz-system\laravel-quiz-system\resources\views/layouts/app.blade.php ENDPATH**/ ?>