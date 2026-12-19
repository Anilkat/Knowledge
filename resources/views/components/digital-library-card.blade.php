@props(['user'])

@php
    $photo = null;
    if ($user->student && $user->student->photo) $photo = $user->student->photo;
    elseif ($user->faculty && $user->faculty->photo) $photo = $user->faculty->photo;
    elseif ($user->photo) $photo = $user->photo;

    $roleName = $user->roles->first()?->name ?? 'member';
    $deptName = $user->student?->department ?? $user->faculty?->department ?? $user->staff?->department ?? 'General';
    $semName = $user->student?->semester ?? null;
    $memberCode = $user->formatted_member_id;
@endphp

<!-- Digital Library ID Card Modal -->
<div class="modal fade" id="libraryCardModal" tabindex="-1" aria-labelledby="libraryCardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header border-0 pb-0 justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary-subtle text-primary border rounded-pill px-3 py-1" style="font-size: 0.72rem;">
                        <i class="bi bi-shield-check me-1"></i>Official Digital Library Pass
                    </span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4">
                <!-- ID Card Container -->
                <div id="printableLibraryCard" class="card-id-wrapper">
                    <div class="library-id-card">
                        <!-- Card Header -->
                        <div class="card-id-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width: 32px; height: 32px; border-radius: 8px; background: #ffffff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; font-weight: 800;">
                                    <i class="bi bi-book-half"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-white" style="font-size: 0.85rem; letter-spacing: 0.5px; line-height: 1.1;">CENTRAL LIBRARY</div>
                                    <div class="text-white text-opacity-75" style="font-size: 0.65rem; text-transform: uppercase;">Digital Member Pass</div>
                                </div>
                            </div>
                            <span class="badge bg-white text-success font-monospace fw-bold" style="font-size: 0.68rem; border-radius: 20px; padding: 4px 10px;">
                                <i class="bi bi-patch-check-fill me-1"></i>VERIFIED
                            </span>
                        </div>

                        <!-- Card Body with Photo & Info -->
                        <div class="card-id-body p-3 d-flex gap-3 align-items-center">
                            <div class="card-avatar-box">
                                @if($photo)
                                    <img src="{{ asset('storage/' . $photo) }}" alt="Student Photo" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #e0e7ff; color: #4f46e5; font-weight: 800; font-size: 1.5rem;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>

                            <div class="flex-grow-1 overflow-hidden">
                                <h6 class="fw-bold text-white mb-0.5 text-truncate" style="font-size: 1.05rem;">{{ $user->name }}</h6>
                                <div class="text-white text-opacity-90 font-monospace fw-bold mb-1" style="font-size: 0.82rem; letter-spacing: 0.5px;">
                                    {{ $memberCode }}
                                </div>
                                <div class="text-white text-opacity-80 small" style="font-size: 0.72rem; line-height: 1.3;">
                                    <div><strong>{{ $user->student ? 'Program' : 'Dept' }}:</strong> {{ $deptName }}</div>
                                    @if($semName)
                                        <div><strong>Level:</strong> Semester {{ $semName }} ({{ ucfirst($roleName) }})</div>
                                    @else
                                        <div><strong>Role:</strong> {{ ucfirst($roleName) }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- QR Code & Barcode Row -->
                        <div class="card-id-footer bg-white d-flex justify-content-between align-items-center" style="padding: 12px 18px 12px 16px; border-top: 1px solid #f1f5f9;">
                            <!-- Barcode Column -->
                            <div class="d-flex flex-column align-items-center justify-content-center" style="flex: 1; min-width: 0; padding-right: 12px;">
                                <svg id="memberBarcodeSvg" style="max-width: 100%; height: 38px; display: block;"></svg>
                                <div class="text-center font-monospace text-muted fw-bold mt-1" style="font-size: 0.68rem; letter-spacing: 1.5px;">{{ $memberCode }}</div>
                            </div>

                            <!-- QR Code Column -->
                            <div class="text-center d-flex flex-column align-items-center justify-content-center" style="flex-shrink: 0; width: 78px;">
                                <div style="background: #ffffff; padding: 3px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 4px rgba(0,0,0,0.06); display: inline-block;">
                                    <img src="{{ $user->qr_code_url }}" alt="Verification QR Code" style="width: 60px; height: 60px; display: block; border-radius: 4px;">
                                </div>
                                <div class="text-muted text-nowrap fw-bold" style="font-size: 0.56rem; text-transform: uppercase; margin-top: 3px; letter-spacing: 0.4px;">Scan to Verify</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between align-items-center gap-2 flex-wrap">
                    <span class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i>Present this ID Card to issue library books.
                    </span>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-sm btn-primary-glow rounded-pill px-3" onclick="printLibraryCard()">
                            <i class="bi bi-printer me-1"></i>Print 1-Page ID Card
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card-id-wrapper {
        perspective: 1000px;
        width: 100%;
        max-width: 420px;
        margin: 0 auto;
    }
    .library-id-card {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 40%, #4338ca 100%);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 12px 28px -6px rgba(49, 46, 129, 0.4);
        position: relative;
        border: 1px solid rgba(255, 255, 255, 0.15);
    }
    .library-id-card::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 140px;
        height: 140px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .card-id-header {
        padding: 14px 18px 8px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .card-avatar-box {
        width: 68px;
        height: 68px;
        border-radius: 14px;
        border: 2px solid #ffffff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        overflow: hidden;
        flex-shrink: 0;
        background: #ffffff;
    }
    .card-id-footer {
        border-top: 1px solid #f1f5f9;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 15mm;
        }
        html, body {
            height: auto !important;
            min-height: auto !important;
            background: #ffffff !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
        }
        body > *:not(#libraryCardModal) {
            display: none !important;
        }
        #libraryCardModal {
            display: block !important;
            position: static !important;
            padding: 0 !important;
            margin: 0 !important;
            opacity: 1 !important;
        }
        #libraryCardModal .modal-dialog,
        #libraryCardModal .modal-content,
        #libraryCardModal .modal-body {
            display: block !important;
            position: static !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
            max-width: 100% !important;
            width: 100% !important;
        }
        #libraryCardModal .modal-header,
        #libraryCardModal .btn,
        #libraryCardModal .btn-close,
        #libraryCardModal .mt-4 {
            display: none !important;
        }
        .card-id-wrapper {
            max-width: 380px !important;
            margin: 40px auto !important;
            page-break-inside: avoid !important;
            page-break-after: avoid !important;
            page-break-before: avoid !important;
            break-inside: avoid !important;
        }
        .library-id-card {
            width: 380px !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            box-shadow: none !important;
        }
    }
