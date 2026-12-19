<div>
    @if (session()->has('message'))
        <div class="alert alert-success animate-in mb-4 d-flex align-items-center gap-2" style="border-radius: 10px;">
            <i class="bi bi-check-circle-fill"></i> {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger animate-in mb-4 d-flex align-items-center gap-2" style="border-radius: 10px;">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
        </div>
    @endif

    <!-- Librarian / Admin Management Bar -->
    @if($isLibrarian ?? false)
        <div class="glass-card p-3 mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background: rgba(37, 99, 235, 0.05); border: 1px solid rgba(37, 99, 235, 0.2); border-radius: 14px;">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary text-white rounded-pill px-3 py-1 font-monospace" style="font-size: 0.78rem;">
                    <i class="bi bi-shield-check me-1"></i> Librarian Mode
                </span>
                <span class="small fw-semibold text-dark">Viewing & Managing Student Profile</span>
            </div>
            <div class="d-flex align-items-center gap-2 flex-grow-1 justify-content-md-end" style="min-width: 280px; max-width: 500px;">
                <label class="small fw-bold text-secondary mb-0 text-nowrap"><i class="bi bi-person-lines-fill text-primary me-1"></i>Select Student:</label>
                <select wire:model.live="selectedStudentId" class="form-select form-select-sm" style="background: #ffffff; border: 1px solid #cbd5e1; font-weight: 500; border-radius: 8px;">
                    @foreach($allStudents as $st)
                        <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->student_id }} - {{ $st->department }})</option>
                    @endforeach
                </select>
            </div>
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
                        @elseif($user && $user->photo)
                            <img src="{{ Storage::url($user->photo) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="bi bi-person-fill" style="font-size: 4.5rem; color: #94a3b8;"></i>
                        @endif
                    </div>
                    
                    <h4 style="font-weight: 700; color: var(--text-primary); margin-bottom: 4px;">{{ $user->name ?? ($student->name ?? 'Student') }}</h4>
                    <p class="text-secondary mb-2 small font-monospace">{{ $student->student_id ?? ($user->formatted_member_id ?? '') }}</p>
                    <span class="badge mb-3 text-wrap" style="background: rgba(37, 99, 235, 0.1); color: #2563eb; font-weight: 700; padding: 6px 14px; border-radius: 20px; line-height: 1.4; display: inline-block; max-width: 90%;">{{ $enrolledProgramModel?->name ?? ($student->department ?: ($department ?: 'Academic Program')) }}</span>
                    
                    @if($user)
                    <div class="mb-3">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 w-100 d-flex align-items-center justify-content-center gap-2" data-bs-toggle="modal" data-bs-target="#libraryCardModal">
                            <i class="bi bi-qr-code"></i> View Digital Library Pass
                        </button>
                    </div>
                    @endif

                    <hr class="my-3" style="border-color: var(--border-subtle);">
                    
                    <div class="text-start">
                        <p class="mb-2" style="font-size: 0.85rem;"><i class="bi bi-envelope text-primary me-2"></i> {{ $email ?: ($user->email ?? 'Not provided') }}</p>
                        <p class="mb-2" style="font-size: 0.85rem;"><i class="bi bi-telephone text-primary me-2"></i> {{ $phone ?: 'Not provided' }}</p>
                        <p class="mb-2" style="font-size: 0.85rem;"><i class="bi bi-mortarboard text-primary me-2"></i> {{ $enrolledProgramModel?->name ?? ($student->department ?: ($department ?: 'Program not set')) }}</p>
                        <p class="mb-2" style="font-size: 0.85rem;"><i class="bi bi-building text-primary me-2"></i> {{ $student && $student->semester ? $student->semester . (str_contains(strtolower($student->semester), 'sem') ? '' : ' Semester') : 'Semester N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Digital Library ID Card Modal -->
        @if($user)
            <x-digital-library-card :user="$user" />
        @endif

        <!-- Edit Profile Form -->
        <div class="col-lg-8 animate-in" style="animation-delay: 0.1s;">
            <div class="glass-card">
                <div class="card-body">
                    <h5 style="font-weight: 700; margin-bottom: 24px; color: var(--text-primary);">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Edit Student Profile Information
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

                            <div class="col-md-6">
                                <label class="form-label text-secondary small">Semester</label>
                                <select class="form-select" wire:model="semester" style="background: var(--bg-input); border-color: var(--border-subtle); color: var(--text-primary);">
                                    <option value="" style="background: #1e293b; color: #f8fafc;">-- Select Semester --</option>
                                    @foreach($semesters as $sem)
                                        <option value="{{ $sem }}" style="background: #1e293b; color: #f8fafc;">{{ $sem }}</option>
                                    @endforeach
                                </select>
                                @error('semester') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label text-secondary small mb-0">Academic Program / Department</label>
                                    @if(($isCivil ?? false) && !($isLibrarian ?? false))
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.72rem;">
                                            <i class="bi bi-shield-lock-fill me-1"></i>Enrolled: Civil Engineering Only
                                        </span>
                                    @endif
                                </div>
                                <select class="form-select" wire:model="department" style="background: var(--bg-input); border-color: var(--border-subtle); color: var(--text-primary);">
                                    <option value="" style="background: #1e293b; color: #f8fafc;">-- Select Academic Program --</option>
                                    @foreach($dbPrograms as $prog)
                                        @if(!($isCivil && !str_contains(strtolower($prog->name), 'civil') && !$isLibrarian))
                                            <option value="{{ $prog->name }}" style="background: #1e293b; color: #f8fafc;">
                                                {{ $prog->name }} ({{ $prog->department?->name ?? 'Engineering' }})
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                @if(($isCivil ?? false) && !($isLibrarian ?? false))
                                    <div class="form-text text-muted small mt-1" style="font-size: 0.74rem;">
                                        <i class="bi bi-info-circle me-1 text-primary"></i> As an enrolled student in Civil Engineering, your access is restricted strictly to the Civil Engineering program.
                                    </div>
                                @endif
                                @error('department') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label text-secondary small">Address</label>
                                <textarea class="form-control" wire:model="address" rows="3" style="background: var(--bg-input); border-color: var(--border-subtle); color: var(--text-primary);"></textarea>
                                @error('address') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold" style="border-radius: 10px;">
                                <i class="bi bi-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
