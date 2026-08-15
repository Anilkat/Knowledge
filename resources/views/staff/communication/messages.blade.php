@extends('layouts.app')
@section('title', 'Messages')
@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <h2 class="h4 mb-1" style="font-weight: 800; color: var(--text-primary);">
            <i class="bi bi-chat-dots text-primary"></i> Messages
        </h2>
        <p class="text-secondary mb-0">Communicate directly with students and other faculty members.</p>
    </div>
</div>
<div class="glass-card text-center p-5 text-secondary animate-in">
    <i class="bi bi-chat-left-dots mb-3" style="font-size: 3rem;"></i>
    <h5 class="text-white">Messaging System</h5>
    <p>The messaging system is currently offline for maintenance.</p>
</div>
@endsection
