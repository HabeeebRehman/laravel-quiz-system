@extends('layouts.app')
@section('title', $quiz->title)

@section('content')
    <div class="card">
        <div class="row">
            <div>
                <h1 style="margin-bottom: 4px;">{{ $quiz->title }}</h1>
                <div class="muted">Total marks: {{ $quiz->totalMarks() }}</div>
                @if ($quiz->description)
                    <p>{{ $quiz->description }}</p>
                @endif
            </div>
            <div class="actions" style="flex: 0 0 auto;">
                @if ($quiz->questions->isNotEmpty())
                    <a href="{{ route('attempts.start', $quiz) }}" class="btn">Take Quiz</a>
                @endif
                <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-secondary">Edit</a>
                <form method="POST" action="{{ route('quizzes.destroy', $quiz) }}" class="inline" onsubmit="return confirm('Delete this quiz and all its questions?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Add a Question</h2>
        <form method="GET" action="{{ route('questions.create', $quiz) }}" class="row">
            <div style="flex: 2;">
                <label for="type">Question Type</label>
                <select id="type" name="type">
                    @foreach ($typeOptions as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex: 0 0 auto; align-self: flex-end;">
                <button type="submit" class="btn">Add Question</button>
            </div>
        </form>
    </div>

    <h2>Questions ({{ $quiz->questions->count() }})</h2>

    @forelse ($quiz->questions as $i => $question)
        <div class="card">
            <div class="row">
                <div style="flex: 1;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                        <span class="badge">Q{{ $i + 1 }}</span>
                        <span class="badge">{{ $question->questionType()->label() }}</span>
                        <span class="badge">{{ $question->marks }} {{ Str::plural('mark', $question->marks) }}</span>
                    </div>
                    <div>{!! $question->body !!}</div>
                    @if ($question->imageUrl())
                        <img src="{{ $question->imageUrl() }}" class="preview" alt="">
                    @endif
                    @if ($question->video_url)
                        <div class="muted" style="margin-top: 8px;">📺 {{ $question->video_url }}</div>
                    @endif

                    @if ($question->questionType()->hasOptions() && $question->options->isNotEmpty())
                        <ul style="margin-top: 12px;">
                            @foreach ($question->options as $option)
                                <li>
                                    {{ $option->label ?? '(image option)' }}
                                    @if ($option->is_correct)
                                        <span class="badge badge-success">correct</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($question->questionType()->hasInlineAnswer())
                        <p class="muted" style="margin-top: 8px;">
                            Expected answer: <strong>{{ $question->correct_answer }}</strong>
                        </p>
                    @endif
                </div>
                <div class="actions" style="flex: 0 0 auto;">
                    <a href="{{ route('questions.edit', [$quiz, $question]) }}" class="btn btn-secondary btn-sm">Edit</a>
                    <form method="POST" action="{{ route('questions.destroy', [$quiz, $question]) }}" class="inline" onsubmit="return confirm('Delete this question?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="card">
            <p class="muted">No questions yet — pick a type above and click "Add Question".</p>
        </div>
    @endforelse
@endsection
