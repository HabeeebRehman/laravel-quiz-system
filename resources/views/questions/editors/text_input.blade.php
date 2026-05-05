<div class="form-group">
    <label for="correct_answer">Correct Answer (text)</label>
    <input type="text" id="correct_answer" name="correct_answer"
           value="{{ old('correct_answer', $question?->correct_answer) }}" required>
    <div class="muted" style="margin-top: 4px;">
        Comparison is case-insensitive and trims leading/trailing whitespace.
    </div>
</div>
