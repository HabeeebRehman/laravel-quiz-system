@extends('layouts.app')
@section('title', 'Result')

@section('content')
    <div class="score-display">
        <div class="label">{{ $attempt->quiz->title }}</div>
        <div class="score">{{ rtrim(rtrim(number_format($attempt->score, 2), '0'), '.') }} / {{ $attempt->max_score }}</div>
        <div class="label">{{ $attempt->percentage() }}% &middot; {{ $attempt->participant_name ?: 'Anonymous' }}</div>
    </div>

    <h2>Breakdown</h2>

    @foreach ($attempt->answers as $i => $answer)
        @php $q = $answer->question; $type = $q->questionType(); @endphp
        <div class="card question-block">
            <div style="margin-bottom: 8px;">
                <span class="badge">Q{{ $i + 1 }}</span>
                <span class="badge {{ $answer->awarded_marks > 0 ? 'badge-success' : 'badge-danger' }}">
                    {{ rtrim(rtrim(number_format($answer->awarded_marks, 2), '0'), '.') }} / {{ $q->marks }}
                </span>
            </div>

            <div style="margin-bottom: 12px;">{!! $q->body !!}</div>

            <p>
                <strong>Your answer:</strong>
                {{ \App\Services\AnswerFormatter::format($answer) }}
            </p>

            @if ($type->hasOptions())
                <p>
                    <strong>Correct option(s):</strong>
                    @foreach ($q->options->where('is_correct', true) as $option)
                        <span class="badge badge-success">{{ $option->label ?? '(image)' }}</span>
                    @endforeach
                </p>
            @elseif ($type->hasInlineAnswer())
                <p><strong>Correct answer:</strong> {{ $q->correct_answer }}</p>
            @endif
        </div>
    @endforeach

    <div class="actions">
        <a href="{{ route('attempts.start', $attempt->quiz) }}" class="btn">Try Again</a>
        <a href="{{ route('quizzes.index') }}" class="btn btn-secondary">All Quizzes</a>
    </div>
@endsection
