@extends('layouts.app')
@section('title', 'Attempt: ' . $quiz->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body">
                <h3 class="fw-bold mb-1">{{ $quiz->title }}</h3>
                @if($quiz->description)
                    <p class="text-muted mb-0">{{ $quiz->description }}</p>
                @endif
                <span class="badge bg-primary mt-2">{{ $quiz->questions->count() }} Questions</span>
                <span class="badge bg-warning text-dark mt-2">{{ $quiz->totalMarks() }} Total Marks</span>
            </div>
        </div>

        <form action="{{ route('attempts.store', $quiz) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Your Name (optional)</label>
                <input type="text" name="participant_name" class="form-control"
                       placeholder="Anonymous" value="{{ old('participant_name') }}">
            </div>

            @foreach($quiz->questions as $i => $question)
                @php $fieldName = 'question_' . $question->id; @endphp
                <div class="card mb-3 question-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold text-muted small">Q{{ $i + 1 }} &middot;
                                {{ \App\Models\Question::TYPES[$question->type] }}</span>
                            <span class="badge bg-warning text-dark">{{ $question->marks }} mark{{ $question->marks != 1 ? 's' : '' }}</span>
                        </div>

                        {{-- Question body --}}
                        <div class="mb-3">{!! $question->body !!}</div>

                        {{-- Question image --}}
                        @if($question->image_url)
                            <img src="{{ $question->image_url }}" class="img-fluid rounded mb-3" style="max-height:250px">
                        @endif

                        {{-- Question video --}}
                        @if($question->video_url)
                            @php
                                preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $question->video_url, $m);
                                $videoId = $m[1] ?? null;
                            @endphp
                            @if($videoId)
                                <div class="video-embed mb-3" style="max-width:480px">
                                    <iframe src="https://www.youtube.com/embed/{{ $videoId }}"
                                            allowfullscreen title="Question video"></iframe>
                                </div>
                            @else
                                <a href="{{ $question->video_url }}" target="_blank" class="btn btn-outline-danger btn-sm mb-3">
                                    <i class="bi bi-play-circle me-1"></i>Watch Video
                                </a>
                            @endif
                        @endif

                        {{-- Answer input --}}
                        @switch($question->type)

                            @case('binary')
                            @case('single_choice')
                                @foreach($question->options as $option)
                                    <div class="form-check option-row mb-2">
                                        <input class="form-check-input" type="radio"
                                               name="{{ $fieldName }}" value="{{ $option->id }}"
                                               id="opt_{{ $option->id }}"
                                               {{ old($fieldName) == $option->id ? 'checked' : '' }}>
                                        <label class="form-check-label d-flex align-items-center gap-2" for="opt_{{ $option->id }}">
                                            @if($option->image_url)
                                                <img src="{{ $option->image_url }}" style="max-height:50px" class="rounded">
                                            @endif
                                            {{ $option->text }}
                                        </label>
                                    </div>
                                @endforeach
                                @break

                            @case('multiple_choice')
                                <p class="small text-muted mb-2"><i class="bi bi-info-circle me-1"></i>Select all that apply.</p>
                                @foreach($question->options as $option)
                                    <div class="form-check option-row mb-2">
                                        @php
                                            $oldVal = old($fieldName, []);
                                            $checked = in_array($option->id, (array)$oldVal);
                                        @endphp
                                        <input class="form-check-input" type="checkbox"
                                               name="{{ $fieldName }}[]" value="{{ $option->id }}"
                                               id="opt_{{ $option->id }}"
                                               {{ $checked ? 'checked' : '' }}>
                                        <label class="form-check-label d-flex align-items-center gap-2" for="opt_{{ $option->id }}">
                                            @if($option->image_url)
                                                <img src="{{ $option->image_url }}" style="max-height:50px" class="rounded">
                                            @endif
                                            {{ $option->text }}
                                        </label>
                                    </div>
                                @endforeach
                                @break

                            @case('number_input')
                                <input type="number" step="any" name="{{ $fieldName }}"
                                       class="form-control" style="max-width:200px"
                                       placeholder="Enter a number"
                                       value="{{ old($fieldName) }}">
                                @break

                            @case('text_input')
                                <input type="text" name="{{ $fieldName }}"
                                       class="form-control"
                                       placeholder="Type your answer here"
                                       value="{{ old($fieldName) }}">
                                @break

                        @endswitch
                    </div>
                </div>
            @endforeach

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-send-fill me-2"></i>Submit Quiz
                </button>
                <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
