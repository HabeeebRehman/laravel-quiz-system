@foreach ($question->options as $option)
    <label style="display: block; padding: 8px; cursor: pointer;">
        <input type="radio" name="answers[{{ $question->id }}][value]" value="{{ $option->id }}"
               {{ old("answers.{$question->id}.value") == $option->id ? 'checked' : '' }}>
        @include('questions.types._option_body', ['option' => $option])
    </label>
@endforeach
