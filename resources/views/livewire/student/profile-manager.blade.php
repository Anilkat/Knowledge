<div>
    @if (session()->has('message'))
        <div class="alert-glass success animate-in mb-4">
            <i class="bi bi-check-circle-fill"></i> {{ session('message') }}
        </div>
    @endif

    <div class="row g-4">
        <!-- Profile Card -->
        <div class="col-lg-4 animate-in">
            <div class="glass-card">
                <div class="card-body text-center">
                    <div style="width: 130px; height: 130px; border-radius: 50%; background: var(--bg-glass); border: 3px solid #2563eb; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; overflow: hidden; box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);">
                        @if ($newPhoto)
                            <img src="{{ $newPhoto->temporaryUrl() }}" alt="Profile Preview" style="width: 100%; height: 100%; object-fit: cover;">
                        @elseif($student && $student->photo)
                            <img src="{{ Storage::url($student->photo) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="bi bi-person-fill" style="font-size: 4.5rem; color: #94a3b8;"></i>
                        @endif
                    </div>
                    
                    <h4 style="font-weight: 700; color: var(--text-primary); margin-bottom: 4px;">{{ $user->name }}</h4>
                    <p class="text-secondary mb-2 small font-monospace">{{ $user->formatted_member_id }}</p>
                    <span class="badge mb-3" style="background: rgba(37, 99, 235, 0.1); color: #2563eb; font-weight: 700; padding: 6px 14px; border-radius: 20px;">{{ $student->department ?? 'Academic Program' }}</span>
                    
                    <div class="mb-3">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 w-100 d-flex align-items-center justify-content-center gap-2" data-bs-toggle="modal" data-bs-target="#libraryCardModal">
                            <i class="bi bi-qr-code"></i> View Digital Library Pass
                        </button>
                    </div>

                    <hr class="my-3" style="border-color: var(--border-subtle);">
                    
                    <div class="text-start">
                        <p class="mb-2" style="font-size: 0.85rem;"><i class="bi bi-envelope text-primary me-2"></i> {{ $user->email }}</p>
                        <p class="mb-2" style="font-size: 0.85rem;"><i class="bi bi-telephone text-primary me-2"></i> {{ $phone ?: 'Not provided' }}</p>
                        <p class="mb-2" style="font-size: 0.85rem;"><i class="bi bi-building text-primary me-2"></i> Semester {{ $student->semester ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Digital Library ID Card Modal -->
        <x-digital-library-card :user="$user" />

        <!-- Edit Profile Form -->
        <div class="col-lg-8 animate-in" style="animation-delay: 0.1s;">
            <div class="glass-card">
                <div class="card-body">
                    <h5 style="font-weight: 700; margin-bottom: 24px; color: var(--text-primary);">
                        <i class="bi bi-pencil-square text-accent me-2"></i> Edit Profile Information
                    </h5>
                    
                    <form wire:submit.prevent="updateProfile">
                        <div class="row g-3">
                            <div class="col-12 mb-3">
                                <label class="form-label text-secondary small fw-bold">Upload Profile Photo</label>
                                <input type="file" class="form-control" wire:model="newPhoto" accept="image/*" style="background: var(--bg-input); border-color: var(--border-subtle); color: var(--text-primary);">
                                @error('newPhoto') <span class="text-danger small">{{ $message }}</span> @enderror
                                <div wire:loading wire:target="newPhoto" class="text-primary small mt-1">
                                    <i class="bi bi-arrow-repeat spin me-1"></i> Uploading photo preview...
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-secondary small">Full Name</label>
                                <input type="text" class="form-control" wire:model="name" style="background: var(--bg-input); border-color: var(--border-subtle); color: var(--text-primary);">
                                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label text-secondary small">Email Address</label>
                                <input type="email" class="form-control" value="{{ $email }}" disabled style="background: var(--bg-input); border-color: var(--border-subtle); color: var(--text-muted); opacity: 0.7;">
                                <small class="text-muted" style="font-size: 0.7rem;">Email cannot be changed online.</small>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label text-secondary small">Phone Number</label>
                                <input type="text" class="form-control" wire:model="phone" style="background: var(--bg-input); border-color: var(--border-subtle); color: var(--text-primary);">
                                @error('phone') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label text-secondary small">Address</label>
                                <textarea class="form-control" wire:model="address" rows="3" style="background: var(--bg-input); border-color: var(--border-subtle); color: var(--text-primary);"></textarea>
                                @error('address') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div class="mt-4 text-end">
                            <button type="submit" class="btn-primary-glow">
                                <i class="bi bi-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
