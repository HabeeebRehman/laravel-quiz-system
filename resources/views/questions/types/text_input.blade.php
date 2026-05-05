<input type="text"
       name="answers[{{ $question->id }}][value]"
       value="{{ old("answers.{$question->id}.value") }}"
       placeholder="Type your answer" style="max-width: 480px;">
