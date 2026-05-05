@extends('layouts.app')
@section('title', 'Create Quiz')

@section('content')
    <h1>Create a New Quiz</h1>
    <div class="card">
        <form method="POST" action="{{ route('quizzes.store') }}">
            @csrf
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>
            </div>
            <div class="actions">
                <button type="submit" class="btn">Create Quiz</button>
                <a href="{{ route('quizzes.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
