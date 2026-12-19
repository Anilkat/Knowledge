@extends('layouts.app')
@section('title', 'View Assignment')

@section('content')
<div class="row g-4">
    <!-- Assignment Details -->
    <div class="col-lg-8 animate-in">
        <div class="glass-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h4 style="font-weight: 800; color: var(--text-primary); margin: 0;">
                        {{ $assignment->title }}
                    </h4>
                    <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light);">
                        {{ $assignment->course->name ?? 'General' }}
                    </span>
                </div>
                
                <div class="d-flex gap-4 mb-4 text-secondary small">
                    <div><i class="bi bi-calendar-event text-primary"></i> Due: {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y h:i A') }}</div>
                    <div><i class="bi bi-star text-warning"></i> Marks: {{ $assignment->total_marks }}</div>
                    <div><i class="bi bi-person text-info"></i> By: {{ $assignment->creator->name ?? 'System' }}</div>
                </div>

                <hr style="border-color: var(--border-subtle);">

                @php
                    $rawQuestions = !empty($assignment->questions) ? trim($assignment->questions) : '';
                    $rawDescription = !empty($assignment->description) ? trim($assignment->description) : '';
                    
                    // Fallback to description if questions field was not populated separately
                    $questionsText = $rawQuestions ?: $rawDescription;
                    $showInstructions = !empty($rawDescription) && (!empty($rawQuestions) && $rawDescription !== $rawQuestions);
                @endphp

                <!-- Optional Instructions / Objectives -->
                @if($showInstructions)
                    <div class="mb-4 p-3 rounded-3" style="background: rgba(99, 102, 241, 0.08); border: 1px solid rgba(99, 102, 241, 0.2); border-left: 4px solid var(--primary);">
                        <div class="d-flex align-items-center gap-2 mb-1 text-primary fw-bold small text-uppercase">
                            <i class="bi bi-info-circle-fill"></i> Assignment Instructions & Guidelines
                        </div>
                        <div class="text-white-50 small mb-0" style="line-height: 1.6;">
                            {!! nl2br(e($rawDescription)) !!}
                        </div>
                    </div>
                @endif

                <!-- Assignment Questions / Problem Statement Card -->
                <div class="assignment-questions-box mb-4 p-4 rounded-3" style="background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.1);">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25 flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary px-2.5 py-1.5 rounded-pill fs-7">
                                <i class="bi bi-patch-question-fill me-1"></i> Question(s) to Solve
                            </span>
                            <span class="text-secondary small">Read and provide your comprehensive answers:</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            @if($assignment->passing_marks)
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 rounded-pill small">
                                    Pass: {{ $assignment->passing_marks }}
                                </span>
                            @endif
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2.5 py-1 rounded-pill small fw-bold">
                                <i class="bi bi-award-fill me-1"></i> {{ $assignment->total_marks }} Marks
                            </span>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.78rem; border-radius: 6px;" onclick="copyQuestionsToClipboard()" id="copyQuestionsBtn" title="Copy questions to clipboard">
                                <i class="bi bi-clipboard me-1"></i> Copy
                            </button>
                        </div>
                    </div>

                    @if(!empty($questionsText))
                        @php
                            // Check if questions are formatted with Q1, Q2, Q3, etc.
                            $hasNumberedQuestions = preg_match('/(?:^|\n)Q\d+[\.:]/', $questionsText);
                        @endphp

                        @if($hasNumberedQuestions)
                            @php
                                $qBlocks = preg_split('/(?=(?:^|\n)Q\d+[\.:])/', trim($questionsText), -1, PREG_SPLIT_NO_EMPTY);
                            @endphp
                            <div class="d-flex flex-column gap-3">
                                @foreach($qBlocks as $qIndex => $block)
                                    @php
                                        $blockLines = explode("\n", trim($block));
                                        $headerLine = array_shift($blockLines);
                                        $bodyText = implode("\n", $blockLines);
                                    @endphp
                                    <div class="p-3.5 rounded-3" style="background: rgba(99, 102, 241, 0.04); border: 1px solid rgba(99, 102, 241, 0.15); border-left: 3px solid #6366f1;">
                                        <div class="text-white fw-bold mb-2 d-flex align-items-center gap-2" style="font-size: 0.95rem;">
                                            <span class="badge bg-primary text-white" style="font-size: 0.75rem;">Q{{ $qIndex + 1 }}</span>
                                            <span>{{ $headerLine }}</span>
                                        </div>
                                        @if(trim($bodyText))
                                            <div class="text-primary-light small" style="line-height: 1.7; white-space: pre-line; font-family: inherit;">
                                                {{ trim($bodyText) }}
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-3 rounded-2 text-primary-light" style="background: rgba(255, 255, 255, 0.02); line-height: 1.7; white-space: pre-line; font-size: 0.95rem;">
                                {{ trim($questionsText) }}
                            </div>
                        @endif
                    @else
                        <div class="text-muted small p-3 text-center">
                            <i class="bi bi-info-circle me-1"></i> No questions listed. Refer to attached materials or instructions.
                        </div>
                    @endif
                </div>
                
                @if($assignment->attachment_path)
                    <div class="mt-4 p-3 rounded" style="background: var(--bg-glass); border: 1px solid var(--border-subtle);">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <i class="bi bi-paperclip text-primary fs-4 me-2"></i>
                                <span class="text-secondary fw-bold">Attached Material / Question Sheet</span>
                            </div>
                            <a href="{{ Storage::url($assignment->attachment_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-download"></i> Download
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Submission Portal -->
    <div class="col-lg-4 animate-in" style="animation-delay: 0.1s;">
        @livewire('student.assignment-submission', ['assignment' => $assignment])
        
        @php
            $submission = $assignment->submissions->where('student_id', Auth::id())->first();
        @endphp
        
        @if($submission && $submission->status == 'graded')
            <div class="glass-card mt-4 animate-in">
                <div class="card-body">
                    <h5 style="font-weight: 800; color: var(--success);"><i class="bi bi-check-circle-fill me-2"></i> Graded!</h5>
                    <div class="display-4 font-weight-bold text-center my-3" style="color: var(--text-primary);">
                        {{ $submission->marks_obtained }} <span class="text-secondary fs-5">/ {{ $assignment->total_marks }}</span>
                    </div>
                    @if($submission->feedback)
                        <div class="p-3 mt-3 rounded" style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success);">
                            <h6 class="text-success mb-1 small text-uppercase fw-bold">Feedback</h6>
                            <p class="mb-0 text-secondary small">{{ $submission->feedback }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function copyQuestionsToClipboard() {
    const text = @json($questionsText ?? '');
    if (!text) return;
    
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(updateCopyButtonSuccess).catch(fallbackCopy);
    } else {
        fallbackCopy();
    }

    function fallbackCopy() {
        const textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.left = "-999999px";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            document.execCommand('copy');
            updateCopyButtonSuccess();
        } catch (err) {}
        textArea.remove();
    }

    function updateCopyButtonSuccess() {
        const btn = document.getElementById('copyQuestionsBtn');
        if (btn) {
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check2 text-success me-1"></i> Copied!';
            btn.classList.add('btn-outline-success');
            btn.classList.remove('btn-outline-secondary');
            setTimeout(() => {
                btn.innerHTML = originalHtml;
                btn.classList.remove('btn-outline-success');
                btn.classList.add('btn-outline-secondary');
            }, 2000);
        }
    }
}
</script>
@endsection
