@extends('layouts.app')
@section('title', 'Messages')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card">
            <div class="card-body">
                <h4 style="font-weight: 800; color: var(--text-primary); margin: 0;">
                    <i class="bi bi-envelope text-primary me-2"></i> Messages
                </h4>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card h-100">
            <div class="card-body py-5 text-center">
                <i class="bi bi-chat-dots text-muted mb-3 d-block" style="font-size: 3rem;"></i>
                <h5 style="font-weight: 700; color: var(--text-primary);">Inbox</h5>
                <p class="text-muted small">Direct messaging with faculty and peers is being set up.</p>
            </div>
        </div>
    </div>
</div>
@endsection
