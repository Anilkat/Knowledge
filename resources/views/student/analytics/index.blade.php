@extends('layouts.app')
@section('title', 'Learning Analytics')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(6, 214, 160, 0.05)); border-color: rgba(99, 102, 241, 0.2);">
            <div class="card-body">
                <h4 style="font-weight: 800; color: var(--text-primary); margin: 0;">
                    <i class="bi bi-graph-up-arrow text-primary me-2"></i> Learning Analytics
                </h4>
                <p class="text-secondary small mt-2 mb-0">Track your academic progress, resource utilization, and reading habits over time.</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card h-100">
            <div class="card-body d-flex flex-column justify-content-center text-center py-5">
                <i class="bi bi-bar-chart text-muted mb-3 d-block" style="font-size: 3rem;"></i>
                <h5 style="font-weight: 700; color: var(--text-primary);">Study Hours & Engagement</h5>
                <p class="text-muted small">Your engagement charts will appear here as you interact more with the platform.</p>
            </div>
        </div>
    </div>
    <div class="col-lg-4 animate-in" style="animation-delay: 0.2s;">
        <div class="glass-card h-100">
            <div class="card-body d-flex flex-column justify-content-center text-center py-5">
                <i class="bi bi-pie-chart text-muted mb-3 d-block" style="font-size: 3rem;"></i>
                <h5 style="font-weight: 700; color: var(--text-primary);">Resource Types Used</h5>
                <p class="text-muted small">Analytics compiling...</p>
            </div>
        </div>
    </div>
</div>
@endsection
