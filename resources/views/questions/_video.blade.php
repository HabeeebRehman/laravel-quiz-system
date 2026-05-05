@php
    // Best-effort YouTube ID extraction. Falls back to a plain link if we
    // can't parse a known pattern, so any video URL is at least clickable.
    $videoUrl = $question->video_url;
    $ytId = null;
    if ($videoUrl && preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', $videoUrl, $m)) {
        $ytId = $m[1];
    }
@endphp

@if ($videoUrl)
    <div class="video-embed">
        @if ($ytId)
            <iframe src="https://www.youtube.com/embed/{{ $ytId }}" allowfullscreen></iframe>
        @else
            <a href="{{ $videoUrl }}" target="_blank" rel="noopener">{{ $videoUrl }}</a>
        @endif
    </div>
@endif
