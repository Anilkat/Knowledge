@extends('layouts.app')

@section('page-title', 'Edit Category')

@section('content')
<div class="card p-4 mx-auto" style="max-width: 620px;">
    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
        <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(79, 70, 229, 0.1); color: #4f46e5; font-size: 20px;">
            <i class="bi bi-pencil-square"></i>
        </div>
        <div>
            <h5 class="mb-0 fw-bold" style="color: #0f172a;">Edit Category: {{ $category->name }}</h5>
            <small class="text-secondary">Modify catalog grouping and color details</small>
        </div>
    </div>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Category Name *</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $category->name) }}">
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Accent Color *</label>
            <div class="d-flex align-items-center gap-3">
                <input type="color" name="color" class="form-control form-control-color" style="width: 80px; height: 42px; border-radius: 10px; cursor: pointer;" value="{{ old('color', $category->color) }}" required>
                <code style="color: #4f46e5; background: #eef2ff; padding: 6px 12px; border-radius: 8px; font-weight: 700;" id="colorCode">{{ $category->color }}</code>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Bootstrap Icon (optional)</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-bookmark-star"></i></span>
                <input type="text" name="icon" class="form-control" placeholder="e.g. cpu, book, star" value="{{ old('icon', $category->icon) }}">
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end pt-2 border-top">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary px-4 fw-semibold" style="border-radius: 10px;">Cancel</a>
            <button type="submit" class="btn btn-primary px-4 fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 10px;">
                <i class="bi bi-check-lg"></i> Update Category
            </button>
        </div>
    </form>
</div>

<script>
    document.querySelector('input[name="color"]').addEventListener('input', function() {
        document.getElementById('colorCode').textContent = this.value;
    });
</script>
@endsection
