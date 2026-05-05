@extends('layouts.app')
@section('title', 'All Quizzes')

@section('content')
    <h1>All Quizzes</h1>

    @forelse ($quizzes as $quiz)
        <div class="card">
            <div class="row">
                <div>
                    <h3 style="margin: 0 0 4px;"><a href="{{ route('quizzes.show', $quiz) }}">{{ $quiz->title }}</a></h3>
                    <div class="muted">{{ $quiz->questions_count }} {{ Str::plural('question', $quiz->questions_count) }}</div>
                    @if ($quiz->description)
                        <p style="margin: 8px 0 0;">{{ $quiz->description }}</p>
                    @endif
                </div>
                <div class="actions" style="flex: 0 0 auto;">
                    <a href="{{ route('attempts.start', $quiz) }}" class="btn">Take Quiz</a>
                    <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-secondary">Manage</a>
                </div>
            </div>
        </div>
    @empty
        <div class="card" style="text-align: center;">
            <p class="muted">No quizzes yet. Create your first one!</p>
            <a href="{{ route('quizzes.create') }}" class="btn">Create Quiz</a>
        </div>
    @endforelse
@endsection
