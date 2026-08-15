@extends('layouts.app')

@section('page-title', 'Transaction Detail #' . $transaction->id)

@section('extra-css')
<style>
    .animate-fade-in {
        animation: fadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .detail-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 28px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
    }
    .json-code-block {
        background: var(--bg-input);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-sm);
        padding: 16px;
        font-family: monospace;
        font-size: 0.86rem;
        color: var(--primary-light);
        white-space: pre-wrap;
    }
</style>
@endsection

@section('content')
<div class="animate-fade-in">
    <div class="mb-4">
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Transactions
        </a>
    </div>

    <div class="detail-card">
        <div class="d-flex align-items-center justify-content-between mb-4 pb-3" style="border-bottom: 1px solid var(--border-subtle);">
            <div>
                <h3 class="m-0 fw-bold" style="color:var(--text-primary);">Transaction Log #{{ $transaction->id }}</h3>
                <span class="text-muted small">Logged on {{ $transaction->created_at->format('F d, Y — h:i:s A') }}</span>
            </div>
            <span class="badge" style="background:rgba(99,102,241,0.2);color:var(--primary-light);font-size:0.9rem;padding:8px 16px;border-radius:20px;">
                <i class="bi bi-terminal me-1"></i> {{ $transaction->action }}
            </span>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div style="font-size:0.75rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:4px;">Operator / User</div>
                <div class="fw-bold" style="color:var(--text-primary);">{{ $transaction->user->name ?? 'System Process' }}</div>
                <div class="text-muted small">{{ $transaction->user->email ?? 'N/A' }}</div>
            </div>
            <div class="col-md-4">
                <div style="font-size:0.75rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:4px;">Target Entity</div>
                <div class="fw-bold" style="color:var(--text-primary);">
                    {{ $transaction->model_type ? class_basename($transaction->model_type) : 'General System' }}
                </div>
                <div class="text-muted small">ID: #{{ $transaction->model_id ?? 'N/A' }}</div>
            </div>
            <div class="col-md-4">
                <div style="font-size:0.75rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:4px;">Network Info</div>
                <div class="fw-bold" style="color:var(--text-primary);font-family:monospace;">{{ $transaction->ip_address ?? '127.0.0.1' }}</div>
                <div class="text-muted small text-truncate" title="{{ $transaction->user_agent }}">{{ $transaction->user_agent ?? 'Unknown' }}</div>
            </div>
        </div>

        <div>
            <div style="font-size:0.75rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;">Changes / Payload</div>
            <div class="json-code-block">{{ $transaction->changes ? json_encode($transaction->changes, JSON_PRETTY_PRINT) : 'No payload parameters recorded.' }}</div>
        </div>
    </div>
</div>
@endsection
