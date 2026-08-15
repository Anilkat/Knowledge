@extends('layouts.app')
@section('title', 'Student Performance')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <h2 class="h4 mb-1" style="font-weight: 800; color: var(--text-primary);">
            <i class="bi bi-graph-up text-primary"></i> Student Performance & Analytics
        </h2>
        <p class="text-secondary mb-0">Analytics will be generated after sufficient course data is collected.</p>
    </div>
</div>

<div class="row g-4 animate-in">
    <div class="col-md-6">
        <div class="glass-card h-100 p-4 d-flex flex-column align-items-center justify-content-center text-center">
            <i class="bi bi-pie-chart text-secondary mb-3" style="font-size: 3rem;"></i>
            <h5 class="text-white">Grade Distribution</h5>
            <p class="text-secondary small">Visual charts for assignment grades will appear here once grading is completed.</p>
            <button class="btn btn-sm btn-outline-light mt-2" disabled>View Chart</button>
        </div>
    </div>
    <div class="col-md-6">
        <div class="glass-card h-100 p-4 d-flex flex-column align-items-center justify-content-center text-center">
            <i class="bi bi-bar-chart-line text-secondary mb-3" style="font-size: 3rem;"></i>
            <h5 class="text-white">Attendance Trends</h5>
            <p class="text-secondary small">Monitor class attendance rates over the semester.</p>
            <a href="{{ route('staff.students.attendance') }}" class="btn btn-sm btn-primary-glow mt-2">Go to Attendance</a>
        </div>
    </div>
</div>
@endsection
