@extends('layouts.app')

@section('page-title', 'Edit Author')

@section('content')
<div class="content-card" style="max-width: 600px;">
    <h5 style="color: var(--primary); margin-bottom: 24px;">Edit Author Details</h5>
    
    <form action="{{ route('admin.author.update', $author) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-4">
            <label class="form-label">Author Name *</label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Stephen Hawking" required value="{{ old('name', $author->name) }}">
            @error('name') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Biography</label>
            <textarea name="biography" class="form-control" placeholder="Brief biography of the author..." rows="4">{{ old('biography', $author->biography) }}</textarea>
            @error('biography') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-primary-glow" style="border: none; display: inline-flex; align-items: center; gap: 8px;">
                <i class="bi bi-check-lg"></i> Update Author
            </button>
            <a href="{{ route('admin.author.index') }}" class="btn-ghost" style="text-decoration: none; display: inline-flex; align-items: center;">Cancel</a>
        </div>
    </form>
</div>
@endsection
