@extends('layouts.app')
@section('title', 'Take: '.$quiz->title)

@section('content')
    <h1>{{ $quiz->title }}</h1>
    @if ($quiz->description)
        <p class="muted">{{ $quiz->description }}</p>
    @endif

    <form method="POST" action="{{ route('attempts.submit', $quiz) }}">
        @csrf

        <div class="card">
            <div class="form-group">
                <label for="participant_name">Your name (optional)</label>
                <input type="text" id="participant_name" name="participant_name" value="{{ old('participant_name') }}">
            </div>
        </div>

        @foreach ($quiz->questions as $i => $question)
            <div class="card question-block">
                <div style="margin-bottom: 8px;">
                    <span class="badge">Q{{ $i + 1 }}</span>
                    <span class="badge">{{ $question->marks }} {{ Str::plural('mark', $question->marks) }}</span>
                </div>

                <div style="margin-bottom: 12px;">{!! $question->body !!}</div>

                @if ($question->imageUrl())
                    <img src="{{ $question->imageUrl() }}" class="preview" alt="">
                @endif

                @include('questions._video', ['question' => $question])

                <div style="margin-top: 16px;">
                    {{-- Render the question via its registered type partial.
                         This is what makes the attempt page extensible: adding
                         a new type means adding a Blade partial, not editing this view. --}}
                    @include($question->questionType()->attemptView(), ['question' => $question])
                </div>
            </div>
        @endforeach

        <div class="actions">
            <button type="submit" class="btn">Submit Quiz</button>
            <a href="{{ route('quizzes.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
