@extends('layouts.app')
@section('title', 'Add Question')

@section('content')
    <h1>Add Question</h1>
    <p class="muted">Type: <strong>{{ $typeOptions[$type] }}</strong></p>

    <div class="card">
        <form method="POST" action="{{ route('questions.store', $quiz) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">

            @include('questions._common_fields', ['question' => null])

            {{-- Type-specific editor partial. Each registered question type points
                 to its own editor view via QuestionTypeContract::editorView(). --}}
            @include(app(\App\QuestionTypes\QuestionTypeRegistry::class)->get($type)->editorView(), [
                'question' => null,
            ])

            <div class="actions" style="margin-top: 16px;">
                <button type="submit" class="btn">Save Question</button>
                <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
