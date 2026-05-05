@extends('layouts.app')
@section('title', 'Edit '.$quiz->title)

@section('content')
    <h1>Edit Quiz</h1>
    <div class="card">
        <form method="POST" action="{{ route('quizzes.update', $quiz) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title', $quiz->title) }}" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description', $quiz->description) }}</textarea>
            </div>
            <div class="actions">
                <button type="submit" class="btn">Save Changes</button>
                <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
