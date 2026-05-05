{{-- Shared option-builder used by binary, single_choice and multiple_choice
     editor partials. The $correctMode variable selects how "correct" is
     captured: 'radio' (one correct) or 'checkbox' (any number correct). --}}

@php
    $existingOptions = $question?->options ?? collect();
    // Always render at least 2 rows on create; binary preseeds Yes/No.
    $minRows = max(2, $existingOptions->count());
    $correctMode = $correctMode ?? 'radio';
    $defaultLabels = $defaultLabels ?? [];
@endphp

<div class="form-group">
    <label>Options</label>
    <div id="options-list">
        @for ($i = 0; $i < $minRows; $i++)
            @php
                $opt = $existingOptions[$i] ?? null;
                $labelValue = old("options.$i.label", $opt?->label ?? ($defaultLabels[$i] ?? ''));
                $isCorrect = old('correct_option', null) !== null
                    ? (int) old('correct_option') === $i
                    : (bool) ($opt?->is_correct ?? false);
                $checkboxChecked = old("options.$i.is_correct", $opt?->is_correct ?? false);
            @endphp
            <div class="option-row">
                @if ($correctMode === 'radio')
                    <input type="radio" name="correct_option" value="{{ $i }}" {{ $isCorrect ? 'checked' : '' }} title="Mark as correct">
                @else
                    <input type="checkbox" name="options[{{ $i }}][is_correct]" value="1" {{ $checkboxChecked ? 'checked' : '' }} title="Mark as correct">
                @endif
                <input type="text" name="options[{{ $i }}][label]" placeholder="Option text" value="{{ $labelValue }}">
                <input type="file" name="options[{{ $i }}][image]" accept="image/*" title="Optional image">
                @if ($opt?->imageUrl())
                    <img src="{{ $opt->imageUrl() }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;" alt="">
                @endif
            </div>
        @endfor
    </div>
    @if (($lockRows ?? false) === false)
        <button type="button" class="btn btn-secondary btn-sm" onclick="addOptionRow()">+ Add another option</button>
    @endif
    <div class="muted" style="margin-top: 6px;">
        Options can be text, image, or both. {{ $correctMode === 'radio' ? 'Pick one correct option.' : 'Tick all correct options.' }}
    </div>
</div>

@unless ($lockRows ?? false)
<script>
(function () {
    let counter = {{ $minRows }};
    window.addOptionRow = function () {
        const list = document.getElementById('options-list');
        const i = counter++;
        const row = document.createElement('div');
        row.className = 'option-row';
        const correctInput = @json($correctMode) === 'radio'
            ? `<input type="radio" name="correct_option" value="${i}" title="Mark as correct">`
            : `<input type="checkbox" name="options[${i}][is_correct]" value="1" title="Mark as correct">`;
        row.innerHTML = correctInput +
            `<input type="text" name="options[${i}][label]" placeholder="Option text">` +
            `<input type="file" name="options[${i}][image]" accept="image/*" title="Optional image">`;
        list.appendChild(row);
    };
})();
</script>
@endunless
