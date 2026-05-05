@php
    $oldChoices = old("answers.{$question->id}.value", []);
    $oldChoices = is_array($oldChoices) ? $oldChoices : [];
@endphp
@foreach ($question->options as $option)
    <label style="display: block; padding: 8px; cursor: pointer;">
        <input type="checkbox" name="answers[{{ $question->id }}][value][]" value="{{ $option->id }}"
               {{ in_array($option->id, $oldChoices) ? 'checked' : '' }}>
        @include('questions.types._option_body', ['option' => $option])
    </label>
@endforeach
