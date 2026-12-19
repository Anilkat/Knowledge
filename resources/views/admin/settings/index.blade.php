@extends('layouts.app')

@section('page-title', 'System Settings')

@section('extra-css')
<style>
    /* Entrance Animation */
    .animate-fade-in {
        animation: fadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Top Header Banner */
    .settings-header-banner {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 24px 28px;
        margin-bottom: 24px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        position: relative;
        overflow: hidden;
    }
    .settings-header-banner::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), var(--accent), #a78bfa);
    }
    .header-group {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .header-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(6, 214, 160, 0.15));
        border: 1px solid rgba(99, 102, 241, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: var(--primary-light);
        box-shadow: var(--shadow-glow);
    }
    .header-group h2 {
        font-size: 1.4rem;
        font-weight: 800;
        margin: 0 0 2px 0;
        letter-spacing: -0.4px;
        color: var(--text-primary);
    }
    .header-group p {
        margin: 0;
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    .system-status-badge {
        background: rgba(16, 185, 129, 0.15);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.3);
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    /* Tabs Navigation Container */
    .settings-tabs-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 8px;
        margin-bottom: 24px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
    }
    .settings-nav {
        display: flex;
        gap: 6px;
        border: none;
        overflow-x: auto;
        padding-bottom: 4px;
    }
    .settings-nav-link {
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid transparent;
        padding: 10px 18px;
        border-radius: var(--radius-sm);
        font-size: 0.88rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.25s ease;
        white-space: nowrap;
        text-decoration: none;
    }
    .settings-nav-link:hover {
        background: var(--bg-glass);
        color: var(--text-primary);
    }
    .settings-nav-link.active {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.18), rgba(6, 214, 160, 0.1));
        color: var(--primary-light);
        border-color: rgba(99, 102, 241, 0.3);
        box-shadow: var(--shadow-glow);
    }

    /* Main Settings Section Card */
    .section-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 28px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
    }
    .section-title-group {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--border-subtle);
    }
    .section-title-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: rgba(99, 102, 241, 0.15);
        color: var(--primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }
    .section-title-group h4 {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--text-primary);
        margin: 0;
    }
    .section-title-group p {
        font-size: 0.82rem;
        color: var(--text-muted);
        margin: 2px 0 0 0;
    }

    /* Form Inputs */
    .custom-form-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin-bottom: 8px;
        display: block;
    }
    .custom-input {
        background: var(--bg-input);
        border: 1px solid var(--border-subtle);
        color: var(--text-primary);
        padding: 11px 16px;
        border-radius: var(--radius-sm);
        width: 100%;
        font-size: 0.9rem;
        transition: all 0.25s ease;
    }
    .custom-input:focus {
        background: var(--bg-card-hover);
        border-color: var(--primary-light);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        outline: none;
    }
    .custom-input::placeholder {
        color: var(--text-muted);
        opacity: 0.7;
    }
    .form-group-wrap {
        margin-bottom: 22px;
    }
    .input-help-text {
        font-size: 0.78rem;
        color: var(--text-muted);
        margin-top: 6px;
        display: block;
    }

    /* Primary Save Button */
    .btn-save-primary {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white !important;
        font-weight: 700;
        font-size: 0.9rem;
        padding: 10px 24px;
        border-radius: var(--radius-sm);
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35);
        transition: all 0.25s ease;
        cursor: pointer;
    }
    .btn-save-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.5);
    }

    /* Toggle Switches */
    .form-switch-card {
        background: var(--bg-glass);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-sm);
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
        transition: all 0.2s ease;
    }
    .form-switch-card:hover {
        border-color: var(--border-glow);
        background: var(--bg-card-hover);
    }
    .form-switch-title {
        font-weight: 700;
        font-size: 0.92rem;
        color: var(--text-primary);
    }
    .form-switch-sub {
        font-size: 0.8rem;
        color: var(--text-muted);
    }
    .form-check-input {
        width: 44px;
        height: 22px;
        accent-color: var(--primary);
        cursor: pointer;
    }

    /* Backup Cards */
    .backup-log-card {
        background: var(--bg-glass);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-sm);
        padding: 16px 20px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        transition: all 0.2s ease;
    }
    .backup-log-card:hover {
        background: var(--bg-card-hover);
        border-color: var(--border-glow);
    }
    .backup-filename {
        font-weight: 700;
        color: var(--text-primary);
        font-size: 0.92rem;
    }
    .backup-meta {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-top: 2px;
    }
