@extends('layouts.app')
@section('title', 'Circulation Workspace')

@section('content')
<!-- Issue Book Card -->
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card" style="border-color: rgba(99,102,241,0.25);">
            <div class="card-body p-4">
                <h5 style="font-weight: 800; margin-bottom: 20px; color: var(--text-primary);"><i class="bi bi-arrow-left-right" style="color: var(--primary-light);"></i> Book Issuing Console</h5>
                <form action="{{ route('circulation.issue') }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-md-5">
                        <label for="user_id" class="form-label">Patron (Borrower)</label>
                        <select class="form-select" id="user_id" name="user_id" required>
                            <option value="">-- Select Student or Faculty --</option>
                            @foreach(\App\Models\User::with('roles')->get() as $u)
                                @if(!$u->hasRole('admin') && !$u->hasRole('librarian'))
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="book_id" class="form-label">Book to Issue</label>
                        <select class="form-select" id="book_id" name="book_id" required>
                            <option value="">-- Choose Available Book --</option>
                            @foreach(\App\Models\Book::where('available_copies', '>', 0)->get() as $b)
                                <option value="{{ $b->id }}">{{ $b->title }} ({{ $b->available_copies }} copies left)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-grid align-self-end">
                        <button type="submit" class="btn-primary-glow" style="height: 44px;">Issue Book</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tabs for Current Borrowings and Reservations -->
