{{-- Fields common to every question type. Type-specific bits (options /
     correct_answer) live in the per-type editor partials. --}}

<div class="form-group">
    <label for="body">Question (HTML supported)</label>
    <textarea id="body" name="body" required>{{ old('body', $question?->body) }}</textarea>
    <div class="muted" style="margin-top: 4px;">You can paste rich HTML — bold, lists, links, etc.</div>
</div>

<div class="row">
    <div class="form-group">
        <label for="marks">Marks</label>
        <input type="number" id="marks" name="marks" min="1" max="1000" value="{{ old('marks', $question?->marks ?? 1) }}">
    </div>
    <div class="form-group">
        <label for="video_url">Video URL (optional)</label>
        <input type="url" id="video_url" name="video_url" value="{{ old('video_url', $question?->video_url) }}" placeholder="https://www.youtube.com/watch?v=...">
    </div>
</div>

<div class="form-group">
    <label for="image">Image (optional)</label>
    <input type="file" id="image" name="image" accept="image/*">
    @if ($question?->imageUrl())
        <img src="{{ $question->imageUrl() }}" class="preview" alt="">
        <div class="muted">Upload a new file to replace the existing image.</div>
    @endif
</div>