</style>
@endsection

@section('content')
<div class="animate-fade-in">

    {{-- Header Banner --}}
    <div class="settings-header-banner">
        <div class="header-group">
            <div class="header-icon">
                <i class="bi bi-sliders"></i>
            </div>
            <div>
                <h2>System Settings & Preferences</h2>
        <!-- <p>Configure core library information, loan policies, fines, notifications, and backups.</p> -->
            </div>
        </div>

        <!-- <div class="system-status-badge">
            <i class="bi bi-shield-check"></i> System Operational
        </div> -->
    </div>

    {{-- Tabs Navigation --}}
    <div class="settings-tabs-card">
        <ul class="nav nav-tabs settings-nav" role="tablist">
            <li class="nav-item">
                <a class="settings-nav-link active" data-bs-toggle="tab" href="#general">
                    <i class="bi bi-building"></i> General Info
                </a>
            </li>
            <li class="nav-item">
                <a class="settings-nav-link" data-bs-toggle="tab" href="#loans">
                    <i class="bi bi-journal-bookmark-fill"></i> Loan Rules
                </a>
            </li>
            <li class="nav-item">
                <a class="settings-nav-link" data-bs-toggle="tab" href="#fines">
                    <i class="bi bi-cash-coin"></i> Fine Policy
                </a>
            </li>
            <li class="nav-item">
                <a class="settings-nav-link" data-bs-toggle="tab" href="#notifications">
                    <i class="bi bi-bell-fill"></i> Notifications
                </a>
            </li>
            <li class="nav-item">
                <a class="settings-nav-link" data-bs-toggle="tab" href="#integrations">
                    <i class="bi bi-cpu-fill"></i> Integrations & AI
                </a>
            </li>
            <li class="nav-item">
                <a class="settings-nav-link" data-bs-toggle="tab" href="#backup">
                    <i class="bi bi-database-fill-check"></i> Database Backup
                </a>
            </li>
        </ul>
    </div>

    {{-- Main Section Content --}}
    <div class="tab-content">

        {{-- General Settings Tab --}}
        <div class="tab-pane fade show active" id="general">
            <div class="section-card">
                <div class="section-title-group">
                    <div class="section-title-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <h4>General Library Information</h4>
                        <p>Configure library identity, contact information, and public working hours.</p>
                    </div>
                </div>

                <form action="{{ route('admin.settings.general') }}" method="POST">
                    @csrf
                    <div class="form-group-wrap">
                        <label class="custom-form-label">Library Name</label>
                        <input type="text" name="library_name" class="custom-input" placeholder="Knowledge AI Academic Library" value="{{ old('library_name', $generalSettings->get('library_name')?->castValue() ?? '') }}">
                        <span class="input-help-text">The official name displayed across the system header and patron communications.</span>
                    </div>

                    <div class="form-group-wrap">
                        <label class="custom-form-label">Campus Address</label>
                        <input type="text" name="library_address" class="custom-input" placeholder="Enter physical campus address" value="{{ old('library_address', $generalSettings->get('library_address')?->castValue() ?? '') }}">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group-wrap">
                                <label class="custom-form-label">Contact Phone</label>
                                <input type="text" name="library_phone" class="custom-input" placeholder="+1 (555) 019-2834" value="{{ old('library_phone', $generalSettings->get('library_phone')?->castValue() ?? '') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-wrap">
                                <label class="custom-form-label">Official Email</label>
                                <input type="email" name="library_email" class="custom-input" placeholder="contact@library.edu" value="{{ old('library_email', $generalSettings->get('library_email')?->castValue() ?? '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group-wrap">
                        <label class="custom-form-label">Library Opening Hours</label>
                        <input type="text" name="working_hours" class="custom-input" placeholder="e.g., Mon–Fri: 8:00 AM – 8:00 PM, Sat: 9:00 AM – 4:00 PM" value="{{ old('working_hours', $generalSettings->get('working_hours')?->castValue() ?? '') }}">
                    </div>

                    <button type="submit" class="btn-save-primary">
                        <i class="bi bi-check-circle-fill"></i> Save General Settings
                    </button>
                </form>
            </div>
        </div>

        {{-- Loan Rules Settings Tab --}}
        <div class="tab-pane fade" id="loans">
            <div class="section-card">
                <div class="section-title-group">
                    <div class="section-title-icon" style="background:rgba(16,185,129,0.15);color:#34d399;">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>
                    <div>
                        <h4>Circulation & Loan Rules</h4>
                        <p>Establish default borrowing periods, checkout limits, and renewal terms for patrons.</p>
                    </div>
                </div>

                <form action="{{ route('admin.settings.loans') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group-wrap">
                                <label class="custom-form-label">Default Loan Duration (Days)</label>
                                <input type="number" name="default_loan_duration" class="custom-input" min="1" value="{{ old('default_loan_duration', $loanSettings->get('default_loan_duration')?->castValue() ?? 14) }}">
                                <span class="input-help-text">Standard number of days a book can be checked out.</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-wrap">
                                <label class="custom-form-label">Maximum Books Per Member</label>
                                <input type="number" name="max_books_per_member" class="custom-input" min="1" value="{{ old('max_books_per_member', $loanSettings->get('max_books_per_member')?->castValue() ?? 5) }}">
                                <span class="input-help-text">Maximum simultaneous active checkouts allowed per patron.</span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group-wrap">
                                <label class="custom-form-label">Maximum Renewal Count</label>
                                <input type="number" name="max_renewal_count" class="custom-input" min="0" value="{{ old('max_renewal_count', $loanSettings->get('max_renewal_count')?->castValue() ?? 1) }}">
                                <span class="input-help-text">How many times a patron can renew a borrowed book (maximum 1 renewal).</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-wrap">
                                <label class="custom-form-label">Extension Period Per Renewal (Days)</label>
                                <input type="number" name="renewal_days" class="custom-input" min="1" value="{{ old('renewal_days', $loanSettings->get('renewal_days')?->castValue() ?? 7) }}">
                                <span class="input-help-text">Additional days granted per renewal.</span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-save-primary" style="background:linear-gradient(135deg, #10b981, #059669);">
                        <i class="bi bi-check-circle-fill"></i> Save Loan Rules
                    </button>
                </form>
            </div>
        </div>

        {{-- Fine Settings Tab --}}
        <div class="tab-pane fade" id="fines">
            <div class="section-card">
                <div class="section-title-group">
                    <div class="section-title-icon" style="background:rgba(245,158,11,0.15);color:#fbbf24;">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <div>
                        <h4>Fine Policy & Penalty Rates</h4>
                        <p>Define overdue daily fine rates, grace periods, and maximum cap limits.</p>
                    </div>
                </div>

                <form action="{{ route('admin.settings.fines') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group-wrap">
                                <label class="custom-form-label">Daily Overdue Fine Rate (Rs. / ₹)</label>
                                <input type="number" name="fine_per_day" class="custom-input" step="0.01" min="0" value="{{ old('fine_per_day', $fineSettings->get('fine_per_day')?->castValue() ?? 5) }}">
                                <span class="input-help-text">Penalty fee assessed per day after the due date.</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-wrap">
                                <label class="custom-form-label">Overdue Grace Period (Days)</label>
                                <input type="number" name="grace_period_days" class="custom-input" min="0" value="{{ old('grace_period_days', $fineSettings->get('grace_period_days')?->castValue() ?? 0) }}">
                                <span class="input-help-text">Days past due date before daily fines start accumulating.</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group-wrap">
                        <label class="custom-form-label">Maximum Fine Cap Limit (Rs. / ₹)</label>
                        <input type="number" name="max_fine_amount" class="custom-input" step="0.01" min="0" value="{{ old('max_fine_amount', $fineSettings->get('max_fine_amount')?->castValue() ?? 500) }}">
                        <span class="input-help-text">The maximum fine accumulated per overdue book item.</span>
                    </div>

                    <button type="submit" class="btn-save-primary" style="background:linear-gradient(135deg, #f59e0b, #d97706);">
                        <i class="bi bi-check-circle-fill"></i> Save Fine Policy
                    </button>
                </form>
            </div>
        </div>

        {{-- Notification Settings Tab --}}
        <div class="tab-pane fade" id="notifications">
            <div class="section-card">
                <div class="section-title-group">
                    <div class="section-title-icon" style="background:rgba(59,130,246,0.15);color:#60a5fa;">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                    <div>
                        <h4>Notification Channels & Mail Gateway</h4>
                        <p>Toggle system notification channels and configure outbound SMTP mail credentials.</p>
                    </div>
                </div>

                <form action="{{ route('admin.settings.notifications') }}" method="POST">
                    @csrf
                    <div class="form-switch-card">
                        <div>
                            <div class="form-switch-title"><i class="bi bi-envelope me-1"></i> Email Notifications</div>
                            <div class="form-switch-sub">Send automated email alerts for due date reminders, checkout receipts, and fine notices.</div>
                        </div>
                        <input type="checkbox" name="enable_email_notifications" value="1" class="form-check-input" id="emailCheck" {{ ($notificationSettings->get('enable_email_notifications')?->castValue() ?? true) ? 'checked' : '' }}>
                    </div>

                    <div class="form-switch-card mb-4">
                        <div>
                            <div class="form-switch-title"><i class="bi bi-chat-text me-1"></i> SMS Gateway Alerts</div>
                            <div class="form-switch-sub">Dispatch instant SMS text messages to patron mobile numbers.</div>
                        </div>
                        <input type="checkbox" name="enable_sms_notifications" value="1" class="form-check-input" id="smsCheck" {{ ($notificationSettings->get('enable_sms_notifications')?->castValue() ?? false) ? 'checked' : '' }}>
                    </div>

                    <h5 class="fw-bold mb-3" style="color:var(--text-primary);font-size:1rem;">SMTP Server Configuration</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group-wrap">
                                <label class="custom-form-label">SMTP Host</label>
                                <input type="text" name="smtp_host" class="custom-input" placeholder="smtp.gmail.com" value="{{ old('smtp_host', $notificationSettings->get('smtp_host')?->castValue() ?? '') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-wrap">
                                <label class="custom-form-label">SMTP Port</label>
                                <input type="number" name="smtp_port" class="custom-input" placeholder="587" value="{{ old('smtp_port', $notificationSettings->get('smtp_port')?->castValue() ?? 587) }}">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-save-primary" style="background:linear-gradient(135deg, #3b82f6, #1d4ed8);">
                        <i class="bi bi-check-circle-fill"></i> Save Notification Settings
                    </button>
                </form>
            </div>
        </div>

        {{-- Integration Settings Tab --}}
        <div class="tab-pane fade" id="integrations">
            <div class="section-card">
                <div class="section-title-group">
                    <div class="section-title-icon" style="background:rgba(168,85,247,0.15);color:#c084fc;">
                        <i class="bi bi-cpu-fill"></i>
                    </div>
                    <div>
                        <h4>API Integrations & AI Engine</h4>
                        <p>Configure artificial intelligence engines, barcode scanners, and external book metadata lookup services.</p>
                    </div>
                </div>

                <form action="{{ route('admin.settings.integrations') }}" method="POST">
                    @csrf
                    <div class="form-group-wrap">
                        <label class="custom-form-label">OpenAI / LLM API Key</label>
                        <input type="password" name="openai_api_key" class="custom-input" placeholder="sk-proj-..." value="{{ old('openai_api_key', $integrationSettings->get('openai_api_key')?->castValue() ?? '') }}">
                        <span class="input-help-text">Powers natural language catalog searches and chatbot book recommendation logic.</span>
                    </div>

                    <div class="form-group-wrap">
                        <label class="custom-form-label">Barcode Scanner Hardware Type</label>
                        <select name="barcode_scanner_type" class="custom-input custom-filter-select">
                            <option value="both" {{ ($integrationSettings->get('barcode_scanner_type')?->castValue() ?? 'both') === 'both' ? 'selected' : '' }}>USB Hardware Scanner & Webcam Reader</option>
                            <option value="usb" {{ ($integrationSettings->get('barcode_scanner_type')?->castValue() ?? '') === 'usb' ? 'selected' : '' }}>USB Physical Scanner Only</option>
                            <option value="camera" {{ ($integrationSettings->get('barcode_scanner_type')?->castValue() ?? '') === 'camera' ? 'selected' : '' }}>Webcam Video Stream Reader</option>
                        </select>
                    </div>

                    <div class="form-switch-card mb-4">
                        <div>
                            <div class="form-switch-title"><i class="bi bi-globe me-1"></i> Open Library ISBN Metadata Auto-Fill</div>
                            <div class="form-switch-sub">Automatically fetch book covers, authors, and publisher descriptions when scanning an ISBN.</div>
                        </div>
                        <input type="checkbox" name="isbn_api_enabled" value="1" class="form-check-input" id="isbnCheck" {{ ($integrationSettings->get('isbn_api_enabled')?->castValue() ?? true) ? 'checked' : '' }}>
                    </div>

                    <button type="submit" class="btn-save-primary" style="background:linear-gradient(135deg, #a855f7, #7e22ce);">
                        <i class="bi bi-check-circle-fill"></i> Save Integrations
                    </button>
                </form>
            </div>
        </div>

        {{-- Backup Tab --}}
        <div class="tab-pane fade" id="backup">
            <div class="section-card">
                <div class="section-title-group">
                    <div class="section-title-icon" style="background:rgba(6,214,160,0.15);color:var(--accent);">
                        <i class="bi bi-database-fill-check"></i>
                    </div>
                    <div>
                        <h4>Database Backup & Recovery Console</h4>
                        <p>Generate database snapshots, download SQL/ZIP archives, and manage recovery backups.</p>
                    </div>
                </div>

                <form action="{{ route('admin.settings.backup') }}" method="POST" class="mb-4">
                    @csrf
                    <button type="submit" class="btn-save-primary" style="background:linear-gradient(135deg, var(--accent), #059669);">
                        <i class="bi bi-cloud-upload-fill"></i> Create Instant Database Backup Now
                    </button>
                </form>

                <h5 class="fw-bold mb-3" style="color:var(--text-primary);font-size:1.05rem;">
                    <i class="bi bi-clock-history me-1" style="color:var(--primary-light);"></i> Backup Archives History
                </h5>

                @forelse ($backupLogs as $backup)
                    <div class="backup-log-card">
                        <div>
                            <div class="backup-filename"><i class="bi bi-file-earmark-zip me-1" style="color:var(--primary-light);"></i> {{ $backup->filename }}</div>
                            <div class="backup-meta">
                                Created: <strong>{{ $backup->created_at->format('M d, Y — H:i A') }}</strong> • Size: <strong>{{ $backup->file_size }}</strong>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge" style="background:rgba(16,185,129,0.18);color:#34d399;border:1px solid rgba(16,185,129,0.3);padding:6px 12px;border-radius:20px;font-size:0.78rem;">
                                <i class="bi bi-check-circle-fill me-1"></i> {{ ucfirst($backup->status) }}
                            </span>
                            <a href="{{ route('admin.settings.backup.download', $backup) }}" class="btn btn-sm" style="background:rgba(99,102,241,0.15);color:var(--primary-light);border-radius:6px;padding:6px 12px;font-weight:600;" title="Download Backup Archive">
                                <i class="bi bi-download me-1"></i> Download
                            </a>
                            <form action="{{ route('admin.settings.backup.delete', $backup) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this backup archive?');" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:6px;padding:6px 10px;" title="Delete Backup Archive">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4" style="color:var(--text-muted);opacity:0.7;">
                        <i class="bi bi-database-exclamation" style="font-size:40px;"></i>
                        <p class="mt-2 fw-semibold">No backup snapshots generated yet</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
