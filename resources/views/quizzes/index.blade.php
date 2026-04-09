@extends('layouts.app')
@section('title', 'All Quizzes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-list-check me-2 text-primary"></i>All Quizzes</h2>
    <a href="{{ route('quizzes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Create Quiz
    </a>
</div>

@if($quizzes->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-clipboard-x display-1 text-muted"></i>
        <p class="mt-3 text-muted">No quizzes yet. Create your first one!</p>
        <a href="{{ route('quizzes.create') }}" class="btn btn-primary mt-2">Create Quiz</a>
    </div>
@else
    <div class="row g-3">
        @foreach($quizzes as $quiz)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold">{{ $quiz->title }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($quiz->description, 100) }}</p>
                        <span class="badge bg-primary-subtle text-primary">
                            {{ $quiz->questions_count }} question{{ $quiz->questions_count != 1 ? 's' : '' }}
                        </span>
                    </div>
                    <div class="card-footer bg-white d-flex gap-2">
                        <a href="{{ route('quizzes.attempt', $quiz) }}" class="btn btn-success btn-sm flex-fill">
                            <i class="bi bi-play-fill me-1"></i>Attempt
                        </a>
                        <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('quizzes.destroy', $quiz) }}" method="POST"
                              onsubmit="return confirm('Delete this quiz?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $quizzes->links() }}</div>
@endif
@endsection
