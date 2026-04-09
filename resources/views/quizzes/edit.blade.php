@extends('layouts.app')
@section('title', 'Edit: ' . $quiz->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Quiz</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('quizzes.attempt', $quiz) }}" class="btn btn-success btn-sm">
            <i class="bi bi-play-fill me-1"></i>Preview / Attempt
        </a>
        <a href="{{ route('quizzes.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

{{-- Quiz details --}}
<div class="card mb-4">
    <div class="card-header bg-white fw-semibold">Quiz Details</div>
    <div class="card-body">
        <form action="{{ route('quizzes.update', $quiz) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $quiz->title) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Description</label>
                    <input type="text" name="description" class="form-control" value="{{ old('description', $quiz->description) }}">
                </div>
            </div>
            <button class="btn btn-primary btn-sm mt-3">
                <i class="bi bi-check-lg me-1"></i>Save Details
            </button>
        </form>
    </div>
</div>

{{-- Existing Questions --}}
@if($quiz->questions->isNotEmpty())
<div class="mb-4">
    <h5 class="fw-semibold mb-3">Questions ({{ $quiz->questions->count() }})</h5>
    @foreach($quiz->questions as $i => $question)
        <div class="card mb-3 question-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="badge bg-primary me-2">Q{{ $i + 1 }}</span>
                        <span class="badge bg-secondary badge-type">{{ \App\Models\Question::TYPES[$question->type] }}</span>
                        <span class="badge bg-warning text-dark ms-1">{{ $question->marks }} mark{{ $question->marks != 1 ? 's' : '' }}</span>
                    </div>
                    <div class="d-flex gap-1">
                        <button class="btn btn-outline-secondary btn-sm"
                                data-bs-toggle="collapse"
                                data-bs-target="#editQ{{ $question->id }}">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                        <form action="{{ route('quizzes.questions.destroy', [$quiz, $question]) }}" method="POST"
                              onsubmit="return confirm('Delete this question?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mb-2">{!! $question->body !!}</div>

                @if($question->image_url)
                    <img src="{{ $question->image_url }}" alt="Question image" class="img-thumbnail mb-2" style="max-height:150px">
                @endif

                @if($question->video_url)
                    <div class="mb-2">
                        <a href="{{ $question->video_url }}" target="_blank" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-youtube me-1"></i>Video attached
                        </a>
                    </div>
                @endif

                @if($question->options->isNotEmpty())
                    <div class="mt-2">
                        @foreach($question->options as $opt)
                            <div class="option-row d-flex align-items-center gap-2">
                                @if($opt->image_url)
                                    <img src="{{ $opt->image_url }}" style="max-height:40px" class="rounded">
                                @endif
                                <span>{{ $opt->text }}</span>
                                @if($opt->is_correct)
                                    <span class="correct-badge ms-auto"><i class="bi bi-check-lg"></i> Correct</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Inline edit form --}}
                <div class="collapse mt-3" id="editQ{{ $question->id }}">
                    @include('partials.question-form', [
                        'quiz'     => $quiz,
                        'question' => $question,
                        'action'   => route('quizzes.questions.update', [$quiz, $question]),
                        'method'   => 'PUT',
                    ])
                </div>
            </div>
        </div>
    @endforeach
</div>
@endif

{{-- Add new question --}}
<div class="card">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-plus-circle me-2 text-success"></i>Add New Question
    </div>
    <div class="card-body">
        @include('partials.question-form', [
            'quiz'     => $quiz,
            'question' => null,
            'action'   => route('quizzes.questions.store', $quiz),
            'method'   => 'POST',
        ])
    </div>
</div>
@endsection

@push('scripts')
<script>
// Show/hide option panels based on selected question type
document.addEventListener('change', function(e) {
    if (e.target.matches('[data-type-select]')) {
        const wrap = e.target.closest('[data-question-wrap]');
        updateTypeVisibility(wrap, e.target.value);
    }
});

document.querySelectorAll('[data-type-select]').forEach(sel => {
    updateTypeVisibility(sel.closest('[data-question-wrap]'), sel.value);
});

function updateTypeVisibility(wrap, type) {
    if (!wrap) return;
    const optionSection  = wrap.querySelector('[data-options-section]');
    const answerSection  = wrap.querySelector('[data-answer-section]');
    const isOptionBased  = ['binary','single_choice','multiple_choice'].includes(type);

    if (optionSection)  optionSection.style.display = isOptionBased ? '' : 'none';
    if (answerSection)  answerSection.style.display  = !isOptionBased ? '' : 'none';
}

// Dynamic add-option button
document.addEventListener('click', function(e) {
    if (e.target.closest('[data-add-option]')) {
        const wrap = e.target.closest('[data-question-wrap]');
        const container = wrap.querySelector('[data-options-container]');
        const idx = container.querySelectorAll('[data-option-row]').length;
        container.insertAdjacentHTML('beforeend', optionRowHtml(idx));
    }
    if (e.target.closest('[data-remove-option]')) {
        e.target.closest('[data-option-row]').remove();
    }
});

function optionRowHtml(idx) {
    return `
    <div class="option-row d-flex align-items-center gap-2 mb-2" data-option-row>
        <input type="text" name="options[${idx}][text]" class="form-control form-control-sm" placeholder="Option text">
        <input type="file" name="options[${idx}][image]" class="form-control form-control-sm" accept="image/*" style="max-width:180px">
        <div class="form-check ms-1 text-nowrap">
            <input class="form-check-input" type="checkbox" name="options[${idx}][is_correct]" value="1">
            <label class="form-check-label small">Correct</label>
        </div>
        <button type="button" class="btn btn-outline-danger btn-sm" data-remove-option>
            <i class="bi bi-x"></i>
        </button>
    </div>`;
}
</script>
@endpush
