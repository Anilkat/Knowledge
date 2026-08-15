@extends('layouts.app')
@section('title', 'Notifications')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card">
            <div class="card-body">
                <h4 style="font-weight: 800; color: var(--text-primary); margin: 0;">
                    <i class="bi bi-bell text-primary me-2"></i> Notifications
                </h4>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card h-100">
            <div class="card-body">
                @if($notifications->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($notifications as $notification)
                            <div class="list-group-item bg-transparent border-bottom border-light p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-1 text-primary">{{ $notification->data['title'] ?? 'Notification' }}</h6>
                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1 text-secondary small">{{ $notification->data['message'] ?? '' }}</p>
                                @if(!empty($notification->data['whatsapp_link']))
                                    <div class="mt-2">
                                        <a href="{{ $notification->data['whatsapp_link'] }}" target="_blank" class="btn btn-sm text-white" style="background:#25D366;border-radius:20px;font-size:0.78rem;font-weight:700;padding:4px 12px;display:inline-flex;align-items:center;gap:6px;">
                                            <i class="bi bi-whatsapp"></i> Send via WhatsApp
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3">
                        {{ $notifications->links() }}
                    </div>
                @else
                    <div class="py-5 text-center">
                        <i class="bi bi-bell-slash text-muted mb-3 d-block" style="font-size: 3rem;"></i>
                        <h5 style="font-weight: 700; color: var(--text-primary);">All caught up!</h5>
                        <p class="text-muted small">You have no new notifications.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
