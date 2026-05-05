@extends('layouts.app')
@section('title', 'Edit Question')

@section('content')
    <h1>Edit Question</h1>
    <p class="muted">Type: <strong>{{ $question->questionType()->label() }}</strong></p>

    <div class="card">
        <form method="POST" action="{{ route('questions.update', [$quiz, $question]) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            @include('questions._common_fields', ['question' => $question])

            @include($question->questionType()->editorView(), ['question' => $question])

            <div class="actions" style="margin-top: 16px;">
                <button type="submit" class="btn">Save Changes</button>
                <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
