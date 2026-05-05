<div class="form-group">
    <label for="correct_answer">Correct Answer (numeric)</label>
    <input type="text" id="correct_answer" name="correct_answer" inputmode="decimal"
           value="{{ old('correct_answer', $question?->correct_answer) }}" required>
    <div class="muted" style="margin-top: 4px;">
        Submitted answers are matched against this value with floating-point tolerance.
    </div>
</div>
