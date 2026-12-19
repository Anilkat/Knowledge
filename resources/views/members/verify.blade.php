@extends('layouts.app')
@section('title', 'Member Identity Verification')

@section('content')
<style>
    .verify-badge-card {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: 24px;
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.06);
        position: relative;
        overflow: hidden;
    }
    .verified-header {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: #ffffff;
        padding: 32px 24px;
        text-align: center;
        position: relative;
    }
    .unverified-header {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        color: #ffffff;
        padding: 32px 24px;
        text-align: center;
        position: relative;
    }
    .avatar-wrapper {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        border: 4px solid #ffffff;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        margin: -55px auto 16px;
        overflow: hidden;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    @media print {
        @page {
            size: A4 portrait;
            margin: 15mm;
        }
        html, body {
            background: #ffffff !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        body > *:not(.main-content) {
            display: none !important;
        }
        .sidebar, .top-bar, .btn, footer {
            display: none !important;
        }
        .verify-badge-card {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
    }
</style>

<div class="row justify-content-center animate-in">
    <div class="col-lg-7 col-md-10">
        @if(!$user)
            <div class="verify-badge-card text-center p-5">
                <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(239, 68, 68, 0.1); color: #dc2626; display: inline-flex; align-items: center; justify-content: center; font-size: 2.5rem;" class="mb-3">
                    <i class="bi bi-shield-x"></i>
                </div>
                <h4 class="fw-bold text-danger mb-2">Member Verification Failed</h4>
                <p class="text-secondary small mb-4">No active library patron or student record was found for barcode/QR code: <code>{{ $searchedCode }}</code>.</p>
                <a href="{{ route('dashboard') }}" class="btn btn-primary-glow px-4 rounded-pill">Return to Dashboard</a>
            </div>
        @else
            @php
                $photo = null;
                if ($user->student && $user->student->photo) $photo = $user->student->photo;
                elseif ($user->faculty && $user->faculty->photo) $photo = $user->faculty->photo;
                elseif ($user->photo) $photo = $user->photo;

                $roleName = $user->roles->first()?->name ?? 'member';
                $deptName = $user->student?->department ?? $user->faculty?->department ?? $user->staff?->department ?? 'Academic';
                $semName = $user->student?->semester ?? null;
            @endphp

            <div class="verify-badge-card">
                <!-- Header Banner -->
                @if($user->approval_status === 'approved' && ($user->is_active ?? true))
                    <div class="verified-header">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-success fw-bold small mb-2 shadow-sm">
                            <i class="bi bi-shield-fill-check"></i> VERIFIED &amp; OFFICIAL MEMBER
                        </div>
                        <h3 class="fw-bold text-white m-0">Library Identity Pass</h3>
                        <p class="text-white text-opacity-75 small mb-0">Authorized Institutional Library Patron</p>
                    </div>
                @else
                    <div class="unverified-header">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-danger fw-bold small mb-2 shadow-sm">
                            <i class="bi bi-exclamation-octagon-fill"></i> APPROVAL PENDING / INACTIVE
                        </div>
                        <h3 class="fw-bold text-white m-0">Unverified Membership</h3>
                        <p class="text-white text-opacity-75 small mb-0">This student record is currently pending administrator verification.</p>
                    </div>
                @endif

                <!-- Avatar -->
                <div class="avatar-wrapper">
                    @if($photo)
                        <img src="{{ asset('storage/' . $photo) }}" alt="Student Photo" style="width:100%; height:100%; object-fit:cover;">
                    @else
                        <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#e0e7ff; color:#4f46e5; font-size:2.2rem; font-weight:700;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <!-- User Details -->
                <div class="px-4 pb-4 text-center">
                    <h4 class="fw-bold text-dark mb-1">{{ $user->name }}</h4>
                    <p class="text-secondary small mb-3">
                        <span class="badge bg-light text-secondary border font-monospace me-1">{{ $user->formatted_member_id }}</span>
                        <span class="badge bg-primary-subtle text-primary border text-capitalize">{{ $roleName }}</span>
                    </p>

                    <!-- Core Info Grid -->
                    <div class="row g-2 text-start my-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background: rgba(241, 245, 249, 0.6); border: 1px solid rgba(226, 232, 240, 0.8);">
                                <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">{{ $user->student ? 'Academic Program' : 'Department' }}</small>
                                <span class="fw-semibold text-dark small">{{ $deptName }}</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background: rgba(241, 245, 249, 0.6); border: 1px solid rgba(226, 232, 240, 0.8);">
                                <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Academic Level</small>
                                <span class="fw-semibold text-dark small">{{ $semName ? 'Semester ' . $semName : ucfirst($roleName) }}</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background: rgba(241, 245, 249, 0.6); border: 1px solid rgba(226, 232, 240, 0.8);">
                                <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Email</small>
                                <span class="fw-semibold text-dark small text-truncate d-block">{{ $user->email }}</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background: rgba(241, 245, 249, 0.6); border: 1px solid rgba(226, 232, 240, 0.8);">
                                <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Phone</small>
                                <span class="fw-semibold text-dark small">{{ $user->phone ?: 'Not registered' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Library Standing Status -->
                    <div class="p-3 rounded-3 mb-4 d-flex justify-content-around align-items-center flex-wrap gap-3" style="background: rgba(99, 102, 241, 0.05); border: 1px dashed rgba(99, 102, 241, 0.3);">
                        <div class="text-center">
                            <div class="fw-bold fs-5 text-primary">{{ $activeLoansCount }}</div>
                            <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.68rem;">Active Loans</small>
                        </div>
                        <div class="text-center">
                            <div class="fw-bold fs-5 {{ $overdueLoansCount > 0 ? 'text-danger' : 'text-success' }}">{{ $overdueLoansCount }}</div>
                            <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.68rem;">Overdue Books</small>
                        </div>
                        <div class="text-center">
                            @if($isEligible)
                                <div class="badge bg-success-subtle text-success border px-2.5 py-1 rounded-pill" style="font-size: 0.75rem;">
                                    <i class="bi bi-check-circle-fill me-1"></i>Eligible to Issue
                                </div>
                            @else
                                <div class="badge bg-danger-subtle text-danger border px-2.5 py-1 rounded-pill" style="font-size: 0.75rem;">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i>Hold on Account
                                </div>
                            @endif
                            <small class="text-muted text-uppercase fw-semibold d-block mt-0.5" style="font-size: 0.68rem;">Borrowing Status</small>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex gap-2 justify-content-center flex-wrap">
                        @auth
                            @if(Auth::user()->hasRole(['admin', 'librarian']))
                                <a href="{{ route('circulation.index') }}?patron_code={{ urlencode($user->formatted_member_id) }}" class="btn btn-primary-glow px-4 rounded-pill d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-arrow-left-right"></i> Issue Book to this Member
                                </a>
                            @endif
                        @endauth
                        <button class="btn btn-outline-secondary px-4 rounded-pill d-inline-flex align-items-center gap-2" onclick="window.print()">
                            <i class="bi bi-printer"></i> Print Verification Pass
                        </button>
                        <button type="button" class="btn btn-outline-primary px-4 rounded-pill d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#verifyCameraModal">
                            <i class="bi bi-qr-code-scan"></i> Scan Next Member
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Camera Scanner Modal for Verification -->
<div class="modal fade" id="verifyCameraModal" tabindex="-1" aria-labelledby="verifyCameraModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header border-0 pb-0 justify-content-between p-4">
                <span class="badge bg-primary-subtle text-primary border rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                    <i class="bi bi-qr-code-scan me-1"></i>Member Verification Scanner
                </span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <h5 class="fw-bold text-dark mb-1">Scan Student / Member QR Code</h5>
                <p class="text-secondary small mb-3">Position the QR code on the student's digital or printed pass in front of your camera.</p>

                <div class="mb-3" style="position: relative; max-width: 340px; margin: 0 auto; border-radius: 16px; overflow: hidden; background: #0f172a; min-height: 250px; display: flex; align-items: center; justify-content: center;">
                    <div id="verify-camera-reader" style="width: 100%; border: none;"></div>
                    <div id="verifyCameraPlaceholder" class="text-white p-4">
                        <i class="bi bi-camera-video fs-1 text-primary mb-2 d-block"></i>
                        <span class="small text-white-50">Opening camera...</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center px-2">
                    <select id="verifyCameraSelect" class="form-select form-select-sm rounded-pill" style="max-width: 200px; font-size: 0.78rem;">
                        <option value="">Switch Camera...</option>
                    </select>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let verifyScanner = null;
    let isVerifyScannerActive = false;

    document.addEventListener("DOMContentLoaded", () => {
        const modalEl = document.getElementById('verifyCameraModal');
        if (modalEl) {
            modalEl.addEventListener('shown.bs.modal', function() {
                startVerifyCamera();
            });
            modalEl.addEventListener('hidden.bs.modal', function() {
                stopVerifyCamera();
            });
        }
    });

    function startVerifyCamera(preferredId = null) {
        const placeholder = document.getElementById('verifyCameraPlaceholder');
        const select = document.getElementById('verifyCameraSelect');

        if (!verifyScanner) {
            verifyScanner = new Html5Qrcode("verify-camera-reader");
        }

        Html5Qrcode.getCameras().then(cameras => {
            if (cameras && cameras.length) {
                if (select) {
                    select.innerHTML = '';
                    cameras.forEach(cam => {
                        const opt = document.createElement('option');
                        opt.value = cam.id;
                        opt.text = cam.label || `Camera ${select.children.length + 1}`;
                        select.appendChild(opt);
                    });
                    select.onchange = function() {
                        if (isVerifyScannerActive) {
                            stopVerifyCamera().then(() => startVerifyCamera(this.value));
                        }
                    };
                }

                let camId = preferredId || cameras[0].id;
                for (let c of cameras) {
                    if (c.label.toLowerCase().includes('back') || c.label.toLowerCase().includes('rear')) {
                        camId = c.id;
                        if (select) select.value = camId;
                        break;
                    }
                }

                const config = {
                    fps: 15,
                    qrbox: { width: 240, height: 240 },
                    aspectRatio: 1.0,
                    formatsToSupport: [
                        Html5QrcodeSupportedFormats.QR_CODE,
                        Html5QrcodeSupportedFormats.CODE_128,
                        Html5QrcodeSupportedFormats.CODE_39
                    ]
                };

                verifyScanner.start(
                    camId,
                    config,
                    (decodedText) => {
                        // Extract member_id if JSON payload or verification URL
                        let targetCode = decodedText.trim();
                        if (targetCode.includes('/verify/member/')) {
                            window.location.href = targetCode;
                            return;
                        }

                        if (targetCode.startsWith('{') && targetCode.endsWith('}')) {
                            try {
                                const parsed = JSON.parse(targetCode);
                                if (parsed.verify_url) {
                                    window.location.href = parsed.verify_url;
                                    return;
                                }
                                if (parsed.member_id) {
                                    targetCode = parsed.member_id;
                                }
                            } catch(e) {}
                        }

                        window.location.href = `{{ url('/verify/member') }}/${encodeURIComponent(targetCode)}`;
                    },
                    () => {}
                ).then(() => {
                    isVerifyScannerActive = true;
                    if (placeholder) placeholder.style.display = 'none';
                }).catch(err => {
                    console.error("Camera start failed:", err);
                    alert("Camera access failed. Please check permissions.");
                });
            } else {
                alert("No cameras detected on this device.");
            }
        }).catch(err => {
            console.error("Error getting cameras:", err);
            alert("Could not access camera device.");
        });
    }

    function stopVerifyCamera() {
        if (verifyScanner && isVerifyScannerActive) {
            return verifyScanner.stop().then(() => {
                isVerifyScannerActive = false;
                const placeholder = document.getElementById('verifyCameraPlaceholder');
                if (placeholder) placeholder.style.display = 'block';
            }).catch(err => console.debug("Error stopping scanner:", err));
        }
        return Promise.resolve();
    }
</script>
