@extends('layouts.app')
@section('title', 'Calendar')
@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <h2 class="h4 mb-1" style="font-weight: 800; color: var(--text-primary);">
            <i class="bi bi-calendar-date text-primary"></i> Academic Calendar
        </h2>
        <p class="text-secondary mb-0">View upcoming classes, assignment deadlines, and events.</p>
    </div>
</div>
<div class="glass-card text-center p-5 text-secondary animate-in">
    <i class="bi bi-calendar-week mb-3" style="font-size: 3rem;"></i>
    <h5 class="text-white">Calendar Integration</h5>
    <p>Calendar sync is being configured for your department.</p>
</div>
@endsection
