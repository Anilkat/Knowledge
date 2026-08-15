@extends('layouts.app')
@section('title', 'My Downloads')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card">
            <div class="card-body">
                <h4 style="font-weight: 800; color: var(--text-primary); margin: 0;">
                    <i class="bi bi-cloud-arrow-down text-primary me-2"></i> Download History
                </h4>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card h-100">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table-modern w-100">
                        <thead>
                            <tr>
                                <th>Resource / Paper Title</th>
                                <th>Type</th>
                                <th>Download Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($downloads as $download)
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; font-size: 0.9rem; color: var(--text-primary);">
                                            {{ $download->researchPaper->title ?? 'Deleted Resource' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light);">
                                            Research Paper
                                        </span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($download->download_date)->format('M d, Y h:i A') }}</td>
                                    <td>
                                        @if($download->researchPaper)
                                            <a href="{{ route('student.research.show', $download->researchPaper->id) }}" class="btn btn-sm btn-ghost px-2 py-1" style="font-size: 0.75rem;">
                                                <i class="bi bi-eye"></i> View Original
                                            </a>
                                        @else
                                            <span class="text-muted" style="font-size: 0.8rem;">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-cloud-slash mb-2 d-block" style="font-size: 2rem;"></i>
                                        You haven't downloaded any resources yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4 d-flex justify-content-center">
                    {{ $downloads->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
