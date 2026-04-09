<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quiz System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .navbar-brand { font-weight: 700; letter-spacing: 1px; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .badge-type { font-size: .75rem; }
        .question-card { border-left: 4px solid #0d6efd; }
        .option-row { background: #f8f9fa; border-radius: 6px; padding: 8px 12px; margin-bottom: 6px; }
        .correct-badge { background: #198754; color: #fff; font-size: .7rem; padding: 2px 7px; border-radius: 99px; }
        .result-circle { width: 140px; height: 140px; border-radius: 50%; display: flex; flex-direction: column;
                         align-items: center; justify-content: center; font-size: 2rem; font-weight: 700;
                         margin: 0 auto; border: 6px solid; }
        .result-pass { border-color: #198754; color: #198754; }
        .result-fail { border-color: #dc3545; color: #dc3545; }
        .video-embed { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; }
        .video-embed iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('quizzes.index') }}">
            <i class="bi bi-patch-question-fill me-2"></i>Quiz System
        </a>
        <div class="ms-auto">
            <a href="{{ route('quizzes.create') }}" class="btn btn-light btn-sm">
                <i class="bi bi-plus-lg me-1"></i>New Quiz
            </a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    @foreach (['success','error','info'] as $level)
        @if(session($level))
            <div class="alert alert-{{ $level === 'error' ? 'danger' : $level }} alert-dismissible fade show">
                {{ session($level) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