</style>

<!-- JsBarcode CDN for crisp vector barcode rendering -->
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        renderCardBarcode();

        const libModal = document.getElementById('libraryCardModal');
        if (libModal) {
            libModal.addEventListener('shown.bs.modal', function() {
                renderCardBarcode();
            });
        }
    });

    function renderCardBarcode() {
        const svgEl = document.getElementById('memberBarcodeSvg');
        if (svgEl && typeof JsBarcode !== 'undefined') {
            try {
                JsBarcode(svgEl, "{{ $memberCode }}", {
                    format: "CODE128",
                    displayValue: false,
                    lineColor: "#1e293b",
                    margin: 0,
                    width: 1.35,
                    height: 36
                });
            } catch (e) {
                console.warn('Barcode generation fallback:', e);
            }
        }
    }

    // Isolated 1-Page Print Function
    function printLibraryCard() {
        const cardWrapper = document.getElementById('printableLibraryCard');
        if (!cardWrapper) {
            window.print();
            return;
        }

        const cardHtml = cardWrapper.innerHTML;
        const printWindow = window.open('', '_blank', 'width=700,height=600');

        if (!printWindow) {
            window.print();
            return;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <title>Library ID Card - {{ addslashes($user->name) }}</title>
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
                <style>
                    @page {
                        size: A4 portrait;
                        margin: 15mm;
                    }
                    * {
                        box-sizing: border-box;
                        margin: 0;
                        padding: 0;
                        -webkit-print-color-adjust: exact !important;
                        print-color-adjust: exact !important;
                    }
                    body {
                        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                        background: #ffffff;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: flex-start;
                        padding-top: 30px;
                        min-height: 100vh;
                    }
                    .print-container {
                        width: 380px;
                        page-break-inside: avoid;
                        break-inside: avoid;
                    }
                    .library-id-card {
                        width: 380px;
                        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 40%, #4338ca 100%) !important;
                        border-radius: 18px;
                        overflow: hidden;
                        border: 1px solid #cbd5e1;
                        box-shadow: 0 4px 14px rgba(0,0,0,0.1);
                        position: relative;
                        page-break-inside: avoid;
                        break-inside: avoid;
                    }
                    .card-id-header {
                        padding: 14px 18px 8px;
                        border-bottom: 1px solid rgba(255, 255, 255, 0.15);
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                    }
                    .card-avatar-box {
                        width: 68px;
                        height: 68px;
                        border-radius: 14px;
                        border: 2px solid #ffffff;
                        overflow: hidden;
                        flex-shrink: 0;
                        background: #ffffff;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    }
                    .card-id-body {
                        padding: 16px;
                        display: flex;
                        gap: 12px;
                        align-items: center;
                    }
                    .card-id-footer {
                        padding: 12px 18px 12px 16px;
                        background: #ffffff !important;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        gap: 12px;
                        border-top: 1px solid #e2e8f0;
                    }
                    .d-flex { display: flex; }
                    .align-items-center { align-items: center; }
                    .justify-content-between { justify-content: space-between; }
                    .gap-2 { gap: 8px; }
                    .gap-3 { gap: 12px; }
                    .fw-bold { font-weight: 700; }
                    .text-white { color: #ffffff !important; }
                    .text-muted { color: #64748b !important; }
                    .text-success { color: #16a34a !important; }
                    .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 11px; }
                    .bg-white { background: #ffffff !important; }
                    .font-monospace { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; }
                    .cut-guide {
                        margin-top: 24px;
                        border-top: 1px dashed #94a3b8;
                        padding-top: 10px;
                        font-size: 11px;
                        color: #64748b;
                        text-align: center;
                        width: 380px;
                    }
                    @media print {
                        body {
                            padding-top: 0;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="print-container">
                    ${cardHtml}
                </div>
                <div class="cut-guide">
                    ✂️ Official Central Library ID Card • Cut along dashed border for badge laminate
                </div>
            </body>
            </html>
        `);

        printWindow.document.close();
        printWindow.focus();

        // Allow images & styles to render before triggering print
        setTimeout(() => {
            printWindow.print();
            printWindow.close();
        }, 500);
    }
</script>
