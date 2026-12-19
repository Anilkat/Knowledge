<div>
    @if (session()->has('message'))
        <div class="alert-glass success animate-in mb-4">
            <i class="bi bi-check-circle-fill"></i> {{ session('message') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert-glass error animate-in mb-4">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
        </div>
    @endif

    <div class="glass-card animate-in">
        <div class="card-body">
            <h5 style="font-weight: 800; color: var(--text-primary); margin-bottom: 24px;">
                <i class="bi bi-cloud-arrow-up text-primary me-2"></i> Submit Assignment
            </h5>

            @if($existingSubmission && $assignment->due_date && \Carbon\Carbon::parse($assignment->due_date)->isPast() && !$assignment->allow_late_submission && $existingSubmission->status != 'pending')
                <div class="alert alert-warning" style="background: rgba(245, 158, 11, 0.1); border-color: rgba(245, 158, 11, 0.2); color: #fbbf24;">
                    <i class="bi bi-lock-fill"></i> This assignment is closed for further submissions.
                </div>
            @endif
            
            <form wire:submit.prevent="submitAssignment">
                <div class="mb-3">
                    <label class="form-label text-secondary small">Text Submission</label>
                    <textarea class="form-control" wire:model="submissionText" rows="6" placeholder="Type your answer here..." style="background: var(--bg-input); border-color: var(--border-subtle); color: var(--text-primary);"></textarea>
                    @error('submissionText') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary small">Upload File Attachment</label>
                    <input type="file" class="form-control" wire:model="attachment" style="background: var(--bg-input); border-color: var(--border-subtle); color: var(--text-primary);">
                    <div wire:loading wire:target="attachment" class="mt-2 text-primary small"><i class="bi bi-hourglass-split"></i> Uploading...</div>
                    @error('attachment') <span class="text-danger small">{{ $message }}</span> @enderror
                    
                    @if($existingSubmission && $existingSubmission->file_path)
                        <div class="mt-2 text-muted small">
                            <i class="bi bi-paperclip"></i> Currently uploaded: <a href="{{ Storage::url($existingSubmission->file_path) }}" target="_blank" class="text-primary">View File</a>
                        </div>
                    @endif
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        @if($existingSubmission)
                            <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light);">Attempt {{ $existingSubmission->attempt_number }} / {{ $assignment->max_attempts }}</span>
                        @endif
                    </div>
                    <button type="submit" class="btn-primary-glow" wire:loading.attr="disabled" 
                        @if($existingSubmission && $assignment->due_date && \Carbon\Carbon::parse($assignment->due_date)->isPast() && !$assignment->allow_late_submission && $existingSubmission->status != 'pending') disabled @endif>
                        <i class="bi bi-send-check"></i> {{ $existingSubmission ? 'Update Submission' : 'Submit Assignment' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
