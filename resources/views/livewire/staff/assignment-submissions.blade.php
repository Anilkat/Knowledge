<div>
    @if($isOpen)
    <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.7); backdrop-filter: blur(5px);">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content glass-card" style="border-color: rgba(99, 102, 241, 0.25);">
                <div class="modal-header border-bottom border-secondary p-4">
                    <h5 class="modal-title text-white">
                        <i class="bi bi-inbox text-primary me-2"></i> Submissions for: {{ $assignment->title }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="row g-0 h-100">
                        <!-- Submissions List Sidebar -->
                        <div class="col-md-4 border-end border-secondary" style="max-height: 60vh; overflow-y: auto;">
                            <div class="list-group list-group-flush">
                                @forelse($submissions as $sub)
                                <button type="button" 
                                    class="list-group-item list-group-item-action p-3 {{ $selectedSubmissionId == $sub->id ? 'active bg-primary' : 'bg-transparent text-white' }}"
                                    wire:click="selectSubmission({{ $sub->id }})" style="border-bottom: 1px solid var(--border-subtle);">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0">{{ $sub->student->name }}</h6>
                                        <span class="badge {{ $sub->status == 'graded' ? 'bg-success' : 'bg-warning' }} rounded-pill">
                                            {{ ucfirst($sub->status) }}
                                        </span>
                                    </div>
                                    <small class="{{ $selectedSubmissionId == $sub->id ? 'text-light' : 'text-secondary' }}">
                                        Submitted: {{ $sub->submitted_at->format('M d, Y') }}
                                    </small>
                                </button>
                                @empty
                                <div class="p-4 text-center text-secondary">
                                    No submissions yet.
                                </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Grading Panel -->
                        <div class="col-md-8 p-4">
                            @if($selectedSubmissionId)
                                @php 
                                    $currentSub = $submissions->where('id', $selectedSubmissionId)->first();
                                @endphp
                                
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h5 class="text-white mb-0">{{ $currentSub->student->name }}'s Submission</h5>
                                    @if($currentSub->file_path)
                                    <a href="{{ asset('storage/' . $currentSub->file_path) }}" target="_blank" class="btn btn-sm btn-outline-light">
                                        <i class="bi bi-download"></i> Download Attached File
                                    </a>
                                    @endif
                                </div>

                                <div class="p-3 mb-4 rounded" style="background: rgba(0,0,0,0.2); border: 1px solid var(--border-subtle);">
                                    <h6 class="text-secondary mb-2">Submission Text / Notes:</h6>
                                    <p class="text-white mb-0">{{ $currentSub->submission_text ?? 'No text provided.' }}</p>
                                </div>

                                @if(session()->has('message'))
                                    <div class="alert alert-success py-2">{{ session('message') }}</div>
                                @endif

                                <form wire:submit.prevent="saveGrade">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label text-secondary">Marks Obtained (Out of {{ $assignment->total_marks }})</label>
                                            <input type="number" step="0.5" wire:model="marks_obtained" class="form-control" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;" required>
                                            @error('marks_obtained') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label text-secondary">Feedback</label>
                                        <textarea wire:model="feedback" class="form-control" rows="4" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;" placeholder="Provide feedback to the student..."></textarea>
                                        @error('feedback') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <button type="submit" class="btn btn-primary-glow w-100">
                                        <i class="bi bi-check-circle"></i> Save Grade & Feedback
                                    </button>
                                </form>
                            @else
                                <div class="h-100 d-flex flex-column align-items-center justify-content-center text-secondary">
                                    <i class="bi bi-arrow-left-circle" style="font-size: 3rem;"></i>
                                    <p class="mt-3">Select a submission from the list to view and grade.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
