@extends('layouts.app')
@section('title', 'Result')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        {{-- Score card --}}
        <div class="card mb-4 text-center">
            <div class="card-body py-5">
                <h2 class="fw-bold mb-1">{{ $attempt->quiz->title }}</h2>
                <p class="text-muted mb-4">
                    Attempted by <strong>{{ $attempt->participant_name ?? 'Anonymous' }}</strong>
                    &middot; {{ $attempt->submitted_at?->format('d M Y, H:i') }}
                </p>

                @php $pass = $attempt->percentage() >= 50; @endphp
                <div class="result-circle {{ $pass ? 'result-pass' : 'result-fail' }} mb-3">
                    <div>{{ $attempt->percentage() }}%</div>
                    <div style="font-size:.85rem;font-weight:400">{{ $attempt->score }}/{{ $attempt->total_marks }}</div>
                </div>

                <h4 class="mt-3 {{ $pass ? 'text-success' : 'text-danger' }}">
                    {{ $pass ? '🎉 Passed!' : '😔 Try Again' }}
                </h4>
                <p class="text-muted">
                    You scored <strong>{{ $attempt->score }}</strong> out of
                    <strong>{{ $attempt->total_marks }}</strong> marks.
                </p>

                <div class="d-flex justify-content-center gap-2 mt-3">
                    <a href="{{ route('quizzes.attempt', $attempt->quiz) }}" class="btn btn-primary">
                        <i class="bi bi-arrow-repeat me-1"></i>Try Again
                    </a>
                    <a href="{{ route('quizzes.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-list-check me-1"></i>All Quizzes
                    </a>
                </div>
            </div>
        </div>

        {{-- Per-question breakdown --}}
        <h5 class="fw-semibold mb-3">Answer Review</h5>

        @foreach($attempt->answers as $i => $answer)
            @php $q = $answer->question; @endphp
            <div class="card mb-3 border-{{ $answer->is_correct ? 'success' : 'danger' }}">
                <div class="card-header d-flex justify-content-between bg-white">
                    <span>
                        <span class="fw-semibold">Q{{ $i + 1 }}.</span>
                        <span class="badge bg-secondary ms-1">{{ \App\Models\Question::TYPES[$q->type] }}</span>
                    </span>
                    <span>
                        @if($answer->is_correct)
                            <span class="badge bg-success"><i class="bi bi-check-lg me-1"></i>Correct &middot; +{{ $answer->marks_awarded }}</span>
                        @else
                            <span class="badge bg-danger"><i class="bi bi-x-lg me-1"></i>Incorrect &middot; 0/{{ $q->marks }}</span>
                        @endif
                    </span>
                </div>
                <div class="card-body">
                    <div class="mb-2">{!! $q->body !!}</div>

                    @if($q->image_url)
                        <img src="{{ $q->image_url }}" class="img-thumbnail mb-2" style="max-height:120px">
                    @endif

                    {{-- Show submitted answer --}}
                    <p class="mb-1 small">
                        <span class="fw-semibold text-muted">Your answer:</span>
                        @if(in_array($q->type, ['binary','single_choice']))
                            @php $sel = $q->options->firstWhere('id', (int)$answer->value); @endphp
                            {{ $sel?->text ?? '(no answer)' }}
                            @if($sel?->image_url)<img src="{{ $sel->image_url }}" style="max-height:30px" class="rounded ms-1">@endif
                        @elseif($q->type === 'multiple_choice')
                            @php $ids = json_decode($answer->value, true) ?? []; @endphp
                            @forelse($q->options->whereIn('id', $ids) as $opt)
                                <span class="badge bg-primary-subtle text-primary me-1">{{ $opt->text }}</span>
                            @empty
                                <em class="text-muted">(no answer)</em>
                            @endforelse
                        @else
                            <span>{{ $answer->value ?? '(no answer)' }}</span>
                        @endif
                    </p>

                    {{-- Show correct answer --}}
                    @if(!$answer->is_correct)
                        <p class="mb-0 small text-success">
                            <span class="fw-semibold">Correct answer:</span>
                            @if(in_array($q->type, ['binary','single_choice']))
                                @php $correct = $q->options->firstWhere('is_correct', true); @endphp
                                {{ $correct?->text }}
                                @if($correct?->image_url)<img src="{{ $correct->image_url }}" style="max-height:30px" class="rounded ms-1">@endif
                            @elseif($q->type === 'multiple_choice')
                                @foreach($q->options->where('is_correct', true) as $opt)
                                    <span class="badge bg-success-subtle text-success me-1">{{ $opt->text }}</span>
                                @endforeach
                            @else
                                {{ $q->options->firstWhere('is_correct', true)?->text }}
                            @endif
                        </p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
