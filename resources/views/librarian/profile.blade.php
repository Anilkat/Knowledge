@extends('layouts.app')
@section('title', 'Librarian Profile — ' . $user->name)

@section('content')
<style>
    .librarian-card {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: 20px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.03);
    }
    .profile-avatar-wrap {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #4f46e5, #06d6a0);
        padding: 3px;
        margin: 0 auto 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 24px rgba(79, 70, 229, 0.2);
    }
    .profile-avatar-inner {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: #ffffff;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .profile-avatar-inner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .profile-avatar-inner i {
        font-size: 3.8rem;
        color: #94a3b8;
    }
    .info-tile {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
    }
</style>

<div class="row mb-3 animate-in">
    <div class="col-12 d-flex align-items-center justify-content-between">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-person-badge-fill text-primary me-2"></i>Librarian Profile
            </h4>
            <p class="text-secondary small mb-0">Manage your personal credentials, digital library pass, and staff account security.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary border rounded-pill px-3 py-1 font-monospace" style="font-size: 0.8rem;">
            <i class="bi bi-shield-check me-1"></i>Library Staff
        </span>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success border-0 rounded-3 mb-4 d-flex align-items-center gap-2" style="background: rgba(16, 185, 129, 0.1); color: #059669;">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger border-0 rounded-3 mb-4" style="background: rgba(239, 68, 68, 0.1); color: #dc2626;">
        <strong class="d-block mb-1 small"><i class="bi bi-exclamation-triangle-fill me-1"></i>Please correct the following errors:</strong>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4 animate-in">
    <!-- Left Column: Profile Card & Summary -->
    <div class="col-lg-4">
        <div class="librarian-card p-4 text-center mb-4">
            <div class="profile-avatar-wrap">
                <div class="profile-avatar-inner">
                    @if($user->photo)
                        <img src="{{ Storage::url($user->photo) }}" alt="{{ $user->name }}">
                    @else
                        <i class="bi bi-person-fill"></i>
                    @endif
                </div>
            </div>

            <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
            <div class="mb-2">
                <span class="badge bg-primary text-white rounded-pill px-3 py-1 font-monospace" style="font-size: 0.76rem;">
                    <i class="bi bi-shield-lock me-1"></i>Librarian
                </span>
            </div>
            <p class="text-muted font-monospace small mb-3">
                <i class="bi bi-credit-card-2-front me-1"></i>Staff ID: {{ $user->formatted_member_id }}
            </p>

            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 w-100 d-flex align-items-center justify-content-center gap-2 mb-3" data-bs-toggle="modal" data-bs-target="#libraryCardModal">
                <i class="bi bi-qr-code"></i> View Digital Staff Pass
            </button>

            <hr class="my-3" style="border-color: var(--border-subtle);">

            <div class="text-start small d-flex flex-column gap-2">
                <div class="d-flex justify-content-between">
                    <span class="text-secondary"><i class="bi bi-envelope me-1 text-primary"></i>Email:</span>
                    <strong class="text-dark">{{ $user->email }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-secondary"><i class="bi bi-telephone me-1 text-primary"></i>Phone:</span>
                    <strong class="text-dark">{{ $user->phone ?: 'Not provided' }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-secondary"><i class="bi bi-check-circle me-1 text-success"></i>Status:</span>
                    <span class="badge bg-success-subtle text-success">Active &amp; Approved</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-secondary"><i class="bi bi-calendar3 me-1 text-primary"></i>Joined:</span>
                    <strong class="text-dark">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</strong>
                </div>
            </div>
        </div>

        <!-- Library Management Stats -->
        <div class="librarian-card p-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-activity text-primary me-2"></i>Library Operations</h6>
            <div class="row g-2">
                <div class="col-6">
                    <div class="info-tile text-center">
                        <div class="h5 fw-bold text-primary mb-0">{{ $stats['total_books'] }}</div>
                        <small class="text-muted" style="font-size: 0.72rem;">Catalog Books</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="info-tile text-center">
                        <div class="h5 fw-bold text-success mb-0">{{ $stats['total_projects'] }}</div>
                        <small class="text-muted" style="font-size: 0.72rem;">Projects</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Edit Profile & Password -->
    <div class="col-lg-8">
        <!-- Edit Profile Form -->
        <div class="librarian-card p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3">
                <i class="bi bi-pencil-square text-primary me-2"></i>Edit Profile Information
            </h5>

            <form action="{{ route('librarian.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-bold text-secondary">Upload Profile Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*" style="background: #f8fafc; border-color: #cbd5e1; border-radius: 10px;">
                        <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                            Supports JPG, PNG, WEBP (Max 2MB). Leave empty to keep your existing photo.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required style="background: #f8fafc; border-color: #cbd5e1; border-radius: 10px;">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Email Address</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" disabled style="background: #f1f5f9; border-color: #cbd5e1; border-radius: 10px; color: #64748b;">
                        <small class="text-muted" style="font-size: 0.7rem;">Primary email cannot be changed online.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="+977 98XXXXXXXX" style="background: #f8fafc; border-color: #cbd5e1; border-radius: 10px;">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Staff Member ID</label>
                        <input type="text" class="form-control font-monospace" value="{{ $user->formatted_member_id }}" disabled style="background: #f1f5f9; border-color: #cbd5e1; border-radius: 10px; color: #64748b;">
                    </div>

                    <div class="col-12 mt-4 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary-glow px-4 rounded-pill">
                            <i class="bi bi-save me-1"></i> Save Profile Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Update Password Form -->
        <div class="librarian-card p-4">
            <h5 class="fw-bold text-dark mb-3">
                <i class="bi bi-key-fill text-warning me-2"></i>Security &amp; Change Password
            </h5>

            <form action="{{ route('librarian.profile.password') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Current Password <span class="text-danger">*</span></label>
                        <input type="password" name="current_password" class="form-control" required style="background: #f8fafc; border-color: #cbd5e1; border-radius: 10px;">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">New Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required style="background: #f8fafc; border-color: #cbd5e1; border-radius: 10px;">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Confirm New Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" required style="background: #f8fafc; border-color: #cbd5e1; border-radius: 10px;">
                    </div>

                    <div class="col-12 mt-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-outline-primary px-4 rounded-pill">
                            <i class="bi bi-lock me-1"></i> Update Password
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Digital Pass Modal -->
<x-digital-library-card :user="$user" />
@endsection
