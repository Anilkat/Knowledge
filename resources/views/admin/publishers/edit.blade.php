@extends('layouts.app')

@section('page-title', 'Edit Publisher')

@section('content')
<div class="card p-4 mx-auto" style="max-width: 620px;">
    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
        <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(79, 70, 229, 0.1); color: #4f46e5; font-size: 20px;">
            <i class="bi bi-pencil-square"></i>
        </div>
        <div>
            <h5 class="mb-0 fw-bold" style="color: #0f172a;">Edit Publisher: {{ $publisher->name }}</h5>
            <small class="text-secondary">Update publishing house contact details</small>
        </div>
    </div>
    
    <form action="{{ route('admin.publisher.update', $publisher) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Publisher Name *</label>
            <input type="text" name="name" class="form-control" placeholder="e.g. O'Reilly Media" required value="{{ old('name', $publisher->name) }}">
            @error('name') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Address</label>
            <input type="text" name="address" class="form-control" placeholder="e.g. 1005 Gravenstein Highway North, Sebastopol, CA" value="{{ old('address', $publisher->address) }}">
            @error('address') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Contact Email</label>
            <input type="email" name="contact_email" class="form-control" placeholder="e.g. contact@oreilly.com" value="{{ old('contact_email', $publisher->contact_email) }}">
            @error('contact_email') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex gap-2 justify-content-end pt-2 border-top">
            <a href="{{ route('admin.publisher.index') }}" class="btn btn-outline-secondary px-4 fw-semibold" style="border-radius: 10px;">Cancel</a>
            <button type="submit" class="btn btn-primary px-4 fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 10px;">
                <i class="bi bi-check-lg"></i> Update Publisher
            </button>
        </div>
    </form>
</div>
@endsection
