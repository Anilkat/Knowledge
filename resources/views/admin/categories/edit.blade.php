@extends('layouts.admin')

@section('page-title', 'Edit Category')

@section('content')
<div class="content-card" style="max-width: 600px;">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-4">
            <label class="form-label">Category Name *</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $category->name) }}">
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Color *</label>
            <div class="d-flex align-items-center gap-3">
                <input type="color" name="color" class="form-control" style="width: 100px; height: 40px;" value="{{ old('color', $category->color) }}" required>
                <code style="color: #e0e0e0;" id="colorCode">{{ $category->color }}</code>
            </div>
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Icon (optional)</label>
            <input type="text" name="icon" class="form-control" placeholder="e.g., book, star" value="{{ old('icon', $category->icon) }}">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Update Category
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
    document.querySelector('input[name="color"]').addEventListener('change', function() {
        document.getElementById('colorCode').textContent = this.value;
    });
</script>
@endsection
