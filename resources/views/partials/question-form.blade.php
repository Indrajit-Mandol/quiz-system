{{--
    Reusable question form partial.
    Props:
      $quiz     - Quiz model
      $question - Question model|null  (null = create mode)
      $action   - form action URL
      $method   - POST | PUT
--}}
<form action="{{ $action }}" method="POST" enctype="multipart/form-data" data-question-wrap>
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    <div class="row g-3 mb-3">
        {{-- Type selector --}}
        <div class="col-md-4">
            <label class="form-label fw-semibold">Question Type</label>
            <select name="type" class="form-select" data-type-select required>
                @foreach($questionTypes as $value => $label)
                    <option value="{{ $value }}"
                        {{ old('type', $question?->type) === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Marks --}}
        <div class="col-md-2">
            <label class="form-label fw-semibold">Marks</label>
            <input type="number" name="marks" class="form-control" min="1"
                   value="{{ old('marks', $question?->marks ?? 1) }}" required>
        </div>

        {{-- Video URL --}}
        <div class="col-md-6">
            <label class="form-label fw-semibold">Video URL <small class="text-muted">(optional)</small></label>
            <input type="url" name="video_url" class="form-control"
                   placeholder="https://youtube.com/..."
                   value="{{ old('video_url', $question?->video_url) }}">
        </div>
    </div>

    {{-- Body / Rich text --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Question Body (HTML allowed)</label>
        <textarea name="body" rows="3" class="form-control" required
                  placeholder="Enter question text. HTML tags are supported.">{{ old('body', $question?->body) }}</textarea>
    </div>

    {{-- Image upload --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Question Image <small class="text-muted">(optional)</small></label>
        @if($question?->image_url)
            <div class="mb-1">
                <img src="{{ $question->image_url }}" class="img-thumbnail" style="max-height:80px">
                <small class="text-muted ms-2">Upload new to replace</small>
            </div>
        @endif
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    {{-- Options (for binary / single / multiple choice) --}}
    <div data-options-section>
        <label class="form-label fw-semibold">Answer Options</label>
        <div data-options-container>
            @if($question && $question->options->isNotEmpty())
                @foreach($question->options as $i => $opt)
                    <div class="option-row d-flex align-items-center gap-2 mb-2" data-option-row>
                        <input type="text" name="options[{{ $i }}][text]" class="form-control form-control-sm"
                               placeholder="Option text" value="{{ $opt->text }}">
                        @if($opt->image_url)
                            <img src="{{ $opt->image_url }}" style="max-height:36px" class="rounded">
                        @endif
                        <input type="file" name="options[{{ $i }}][image]" class="form-control form-control-sm"
                               accept="image/*" style="max-width:180px">
                        <div class="form-check ms-1 text-nowrap">
                            <input class="form-check-input" type="checkbox"
                                   name="options[{{ $i }}][is_correct]" value="1"
                                   {{ $opt->is_correct ? 'checked' : '' }}>
                            <label class="form-check-label small">Correct</label>
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-sm" data-remove-option>
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                @endforeach
            @else
                {{-- Default 2 blank option rows for new question --}}
                @foreach([0,1] as $i)
                    <div class="option-row d-flex align-items-center gap-2 mb-2" data-option-row>
                        <input type="text" name="options[{{ $i }}][text]"
                               class="form-control form-control-sm" placeholder="Option text">
                        <input type="file" name="options[{{ $i }}][image]"
                               class="form-control form-control-sm" accept="image/*" style="max-width:180px">
                        <div class="form-check ms-1 text-nowrap">
                            <input class="form-check-input" type="checkbox"
                                   name="options[{{ $i }}][is_correct]" value="1">
                            <label class="form-check-label small">Correct</label>
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-sm" data-remove-option>
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                @endforeach
            @endif
        </div>
        <button type="button" class="btn btn-outline-secondary btn-sm mt-1" data-add-option>
            <i class="bi bi-plus me-1"></i>Add Option
        </button>
    </div>

    {{-- Correct answer for input types --}}
    <div data-answer-section style="display:none">
        <label class="form-label fw-semibold">Correct Answer</label>
        <input type="text" name="correct_answer" class="form-control"
               placeholder="Enter the exact correct answer"
               value="{{ old('correct_answer', $question?->options->where('is_correct', true)->first()?->text) }}">
        <div class="form-text">For number input: enter the exact number. For text input: case-insensitive match.</div>
    </div>

    <div class="mt-3">
        <button class="btn btn-success btn-sm">
            <i class="bi bi-check-lg me-1"></i>
            {{ $question ? 'Update Question' : 'Add Question' }}
        </button>
    </div>
</form>