<div class="row animate-in">
    <div class="col-12">
        <div class="glass-card">
            <div class="card-body p-4">
                <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-loans-tab" data-bs-toggle="pill" data-bs-target="#pills-loans" type="button" role="tab" aria-controls="pills-loans" aria-selected="true">
                            <i class="bi bi-journals"></i> Active Loans ({{ $borrowings->whereIn('status', ['issued', 'overdue'])->count() }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-res-tab" data-bs-toggle="pill" data-bs-target="#pills-res" type="button" role="tab" aria-controls="pills-res" aria-selected="false">
                            <i class="bi bi-bookmark-star"></i> Reservations ({{ $reservations->where('status', 'pending')->count() }})
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    <!-- Active Loans Tab -->
                    <div class="tab-pane fade show active" id="pills-loans" role="tabpanel" aria-labelledby="pills-loans-tab">
                        <div class="table-responsive">
                            <table class="table-modern w-100">
                                <thead>
                                    <tr>
                                        <th>Book & Copy</th>
                                        <th>Patron</th>
                                        <th>Dates</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($borrowings as $borrow)
                                        <tr>
                                            <td>
                                                <div style="font-weight: 600; font-size: 0.88rem; color: var(--text-primary);">
                                                    {{ $borrow->bookCopy->book->title ?? 'N/A' }}
                                                </div>
                                                <small class="text-muted" style="font-size: 0.72rem;">Code: {{ $borrow->bookCopy->copy_code }}</small>
                                            </td>
                                            <td>
                                                <div style="font-size: 0.85rem; color: var(--text-primary);">{{ $borrow->user->name }}</div>
                                                <small class="text-muted" style="font-size: 0.72rem;">{{ $borrow->user->email }}</small>
                                            </td>
                                            <td style="font-size: 0.83rem; color: var(--text-secondary);">
                                                <div>Issued: {{ $borrow->issue_date }}</div>
                                                <div>Due: {{ $borrow->due_date }}</div>
                                            </td>
                                            <td>
                                                <span class="badge-status badge-{{ $borrow->status }}">{{ $borrow->status }}</span>
                                            </td>
                                            <td class="text-end">
                                                <div class="d-inline-flex gap-1">
                                                    @if($borrow->status === 'issued' || $borrow->status === 'overdue')
                                                        <!-- Predict return risk (FastAPI hook) -->
                                                        <button class="btn btn-sm btn-ghost" onclick="predictLateReturn({{ $borrow->id }}, '{{ addslashes($borrow->bookCopy->book->title) }}')" style="font-size: 0.75rem; border-color: rgba(6, 214, 160, 0.3); color: var(--accent);">
                                                            <i class="bi bi-cpu"></i> Predict Risk
                                                        </button>
                                                        <!-- Return form -->
                                                        <form method="POST" action="{{ route('circulation.return') }}">
                                                            @csrf
                                                            <input type="hidden" name="borrowing_id" value="{{ $borrow->id }}">
                                                            <button type="submit" class="btn btn-sm btn-accent-glow px-2" style="font-size: 0.75rem;">
                                                                Return
                                                            </button>
                                                        </form>
                                                        <!-- Renew form -->
                                                        <form method="POST" action="{{ route('circulation.renew') }}">
                                                            @csrf
                                                            <input type="hidden" name="borrowing_id" value="{{ $borrow->id }}">
                                                            <button type="submit" class="btn btn-sm btn-ghost px-2" style="font-size: 0.75rem;">
                                                                Renew
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-muted" style="font-size: 0.8rem;">Returned</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">No circulation records found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Reservations Tab -->
                    <div class="tab-pane fade" id="pills-res" role="tabpanel" aria-labelledby="pills-res-tab">
                        <div class="table-responsive">
                            <table class="table-modern w-100">
                                <thead>
                                    <tr>
                                        <th>Book</th>
                                        <th>Patron</th>
                                        <th>Placed Date</th>
                                        <th>Expiry Date</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reservations as $res)
                                        <tr>
                                            <td>
                                                <div style="font-weight: 600; font-size: 0.88rem; color: var(--text-primary);">
                                                    {{ $res->book->title ?? 'N/A' }}
                                                </div>
                                            </td>
                                            <td>
                                                <div style="font-size: 0.85rem; color: var(--text-primary);">{{ $res->user->name }}</div>
                                            </td>
                                            <td style="font-size: 0.83rem; color: var(--text-secondary);">{{ $res->reservation_date }}</td>
                                            <td style="font-size: 0.83rem; color: var(--text-secondary);">{{ $res->expiry_date }}</td>
                                            <td>
                                                <span class="badge-status badge-{{ $res->status }}">{{ $res->status }}</span>
                                            </td>
                                            <td class="text-end">
                                                @if($res->status === 'pending')
                                                    <form method="POST" action="{{ route('circulation.cancel-reservation') }}">
                                                        @csrf
                                                        <input type="hidden" name="reservation_id" value="{{ $res->id }}">
                                                        <button type="submit" class="btn btn-sm btn-ghost text-danger px-2" style="font-size: 0.75rem; border-color: rgba(239, 68, 68, 0.2);">
                                                            Cancel
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-muted" style="font-size: 0.8rem;">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">No reservations placed.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Prediction Result Modal -->
<div class="modal fade" id="predictionModal" tabindex="-1" aria-labelledby="predictionModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card" style="background: var(--bg-sidebar); border-color: var(--border-subtle);">
            <div class="modal-header" style="border-bottom: 1px solid var(--border-subtle);">
                <h5 class="modal-title" id="predictionModalLabel" style="font-weight: 800; color: var(--text-primary);"><i class="bi bi-cpu-fill" style="color: var(--accent);"></i> AI Return Risk Predictor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <h6 id="predictionBookTitle" class="mb-3 text-secondary" style="font-weight: 600;">Evaluating...</h6>
                
                <!-- Prediction Loader -->
                <div id="predictionLoader" class="py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Calculating...</span>
                    </div>
                    <p class="text-muted mt-3" style="font-size: 0.85rem;">Querying Random Forest classifier...</p>
                </div>

                <!-- Prediction Content -->
                <div id="predictionContent" style="display: none;">
                    <div class="p-3 rounded-4 mb-4" id="riskLevelContainer" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.25);">
                        <span class="text-muted d-block uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Late Risk Assessment</span>
                        <h2 class="h1 mb-0 mt-1" id="riskLevel" style="font-weight: 900;">HIGH</h2>
                    </div>

                    <div class="row g-3">
                        <div class="col-6 text-start">
                            <small class="text-muted">Probability</small>
                            <h5 id="lateProbability" style="font-weight: 750;">85%</h5>
                        </div>
                        <div class="col-6 text-end">
                            <small class="text-muted">Expected Fine</small>
                            <h5 id="expectedFine" style="font-weight: 750;">Rs.120.00</h5>
                        </div>
                    </div>

                    <div class="mt-4 p-3 rounded-3 text-start" style="background: var(--bg-glass); border: 1px solid var(--border-subtle);">
                        <small class="text-muted d-block" style="font-size: 0.72rem;"><i class="bi bi-info-circle-fill"></i> Model Logic</small>
                        <p class="mb-0 mt-1 text-secondary" style="font-size: 0.78rem;" id="modelDetails">
                            Evaluated using historical student borrowing intervals and department patterns.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--border-subtle);">
                <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Dismiss</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let predModal = null;

    document.addEventListener("DOMContentLoaded", () => {
        predModal = new bootstrap.Modal(document.getElementById('predictionModal'));
    });

    function predictLateReturn(borrowingId, bookTitle) {
        document.getElementById('predictionBookTitle').innerText = bookTitle;
        document.getElementById('predictionLoader').style.display = 'block';
        document.getElementById('predictionContent').style.display = 'none';
        
        predModal.show();

        fetch('{{ route("circulation.predict") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ borrowing_id: borrowingId })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success && data.prediction) {
                const pred = data.prediction;
                
                document.getElementById('predictionLoader').style.display = 'none';
                document.getElementById('predictionContent').style.display = 'block';

                const risk = pred.risk_level || 'Low';
                const prob = pred.probability || 0;
                const fine = pred.expected_fine || 0;
                const model = pred.model_used || 'Random Forest Classifier';

                // Set content
                const riskEl = document.getElementById('riskLevel');
                riskEl.innerText = risk.toUpperCase();
                
                const container = document.getElementById('riskLevelContainer');
                if (risk.toLowerCase() === 'high') {
                    container.style.background = 'rgba(239, 68, 68, 0.12)';
                    container.style.borderColor = 'rgba(239, 68, 68, 0.3)';
                    riskEl.style.color = 'var(--danger)';
                } else if (risk.toLowerCase() === 'medium') {
                    container.style.background = 'rgba(245, 158, 11, 0.12)';
                    container.style.borderColor = 'rgba(245, 158, 11, 0.3)';
                    riskEl.style.color = 'var(--warning)';
                } else {
                    container.style.background = 'rgba(16, 185, 129, 0.12)';
                    container.style.borderColor = 'rgba(16, 185, 129, 0.3)';
                    riskEl.style.color = 'var(--success)';
                }

                document.getElementById('lateProbability').innerText = prob.toFixed(1) + '%';
                document.getElementById('expectedFine').innerText = 'Rs.' + fine.toFixed(2);
                document.getElementById('modelDetails').innerHTML = `Classifier: <strong>${model}</strong>.<br>Prediction parameters computed based on user active overdue states and borrowing statistics.`;
            } else {
                alert('Prediction evaluation failed.');
                predModal.hide();
            }
        })
        .catch(() => {
            alert('FastAPI predictive service offline.');
            predModal.hide();
        });
    }
</script>
@endsection
