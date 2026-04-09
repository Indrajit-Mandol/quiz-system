@extends('layouts.app')
@section('title', $quiz->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">{{ $quiz->title }}</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('quizzes.attempt', $quiz) }}" class="btn btn-success">
            <i class="bi bi-play-fill me-1"></i>Attempt Quiz
        </a>
        <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('quizzes.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

@if($quiz->description)
    <p class="text-muted mb-4">{{ $quiz->description }}</p>
@endif

<div class="mb-3">
    <span class="badge bg-primary">{{ $quiz->questions->count() }} Questions</span>
    <span class="badge bg-warning text-dark ms-1">{{ $quiz->totalMarks() }} Total Marks</span>
</div>

@forelse($quiz->questions as $i => $question)
    <div class="card mb-3 question-card">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <span>
                    <span class="badge bg-primary me-1">Q{{ $i + 1 }}</span>
                    <span class="badge bg-secondary">{{ \App\Models\Question::TYPES[$question->type] }}</span>
                </span>
                <span class="badge bg-warning text-dark">{{ $question->marks }} mark{{ $question->marks != 1 ? 's' : '' }}</span>
            </div>
            <div>{!! $question->body !!}</div>
            @if($question->image_url)
                <img src="{{ $question->image_url }}" class="img-thumbnail mt-2" style="max-height:150px">
            @endif
        </div>
    </div>
@empty
    <div class="alert alert-info">No questions added yet. <a href="{{ route('quizzes.edit', $quiz) }}">Add questions</a>.</div>
@endforelse
@endsection
