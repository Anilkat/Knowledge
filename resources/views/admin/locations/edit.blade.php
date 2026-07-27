@extends('layouts.app')

@section('page-title', 'Edit Storage Location')

@section('content')
<div class="content-card" style="max-width: 600px;">
    <h5 style="color: var(--primary); margin-bottom: 24px;">Edit Storage Location Details</h5>
    
    <form action="{{ route('admin.location.update', $location) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-4">
            <label class="form-label">Shelf *</label>
            <input type="text" name="shelf" class="form-control" placeholder="e.g. Shelf A" required value="{{ old('shelf', $location->shelf) }}">
            @error('shelf') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Rack *</label>
            <input type="text" name="rack" class="form-control" placeholder="e.g. Rack 3" required value="{{ old('rack', $location->rack) }}">
            @error('rack') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Section</label>
            <input type="text" name="section" class="form-control" placeholder="e.g. Computer Science" value="{{ old('section', $location->section) }}">
            @error('section') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-primary-glow" style="border: none; display: inline-flex; align-items: center; gap: 8px;">
                <i class="bi bi-check-lg"></i> Update Location
            </button>
            <a href="{{ route('admin.location.index') }}" class="btn-ghost" style="text-decoration: none; display: inline-flex; align-items: center;">Cancel</a>
        </div>
    </form>
</div>
@endsection
