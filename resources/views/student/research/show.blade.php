@extends('layouts.app')
@section('title', $paper->title)

@section('content')
<div class="mb-3 animate-in">
    <a href="{{ route('student.research.index') }}" class="btn btn-sm btn-ghost">
        <i class="bi bi-arrow-left me-1"></i> Back to Project Repository
    </a>
</div>

<div class="row g-4">
    <!-- Paper Details -->
    <div class="col-lg-8 animate-in">
        <div class="glass-card h-100">
            <div class="card-body">
                @if (session()->has('error'))
                    <div class="alert-glass error mb-4">
                        <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                    </div>
                @endif
                
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light); margin-bottom: 10px; display: inline-block;">
                        <i class="bi bi-folder2-open me-1"></i> {{ ucfirst($paper->paper_type ?? 'Project Report') }}
                    </span>
                </div>
                
                <h3 style="font-weight: 800; color: var(--text-primary); margin-bottom: 20px; line-height: 1.3;">
                    {{ $paper->title }}
                </h3>
                
                <p class="text-primary-light fw-bold mb-4" style="font-size: 1.1rem;">
                    <i class="bi bi-people-fill me-2"></i> {{ $paper->authors }}
                </p>
                
                <div class="d-flex flex-wrap gap-4 mb-4 text-secondary small">
                    <div><i class="bi bi-calendar3"></i> Submitted / Published: {{ $paper->publication_year }}</div>
                    <div><i class="bi bi-building"></i> Dept: {{ $paper->department ?? 'General' }}</div>
                    @if($paper->doi)
                        <div><i class="bi bi-link-45deg"></i> Ref / DOI: <a href="https://doi.org/{{ $paper->doi }}" target="_blank" class="text-primary">{{ $paper->doi }}</a></div>
                    @endif
                </div>

                <hr style="border-color: var(--border-subtle); margin: 25px 0;">
                
                <h5 style="font-weight: 700; color: var(--text-primary); margin-bottom: 15px;">Project Abstract & Executive Summary</h5>
                <div class="text-secondary" style="line-height: 1.7; font-size: 1.05rem; text-align: justify;">
                    {!! nl2br(e($paper->abstract)) !!}
                </div>
                
                @if($paper->keywords)
                    <div class="mt-4 pt-3">
                        <h6 style="font-weight: 700; color: var(--text-primary); margin-bottom: 10px;">Keywords & Tags</h6>
                        @foreach(explode(',', $paper->keywords) as $keyword)
                            <span class="badge bg-secondary me-1 mb-1" style="opacity: 0.7;">{{ trim($keyword) }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Actions Sidebar -->
    <div class="col-lg-4 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card mb-4">
            <div class="card-body text-center">
                <i class="bi bi-file-earmark-pdf-fill text-danger d-block mb-3" style="font-size: 4rem;"></i>
                <h5 style="font-weight: 700; color: var(--text-primary); margin-bottom: 20px;">Project Report PDF</h5>
                
                @if($paper->pdf_path)
                    <form method="POST" action="{{ route('student.research.download', $paper->id) }}">
                        @csrf
                        <div class="d-grid">
                            <button type="submit" class="btn-primary-glow text-start d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-download me-2"></i> Download Project PDF</span>
                                <i class="bi bi-cloud-arrow-down fs-5"></i>
                            </button>
                        </div>
                    </form>
                    <p class="text-muted small mt-3 mb-0">Downloaded {{ $paper->download_count }} times</p>
                @else
                    <div class="alert-glass warning mb-0">
                        <i class="bi bi-info-circle me-1"></i> Full text PDF report is not available for this project.
                    </div>
                @endif
            </div>
        </div>
        
        <div class="glass-card">
            <div class="card-body">
                <h6 style="font-weight: 700; color: var(--text-primary); margin-bottom: 15px;">
                    <i class="bi bi-quote text-primary me-1"></i> Citation / Reference (APA)
                </h6>
                <div class="p-3 rounded" style="background: var(--bg-input); border: 1px solid var(--border-subtle); position: relative;">
                    <p class="text-secondary small mb-0 font-monospace" id="citation-text">
                        {{ $paper->authors }} ({{ $paper->publication_year }}). <i>{{ $paper->title }}</i>. Gyankosh Project Repository. {{ $paper->doi ? 'https://doi.org/'.$paper->doi : '' }}
                    </p>
                    <button class="btn btn-sm btn-ghost position-absolute top-0 end-0 m-1" onclick="copyCitation()" title="Copy to clipboard">
                        <i class="bi bi-clipboard"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyCitation() {
    const text = document.getElementById('citation-text').innerText;
    navigator.clipboard.writeText(text).then(() => {
        alert('Citation copied to clipboard!');
    });
}
</script>
@endsection
