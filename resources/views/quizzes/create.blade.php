@extends('layouts.app')
@section('title', 'Create Quiz')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-plus-circle me-2 text-primary"></i>Create New Quiz
            </div>
            <div class="card-body">
                <form action="{{ route('quizzes.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" placeholder="e.g. General Knowledge Quiz" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" rows="3" class="form-control"
                                  placeholder="Optional description for this quiz">{{ old('description') }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary"><i class="bi bi-arrow-right me-1"></i>Create & Add Questions</button>
                        <a href="{{ route('quizzes.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
