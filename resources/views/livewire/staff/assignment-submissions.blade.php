<div>
    @if($isOpen)
    <div class="modal fade show d-block" tabindex="-1" style="background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(6px); z-index: 1055;">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 1100px;">
            <div class="modal-content border-0 shadow-lg" style="background: #ffffff; border-radius: 16px; overflow: hidden;">
                
                <!-- Modal Header -->
                <div class="modal-header px-4 py-3 border-bottom" style="background: #f8fafc; border-color: #e2e8f0 !important;">
                    <div class="d-flex flex-column gap-1 flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="modal-title mb-0 fw-bold d-flex align-items-center gap-2" style="color: #0f172a; font-size: 1.15rem;">
                                <i class="bi bi-file-earmark-text-fill text-primary"></i>
                                <span>{{ $assignment->title }}</span>
                            </h5>
                            <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                        </div>
                        
                        <!-- Metadata Badges -->
                        <div class="d-flex align-items-center gap-2 flex-wrap mt-1">
                            @if($assignment->course)
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5 rounded-pill" style="font-size: 0.75rem;">
                                <i class="bi bi-book-fill me-1"></i>{{ $assignment->course->code }} - {{ $assignment->course->name }}
                            </span>
                            @endif
                            @if($assignment->program)
                            <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle px-2 py-0.5 rounded-pill" style="font-size: 0.75rem;">
                                <i class="bi bi-mortarboard me-1"></i>{{ $assignment->program->name }}
                            </span>
                            @endif
                            @if($assignment->semester)
                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-0.5 rounded-pill" style="font-size: 0.75rem;">
                                <i class="bi bi-calendar3 me-1"></i>{{ $assignment->semester->name }}
                            </span>
                            @endif
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-0.5 rounded-pill" style="font-size: 0.75rem;">
                                <i class="bi bi-award me-1"></i>Pass: {{ (int)($assignment->passing_marks ?? 40) }} / {{ (int)($assignment->total_marks ?? 100) }}
                            </span>
                            @if($assignment->due_date)
                            <span class="badge {{ \Carbon\Carbon::parse($assignment->due_date)->isPast() ? 'bg-danger-subtle text-danger border-danger-subtle' : 'bg-success-subtle text-success border-success-subtle' }} border px-2 py-0.5 rounded-pill" style="font-size: 0.75rem;">
                                <i class="bi bi-clock me-1"></i>Due: {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y h:i A') }}
                            </span>
                            @endif
                            <span class="badge bg-light text-dark border px-2 py-0.5 rounded-pill" style="font-size: 0.75rem;">
                                <i class="bi bi-people-fill text-primary me-1"></i>{{ $submissions->count() }} {{ $submissions->count() === 1 ? 'Submission' : 'Submissions' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Tab Navigation -->
                <div class="px-4 border-bottom bg-white d-flex align-items-center justify-content-between" style="border-color: #e2e8f0 !important;">
                    <ul class="nav nav-tabs border-0 gap-2 mb-0" style="margin-bottom: -1px;">
                        <li class="nav-item">
                            <button type="button" 
                                    class="nav-link py-2.5 px-3 fw-semibold d-inline-flex align-items-center gap-2 {{ $activeTab === 'submissions' ? 'active text-primary border-bottom border-primary border-2' : 'text-secondary' }}"
                                    style="border-top: 0; border-left: 0; border-right: 0; background: transparent; font-size: 0.9rem;"
                                    wire:click="setTab('submissions')">
                                <i class="bi bi-inbox-fill"></i>
                                <span>Student Submissions</span>
                                <span class="badge rounded-pill {{ $activeTab === 'submissions' ? 'bg-primary text-white' : 'bg-secondary-subtle text-secondary' }}" style="font-size: 0.72rem;">
                                    {{ $submissions->count() }}
                                </span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" 
                                    class="nav-link py-2.5 px-3 fw-semibold d-inline-flex align-items-center gap-2 {{ $activeTab === 'details' ? 'active text-primary border-bottom border-primary border-2' : 'text-secondary' }}"
                                    style="border-top: 0; border-left: 0; border-right: 0; background: transparent; font-size: 0.9rem;"
                                    wire:click="setTab('details')">
                                <i class="bi bi-file-text-fill"></i>
                                <span>Assignment Details & Questions</span>
                            </button>
                        </li>
                    </ul>
                    
                    @if($assignment->attachment_path)
                    <a href="{{ asset('storage/' . $assignment->attachment_path) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill py-1 px-3 d-inline-flex align-items-center gap-1.5" style="font-size: 0.8rem;">
                        <i class="bi bi-paperclip"></i>
                        <span>Problem Sheet / Attachment</span>
                    </a>
                    @endif
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-0" style="min-height: 480px; max-height: 72vh; overflow-y: auto;">
                    
                    @if($activeTab === 'submissions')
                    <!-- SUBMISSIONS & GRADING TAB -->
                    <div class="row g-0 h-100">
                        <!-- Submissions List Sidebar -->
                        <div class="col-md-4 border-end bg-light-subtle d-flex flex-column" style="border-color: #e2e8f0 !important; max-height: 72vh; overflow-y: auto;">
                            <div class="p-3 border-bottom bg-white d-flex align-items-center justify-content-between sticky-top" style="border-color: #e2e8f0 !important; z-index: 2;">
                                <span class="fw-bold small text-uppercase" style="color: #475569; letter-spacing: 0.5px;">
                                    <i class="bi bi-list-check me-1"></i> Submissions List
                                </span>
                                <span class="badge bg-primary-subtle text-primary rounded-pill small">
                                    {{ $submissions->where('status', 'graded')->count() }} / {{ $submissions->count() }} Graded
                                </span>
                            </div>

                            <div class="list-group list-group-flush flex-grow-1">
                                @forelse($submissions as $sub)
                                    @php
                                        $isSelected = ($selectedSubmissionId == $sub->id);
                                    @endphp
                                    <button type="button" 
                                        class="list-group-item list-group-item-action p-3 text-start border-0 border-bottom text-decoration-none transition-all"
                                        wire:click="selectSubmission({{ $sub->id }})" 
                                        style="border-color: #f1f5f9 !important; background: {{ $isSelected ? '#eff6ff' : '#ffffff' }}; border-left: 4px solid {{ $isSelected ? '#4f46e5' : 'transparent' }} !important; cursor: pointer;">
                                        
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h6 class="mb-0 fw-bold" style="color: #0f172a; font-size: 0.95rem;">
                                                {{ $sub->student->name }}
                                            </h6>
                                            @if($sub->status === 'graded')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0.5" style="font-size: 0.72rem;">
                                                    <i class="bi bi-check-circle-fill me-1"></i>{{ $sub->marks_obtained }} / {{ (int)($assignment->total_marks ?? 100) }}
                                                </span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-0.5" style="font-size: 0.72rem;">
                                                    <i class="bi bi-hourglass-split me-1"></i>Pending
                                                </span>
                                            @endif
                                        </div>

                                        <div class="d-flex align-items-center gap-1.5 flex-wrap mt-1">
                                            <span class="badge bg-light text-secondary border px-1.5 py-0.5 rounded" style="font-size: 0.7rem; font-weight: 500;">
                                                ID: {{ $sub->student->student?->student_id ?? $sub->student->formatted_member_id }}
                                            </span>
                                            @if($sub->file_path)
                                                <span class="badge bg-info-subtle text-info border border-info-subtle px-1.5 py-0.5 rounded" style="font-size: 0.7rem;">
                                                    <i class="bi bi-paperclip"></i> File
                                                </span>
                                            @endif
                                        </div>

                                        <div class="small mt-1.5" style="color: #64748b; font-size: 0.78rem;">
                                            <i class="bi bi-clock me-1"></i>Submitted: {{ $sub->submitted_at ? $sub->submitted_at->format('M d, Y h:i A') : 'N/A' }}
                                        </div>
                                    </button>
                                @empty
                                    <div class="p-5 text-center text-secondary">
                                        <i class="bi bi-inbox mb-3 d-block text-muted" style="font-size: 2.5rem; opacity: 0.4;"></i>
                                        <h6 class="fw-bold mb-1" style="color: #475569;">No Submissions Yet</h6>
                                        <p class="small text-muted mb-3">Enrolled students have not submitted solutions for this assignment yet.</p>
                                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" wire:click="setTab('details')">
                                            <i class="bi bi-file-text me-1"></i> View Assignment Questions
                                        </button>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Grading Panel -->
                        <div class="col-md-8 p-4 bg-white" style="max-height: 72vh; overflow-y: auto;">
                            @if($selectedSubmissionId)
                                @php 
                                    $currentSub = $submissions->where('id', $selectedSubmissionId)->first();
                                    $isLate = $assignment->due_date && $currentSub->submitted_at && $currentSub->submitted_at->gt($assignment->due_date);
                                @endphp
                                
                                @if($currentSub)
                                    <!-- Student Profile & Submission Info Header -->
                                    <div class="p-3 mb-4 rounded-3 border" style="background: #f8fafc; border-color: #e2e8f0 !important;">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white shadow-sm" style="width: 44px; height: 44px; background: linear-gradient(135deg, #4f46e5, #6366f1); font-size: 1.1rem;">
                                                    {{ strtoupper(substr($currentSub->student->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <h5 class="mb-0 fw-bold" style="color: #0f172a;">{{ $currentSub->student->name }}</h5>
                                                    <div class="d-flex align-items-center gap-2 mt-0.5 flex-wrap">
                                                        <span class="text-secondary small">
                                                            <i class="bi bi-person-badge me-1"></i>ID: <strong>{{ $currentSub->student->student?->student_id ?? $currentSub->student->formatted_member_id }}</strong>
                                                        </span>
                                                        <span class="text-muted small">•</span>
                                                        <span class="text-secondary small">
                                                            <i class="bi bi-envelope me-1"></i>{{ $currentSub->student->email }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                @if($isLate)
                                                    <span class="badge bg-danger text-white px-2.5 py-1 rounded-pill small">
                                                        <i class="bi bi-exclamation-circle-fill me-1"></i>Late Submission
                                                    </span>
                                                @endif
                                                @if($currentSub->status === 'graded')
                                                    <span class="badge bg-success text-white px-2.5 py-1 rounded-pill small">
                                                        <i class="bi bi-check2-circle me-1"></i>Graded: {{ $currentSub->marks_obtained }} / {{ (int)($assignment->total_marks ?? 100) }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning text-dark px-2.5 py-1 rounded-pill small">
                                                        <i class="bi bi-hourglass-split me-1"></i>Pending Review
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Quick Accordion: View Assignment Question Prompt -->
                                    <div class="mb-4">
                                        <div class="card border rounded-3 overflow-hidden" style="border-color: #cbd5e1 !important;">
                                            <div class="card-header bg-light py-2 px-3 d-flex align-items-center justify-content-between" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#quickQuestionsCollapse" aria-expanded="false">
                                                <span class="small fw-bold" style="color: #334155;">
                                                    <i class="bi bi-patch-question-fill text-primary me-1.5"></i> Reference: Assignment Question(s)
                                                </span>
                                                <span class="btn btn-sm btn-link p-0 text-decoration-none small text-primary fw-semibold">
                                                    Toggle Questions <i class="bi bi-chevron-down"></i>
                                                </span>
                                            </div>
                                            <div class="collapse" id="quickQuestionsCollapse">
                                                <div class="card-body p-3 bg-white" style="font-size: 0.9rem; line-height: 1.6; color: #1e293b; max-height: 180px; overflow-y: auto;">
                                                    <pre style="white-space: pre-wrap; font-family: inherit; margin: 0;">{{ $assignment->questions ?: 'No specific questions text recorded.' }}</pre>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Student Attached File (if present) -->
                                    @if($currentSub->file_path)
                                    <div class="p-3 mb-4 rounded-3 border d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: #f0fdf4; border-color: #bbf7d0 !important;">
                                        <div class="d-flex align-items-center gap-2.5">
                                            <div class="p-2 rounded-2 bg-success text-white">
                                                <i class="bi bi-file-earmark-arrow-down-fill fs-5"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-success-emphasis" style="font-size: 0.95rem;">Student Attached Solution File</div>
                                                <small class="text-secondary">{{ basename($currentSub->file_path) }}</small>
                                            </div>
                                        </div>
                                        <a href="{{ asset('storage/' . $currentSub->file_path) }}" target="_blank" download class="btn btn-sm btn-success rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5 shadow-sm">
                                            <i class="bi bi-download"></i>
                                            <span>Download Submission</span>
                                        </a>
                                    </div>
                                    @endif

                                    <!-- Student Submission Text -->
                                    <div class="p-3.5 mb-4 rounded-3 border" style="background: #ffffff; border-color: #cbd5e1 !important;">
                                        <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom" style="border-color: #f1f5f9 !important;">
                                            <h6 class="mb-0 fw-bold small text-uppercase" style="color: #475569; letter-spacing: 0.5px;">
                                                <i class="bi bi-chat-left-text-fill text-primary me-1"></i> Student Written Response / Notes
                                            </h6>
                                            <span class="small text-muted font-monospace">Submitted: {{ $currentSub->submitted_at ? $currentSub->submitted_at->format('M d, Y h:i A') : 'N/A' }}</span>
                                        </div>
                                        <div class="p-2" style="color: #0f172a; font-size: 0.93rem; line-height: 1.6; white-space: pre-wrap;">
                                            {{ $currentSub->submission_text ?: 'No additional notes provided by student.' }}
                                        </div>
                                    </div>

                                    @if(session()->has('message'))
                                    <div class="alert alert-success d-flex align-items-center gap-2 py-2.5 px-3 rounded-3 mb-4 shadow-sm" style="background: #ecfdf5; border-color: #a7f3d0; color: #065f46;">
                                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                        <div class="fw-semibold">{{ session('message') }}</div>
                                    </div>
                                    @endif

                                    <!-- Grading & Evaluation Form -->
                                    <div class="p-4 rounded-3 border shadow-sm" style="background: #f8fafc; border-color: #cbd5e1 !important;">
                                        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2" style="color: #0f172a;">
                                            <i class="bi bi-pencil-square text-primary"></i>
                                            <span>Grade Submission & Provide Feedback</span>
                                        </h6>

                                        <form wire:submit.prevent="saveGrade">
                                            <div class="row g-3 mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold" style="color: #1e293b;">
                                                        Marks Awarded <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-group">
                                                        <input type="number" step="0.5" min="0" max="{{ $assignment->total_marks ?? 100 }}" wire:model="marks_obtained" class="form-control" style="background: #ffffff; border: 1px solid #cbd5e1; color: #0f172a; font-weight: 600; font-size: 1rem;" placeholder="e.g. 85" required>
                                                        <span class="input-group-text bg-light text-secondary fw-semibold border-start-0" style="border: 1px solid #cbd5e1;">
                                                            / {{ (int)($assignment->total_marks ?? 100) }}
                                                        </span>
                                                    </div>
                                                    <small class="text-secondary mt-1 d-block">
                                                        Passing score: <strong>{{ (int)($assignment->passing_marks ?? 40) }}</strong> marks
                                                    </small>
                                                    @error('marks_obtained') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="col-md-6 d-flex flex-column justify-content-center">
                                                    <div class="p-2.5 rounded-2 border bg-white small text-secondary">
                                                        <div class="d-flex justify-content-between mb-1">
                                                            <span>Grading Status:</span>
                                                            <strong class="{{ $currentSub->status === 'graded' ? 'text-success' : 'text-warning-emphasis' }}">
                                                                {{ ucfirst($currentSub->status) }}
                                                            </strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <span>Last Graded:</span>
                                                            <span>{{ $currentSub->graded_at ? $currentSub->graded_at->format('M d, Y') : 'Not yet' }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label small fw-bold" style="color: #1e293b;">
                                                    Constructive Feedback / Remarks for Student
                                                </label>
                                                <textarea wire:model="feedback" class="form-control" rows="3" style="background: #ffffff; border: 1px solid #cbd5e1; color: #0f172a;" placeholder="Explain what the student did well and what areas need improvement..."></textarea>
                                                @error('feedback') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                            </div>

                                            <div class="d-flex justify-content-end">
                                                <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill fw-semibold shadow-sm d-inline-flex align-items-center gap-2" wire:loading.attr="disabled">
                                                    <span wire:loading.remove><i class="bi bi-check-circle-fill"></i> Save Grade & Send Feedback</span>
                                                    <span wire:loading><span class="spinner-border spinner-border-sm me-1" role="status"></span> Saving...</span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                            @else
                                <div class="h-100 d-flex flex-column align-items-center justify-content-center text-secondary py-5">
                                    <div class="p-4 rounded-circle bg-primary-subtle text-primary mb-3">
                                        <i class="bi bi-hand-index-thumb fs-2"></i>
                                    </div>
                                    <h6 class="fw-bold mb-1" style="color: #334155;">Select a Student to View & Grade</h6>
                                    <p class="small text-muted text-center" style="max-width: 320px;">
                                        Click on any student submission in the left sidebar to inspect their submitted files, notes, and assign marks.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    @else
                    <!-- ASSIGNMENT DETAILS TAB -->
                    <div class="p-4">
                        <div class="row g-4">
                            <!-- Left Column: Questions & Instructions -->
                            <div class="col-lg-8">
                                <!-- Questions Box -->
                                <div class="card border rounded-3 mb-4 shadow-sm" style="border-color: #cbd5e1 !important;">
                                    <div class="card-header bg-light py-3 px-4 d-flex align-items-center justify-content-between" style="border-color: #e2e8f0 !important;">
                                        <h6 class="mb-0 fw-bold d-flex align-items-center gap-2" style="color: #0f172a;">
                                            <i class="bi bi-patch-question-fill text-primary"></i>
                                            <span>Assignment Questions & Problems</span>
                                        </h6>
                                        <span class="badge bg-primary text-white rounded-pill px-2.5 py-1 small">
                                            Total: {{ (int)($assignment->total_marks ?? 100) }} Marks
                                        </span>
                                    </div>
                                    <div class="card-body p-4 bg-white">
                                        @if(!empty($assignment->questions))
                                            <div class="p-3 rounded-2 border" style="background: #f8fafc; border-color: #e2e8f0 !important; color: #0f172a; font-size: 0.95rem; line-height: 1.7; white-space: pre-wrap; font-family: inherit;">
{{ $assignment->questions }}
                                            </div>
                                        @else
                                            <div class="text-muted fst-italic p-3">No specific question list entered.</div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Instructions Box -->
                                @if(!empty($assignment->description))
                                <div class="card border rounded-3 shadow-sm" style="border-color: #cbd5e1 !important;">
                                    <div class="card-header bg-light py-2.5 px-4" style="border-color: #e2e8f0 !important;">
                                        <h6 class="mb-0 fw-bold small text-uppercase" style="color: #475569; letter-spacing: 0.5px;">
                                            <i class="bi bi-info-circle-fill text-info me-1.5"></i> Instructions & Guidelines
                                        </h6>
                                    </div>
                                    <div class="card-body p-4 bg-white" style="color: #334155; font-size: 0.93rem; line-height: 1.6; white-space: pre-wrap;">
{{ $assignment->description }}
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- Right Column: Metadata Overview -->
                            <div class="col-lg-4">
                                <div class="card border rounded-3 p-4 shadow-sm" style="background: #f8fafc; border-color: #cbd5e1 !important;">
                                    <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: #0f172a; border-color: #e2e8f0 !important;">
                                        <i class="bi bi-sliders text-primary me-1.5"></i> Coursework Summary
                                    </h6>

                                    <div class="d-flex flex-column gap-3">
                                        <div>
                                            <span class="text-secondary small d-block">Course / Subject:</span>
                                            <span class="fw-bold text-dark">{{ $assignment->course?->code }} - {{ $assignment->course?->name }}</span>
                                        </div>

                                        <div>
                                            <span class="text-secondary small d-block">Academic Program:</span>
                                            <span class="fw-bold text-dark">{{ $assignment->program?->name ?? 'All Programs' }}</span>
                                        </div>

                                        <div>
                                            <span class="text-secondary small d-block">Semester:</span>
                                            <span class="fw-bold text-dark">{{ $assignment->semester?->name ?? 'All Semesters' }}</span>
                                        </div>

                                        <div class="row g-2 pt-2 border-top" style="border-color: #e2e8f0 !important;">
                                            <div class="col-6">
                                                <span class="text-secondary small d-block">Total Marks:</span>
                                                <span class="fw-bold text-dark fs-6">{{ (int)($assignment->total_marks ?? 100) }}</span>
                                            </div>
                                            <div class="col-6">
                                                <span class="text-secondary small d-block">Passing Marks:</span>
                                                <span class="fw-bold text-success fs-6">{{ (int)($assignment->passing_marks ?? 40) }}</span>
                                            </div>
                                        </div>

                                        <div class="pt-2 border-top" style="border-color: #e2e8f0 !important;">
                                            <span class="text-secondary small d-block">Due Date:</span>
                                            <span class="fw-bold text-dark">
                                                {{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y h:i A') : 'No deadline' }}
                                            </span>
                                            @if($assignment->due_date)
                                                <div class="small mt-0.5 {{ \Carbon\Carbon::parse($assignment->due_date)->isPast() ? 'text-danger' : 'text-success' }}">
                                                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>
                                                    {{ \Carbon\Carbon::parse($assignment->due_date)->isPast() ? 'Deadline has passed' : 'Active & open for submissions' }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="pt-2 border-top" style="border-color: #e2e8f0 !important;">
                                            <span class="text-secondary small d-block">Target Audience:</span>
                                            @if(!empty($assignment->assigned_student_ids))
                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill">
                                                    {{ count($assignment->assigned_student_ids) }} Specific Students
                                                </span>
                                            @else
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                                    All Enrolled Students
                                                </span>
                                            @endif
                                        </div>

                                        @if($assignment->attachment_path)
                                        <div class="pt-3 border-top" style="border-color: #e2e8f0 !important;">
                                            <span class="text-secondary small d-block mb-1.5">Instructor Attachment:</span>
                                            <a href="{{ asset('storage/' . $assignment->attachment_path) }}" target="_blank" download class="btn btn-sm btn-outline-primary w-100 rounded-pill py-2 fw-semibold d-inline-flex align-items-center justify-content-center gap-1.5">
                                                <i class="bi bi-file-earmark-arrow-down-fill"></i>
                                                <span>Download Reference File</span>
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                </div>

                <!-- Modal Footer -->
                <div class="modal-footer px-4 py-2.5 bg-light border-top d-flex justify-content-between align-items-center" style="border-color: #e2e8f0 !important;">
                    <div class="small text-secondary">
                        <i class="bi bi-info-circle me-1"></i> Changes to grades and feedback are immediately visible to students.
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm px-4 rounded-pill" wire:click="closeModal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>
    @endif
</div>
