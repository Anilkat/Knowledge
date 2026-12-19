@extends('layouts.app')

@section('page-title', 'Add Storage Location')

@section('content')
<div class="card p-4 mx-auto" style="max-width: 620px;">
    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
        <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(79, 70, 229, 0.1); color: #4f46e5; font-size: 20px;">
            <i class="bi bi-geo-alt-fill"></i>
        </div>
        <div>
            <h5 class="mb-0 fw-bold" style="color: #0f172a;">Add Storage Location</h5>
            <small class="text-secondary">Register shelf and rack positioning coordinates</small>
        </div>
    </div>
    
    <form action="{{ route('admin.location.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Shelf Identifier *</label>
            <input type="text" name="shelf" class="form-control" placeholder="e.g. Shelf A, Level 2" required value="{{ old('shelf') }}">
            @error('shelf') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Rack / Bay *</label>
            <input type="text" name="rack" class="form-control" placeholder="e.g. Rack 3" required value="{{ old('rack') }}">
            @error('rack') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Section (optional)</label>
            <input type="text" name="section" class="form-control" placeholder="e.g. Computer Science, Periodicals" value="{{ old('section') }}">
            @error('section') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex gap-2 justify-content-end pt-2 border-top">
            <a href="{{ route('admin.location.index') }}" class="btn btn-outline-secondary px-4 fw-semibold" style="border-radius: 10px;">Cancel</a>
            <button type="submit" class="btn btn-primary px-4 fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 10px;">
                <i class="bi bi-check-lg"></i> Create Location
            </button>
        </div>
    </form>
</div>
@endsection
