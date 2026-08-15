@extends('layouts.app')
@section('title', 'Attendance Tracker')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <h2 class="h4 mb-1" style="font-weight: 800; color: var(--text-primary);">
            <i class="bi bi-calendar-check text-primary"></i> Attendance Tracker
        </h2>
        <p class="text-secondary mb-0">Record and monitor student attendance for your courses.</p>
    </div>
</div>

<div class="row animate-in">
    <div class="col-12">
        @livewire('staff.attendance-tracker')
    </div>
</div>
@endsection
