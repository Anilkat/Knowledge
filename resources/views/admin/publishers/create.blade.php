@extends('layouts.app')

@section('page-title', 'Add Publisher')

@section('content')
<div class="content-card" style="max-width: 600px;">
    <h5 style="color: var(--primary); margin-bottom: 24px;">Add New Publisher</h5>
    
    <form action="{{ route('admin.publisher.store') }}" method="POST">
        @csrf

        <div class="form-group mb-4">
            <label class="form-label">Publisher Name *</label>
            <input type="text" name="name" class="form-control" placeholder="e.g. O'Reilly Media" required value="{{ old('name') }}">
            @error('name') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" placeholder="e.g. 1005 Gravenstein Highway North, Sebastopol, CA" value="{{ old('address') }}">
            @error('address') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Contact Email</label>
            <input type="email" name="contact_email" class="form-control" placeholder="e.g. contact@oreilly.com" value="{{ old('contact_email') }}">
            @error('contact_email') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-primary-glow" style="border: none; display: inline-flex; align-items: center; gap: 8px;">
                <i class="bi bi-check-lg"></i> Create Publisher
            </button>
            <a href="{{ route('admin.publisher.index') }}" class="btn-ghost" style="text-decoration: none; display: inline-flex; align-items: center;">Cancel</a>
        </div>
    </form>
</div>
@endsection
