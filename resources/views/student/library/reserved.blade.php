@extends('layouts.app')
@section('title', 'My Reserved Books')

@section('content')
<div class="row">
    <div class="col-12 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <h4 style="font-weight: 800; color: var(--text-primary); margin-bottom: 24px;">
                    <i class="bi bi-bookmark text-primary me-2"></i> Reserved Books Queue
                </h4>
                
                <div class="table-responsive">
                    <table class="table-modern w-100">
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Reserved On</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservations as $reserve)
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; font-size: 0.9rem; color: var(--text-primary);">
                                            {{ $reserve->book->title ?? 'Deleted Book' }}
                                        </div>
                                        <small class="text-muted" style="font-size: 0.75rem;">by {{ $reserve->book->author->name ?? 'Unknown' }}</small>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($reserve->reservation_date)->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge-status badge-{{ $reserve->status }}">{{ $reserve->status }}</span>
                                    </td>
                                    <td>
                                        @if($reserve->status === 'pending')
                                            <form method="POST" action="{{ route('circulation.cancel-reservation') }}" style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="reservation_id" value="{{ $reserve->id }}">
                                                <button type="submit" class="btn btn-sm btn-ghost px-2 py-1 text-danger" style="font-size: 0.75rem;">
                                                    <i class="bi bi-x-circle"></i> Cancel
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted" style="font-size: 0.8rem;">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-bookmark-dash mb-2 d-block" style="font-size: 2rem;"></i>
                                        You have no active reservations.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
