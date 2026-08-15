@extends('layouts.app')
@section('title', 'Ask AI')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(168, 85, 247, 0.05)); border-color: rgba(168, 85, 247, 0.2);">
            <div class="card-body">
                <h4 style="font-weight: 800; color: var(--text-primary); margin: 0;">
                    <i class="bi bi-robot text-primary me-2"></i> Ask AI
                </h4>
                <p class="text-secondary small mt-2 mb-0">Your personal academic assistant. Ask questions about your courses, research, or study materials.</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card h-100" style="min-height: 400px; display: flex; flex-direction: column;">
            <div class="card-body flex-grow-1 d-flex flex-column justify-content-center text-center">
                <i class="bi bi-stars text-muted mb-3 d-block" style="font-size: 3rem;"></i>
                <h5 style="font-weight: 700; color: var(--text-primary);">AI Assistant is waking up...</h5>
                <p class="text-muted small">LLM integration coming soon.</p>
            </div>
            
            <div class="card-footer bg-transparent border-top border-light p-3">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Ask a question..." style="background: var(--bg-input); border-color: var(--border-subtle); color: var(--text-primary);">
                    <button class="btn btn-primary-glow" type="button"><i class="bi bi-send"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
