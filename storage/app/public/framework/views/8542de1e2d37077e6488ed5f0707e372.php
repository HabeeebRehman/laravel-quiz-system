<?php
    // Best-effort YouTube ID extraction. Falls back to a plain link if we
    // can't parse a known pattern, so any video URL is at least clickable.
    $videoUrl = $question->video_url;
    $ytId = null;
    if ($videoUrl && preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', $videoUrl, $m)) {
        $ytId = $m[1];
    }
?>

<?php if($videoUrl): ?>
    <div class="video-embed">
        <?php if($ytId): ?>
            <iframe src="https://www.youtube.com/embed/<?php echo e($ytId); ?>" allowfullscreen></iframe>
        <?php else: ?>
            <a href="<?php echo e($videoUrl); ?>" target="_blank" rel="noopener"><?php echo e($videoUrl); ?></a>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\skhab\Downloads\laravel-quiz-system\laravel-quiz-system\resources\views/questions/_video.blade.php ENDPATH**/ ?>