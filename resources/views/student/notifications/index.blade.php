@extends('layouts.app')
@section('title', 'Notifications')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h4 style="font-weight: 800; color: var(--text-primary); margin: 0;">
                    <i class="bi bi-bell text-primary me-2"></i> Notifications
                </h4>
                @if($notifications->count() > 0)
                    <form action="{{ route('notifications.clear') }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to clear all notifications?');">
                        @csrf
                        <input type="hidden" name="delete" value="1">
                        <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem; padding: 6px 14px;">
                            <i class="bi bi-trash3"></i> Clear All Notifications
                        </button>
                    </form>
                @endif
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
                                    <div class="d-flex align-items-center gap-2">
                                        <h6 class="mb-1 text-primary">{{ $notification->data['title'] ?? 'Notification' }}</h6>
                                        @if(is_null($notification->read_at))
                                            <span class="badge bg-primary-subtle text-primary rounded-pill" style="font-size: 0.65rem;">New</span>
                                        @endif
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                        <form action="{{ route('notifications.clear.single', $notification->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="delete" value="1">
                                            <button type="submit" class="btn btn-sm btn-link text-muted p-0 text-decoration-none" title="Clear notification" style="opacity: 0.5; transition: all 0.2s;" onmouseover="this.style.opacity=1;this.style.color='#ef4444'" onmouseout="this.style.opacity=0.5;this.style.color=''">
                                                <i class="bi bi-trash3" style="font-size: 0.82rem;"></i>
                                            </button>
                                        </form>
                                    </div>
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
