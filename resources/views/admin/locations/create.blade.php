@extends('layouts.app')

@section('page-title', 'Add Storage Location')

@section('content')
<div class="content-card" style="max-width: 600px;">
    <h5 style="color: var(--primary); margin-bottom: 24px;">Add New Storage Location</h5>
    
    <form action="{{ route('admin.location.store') }}" method="POST">
        @csrf

        <div class="form-group mb-4">
            <label class="form-label">Shelf *</label>
            <input type="text" name="shelf" class="form-control" placeholder="e.g. Shelf A" required value="{{ old('shelf') }}">
            @error('shelf') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Rack *</label>
            <input type="text" name="rack" class="form-control" placeholder="e.g. Rack 3" required value="{{ old('rack') }}">
            @error('rack') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Section (optional)</label>
            <input type="text" name="section" class="form-control" placeholder="e.g. Computer Science" value="{{ old('section') }}">
            @error('section') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-primary-glow" style="border: none; display: inline-flex; align-items: center; gap: 8px;">
                <i class="bi bi-check-lg"></i> Create Location
            </button>
            <a href="{{ route('admin.location.index') }}" class="btn-ghost" style="text-decoration: none; display: inline-flex; align-items: center;">Cancel</a>
        </div>
    </form>
</div>
@endsection
