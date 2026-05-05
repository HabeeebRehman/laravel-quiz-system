<input type="text" inputmode="decimal"
       name="answers[{{ $question->id }}][value]"
       value="{{ old("answers.{$question->id}.value") }}"
       placeholder="Enter a number" style="max-width: 240px;">
