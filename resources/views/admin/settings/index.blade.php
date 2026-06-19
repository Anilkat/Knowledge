@extends('layouts.admin')

@section('page-title', 'System Settings')

@section('extra-css')
<style>
    .tabs-nav {
        background: var(--glass);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        overflow: hidden;
    }

    .nav-tabs {
        border-bottom: none;
    }

    .nav-link {
        color: #a0a0a0;
        border-bottom: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .nav-link:hover {
        color: var(--primary);
    }

    .nav-link.active {
        color: var(--primary);
        border-bottom-color: var(--primary);
        background: rgba(102, 126, 234, 0.1);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        color: #e0e0e0;
        margin-bottom: 8px;
    }

    .form-control {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #e0e0e0;
        padding: 10px 15px;
        border-radius: 6px;
    }

    .form-control:focus {
        background: rgba(255, 255, 255, 0.08);
        border-color: var(--primary);
        color: #e0e0e0;
    }

    .form-control::placeholder {
        color: #7a7a7a;
    }

    .setting-section {
        margin-bottom: 30px;
    }

    .setting-section h5 {
        color: var(--primary);
        margin-bottom: 15px;
        font-weight: 600;
    }

    .backup-card {
        background: var(--glass);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 10px;
    }

    .backup-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .backup-date {
        color: #a0a0a0;
        font-size: 0.9rem;
    }

    .color-picker-input {
        width: 60px;
        height: 40px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 6px;
        cursor: pointer;
    }
</style>
@endsection

@section('content')
<div class="content-card">
    <!-- Tab Navigation -->
    <ul class="nav nav-tabs tabs-nav" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#general">
                <i class="bi bi-gear"></i> General
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#loans">
                <i class="bi bi-book"></i> Loan Rules
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#fines">
                <i class="bi bi-cash-coin"></i> Fines
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#notifications">
                <i class="bi bi-bell"></i> Notifications
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#integrations">
                <i class="bi bi-plug"></i> Integrations
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#backup">
                <i class="bi bi-cloud-check"></i> Backup
            </a>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content mt-4">
        <!-- General Settings -->
        <div class="tab-pane fade show active" id="general">
            <form action="{{ route('admin.settings.general') }}" method="POST">
                @csrf
                <div class="setting-section">
                    <h5>Library Information</h5>

                    <div class="form-group">
                        <label class="form-label">Library Name</label>
                        <input type="text" name="library_name" class="form-control" placeholder="Knowledge Library" value="{{ old('library_name', $generalSettings->get('library_name')?->castValue() ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Address</label>
                        <input type="text" name="library_address" class="form-control" placeholder="Enter library address" value="{{ old('library_address', $generalSettings->get('library_address')?->castValue() ?? '') }}">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Phone</label>
                                <input type="text" name="library_phone" class="form-control" placeholder="Contact number" value="{{ old('library_phone', $generalSettings->get('library_phone')?->castValue() ?? '') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="library_email" class="form-control" placeholder="contact@library.edu" value="{{ old('library_email', $generalSettings->get('library_email')?->castValue() ?? '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Working Hours</label>
                        <input type="text" name="working_hours" class="form-control" placeholder="e.g., Mon-Fri: 9AM-6PM, Sat: 10AM-4PM" value="{{ old('working_hours', $generalSettings->get('working_hours')?->castValue() ?? '') }}">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Loan Settings -->
        <div class="tab-pane fade" id="loans">
            <form action="{{ route('admin.settings.loans') }}" method="POST">
                @csrf
                <div class="setting-section">
                    <h5>Loan Configuration</h5>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Default Loan Duration (days)</label>
                                <input type="number" name="default_loan_duration" class="form-control" min="1" value="{{ old('default_loan_duration', $loanSettings->get('default_loan_duration')?->castValue() ?? 14) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Max Books Per Member</label>
                                <input type="number" name="max_books_per_member" class="form-control" min="1" value="{{ old('max_books_per_member', $loanSettings->get('max_books_per_member')?->castValue() ?? 5) }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Max Renewal Count</label>
                                <input type="number" name="max_renewal_count" class="form-control" min="0" value="{{ old('max_renewal_count', $loanSettings->get('max_renewal_count')?->castValue() ?? 2) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Renewal Period (days)</label>
                                <input type="number" name="renewal_days" class="form-control" min="1" value="{{ old('renewal_days', $loanSettings->get('renewal_days')?->castValue() ?? 7) }}">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Fine Settings -->
        <div class="tab-pane fade" id="fines">
            <form action="{{ route('admin.settings.fines') }}" method="POST">
                @csrf
                <div class="setting-section">
                    <h5>Fine Configuration</h5>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Fine Per Day (₹)</label>
                                <input type="number" name="fine_per_day" class="form-control" step="0.01" min="0" value="{{ old('fine_per_day', $fineSettings->get('fine_per_day')?->castValue() ?? 5) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Grace Period (days)</label>
                                <input type="number" name="grace_period_days" class="form-control" min="0" value="{{ old('grace_period_days', $fineSettings->get('grace_period_days')?->castValue() ?? 0) }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Maximum Fine Amount (₹)</label>
                        <input type="number" name="max_fine_amount" class="form-control" step="0.01" min="0" value="{{ old('max_fine_amount', $fineSettings->get('max_fine_amount')?->castValue() ?? 500) }}">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Notification Settings -->
        <div class="tab-pane fade" id="notifications">
            <form action="{{ route('admin.settings.notifications') }}" method="POST">
                @csrf
                <div class="setting-section">
                    <h5>Notification Channels</h5>

                    <div class="form-group form-check">
                        <input type="checkbox" name="enable_email_notifications" class="form-check-input" id="emailCheck">
                        <label class="form-check-label" for="emailCheck">Enable Email Notifications</label>
                    </div>

                    <div class="form-group form-check">
                        <input type="checkbox" name="enable_sms_notifications" class="form-check-input" id="smsCheck">
                        <label class="form-check-label" for="smsCheck">Enable SMS Notifications</label>
                    </div>

                    <h5 class="mt-4">SMTP Configuration</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">SMTP Host</label>
                                <input type="text" name="smtp_host" class="form-control" placeholder="smtp.gmail.com">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">SMTP Port</label>
                                <input type="number" name="smtp_port" class="form-control" placeholder="587">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Integration Settings -->
        <div class="tab-pane fade" id="integrations">
            <form action="{{ route('admin.settings.integrations') }}" method="POST">
                @csrf
                <div class="setting-section">
                    <h5>API Integrations</h5>

                    <div class="form-group">
                        <label class="form-label">OpenAI API Key</label>
                        <input type="password" name="openai_api_key" class="form-control" placeholder="sk-...">
                        <small class="text-muted">Used for AI chatbot and recommendations</small>
                    </div>

                    <h5 class="mt-4">Barcode Scanner</h5>
                    <div class="form-group">
                        <label class="form-label">Scanner Type</label>
                        <select name="barcode_scanner_type" class="form-control">
                            <option value="">Select type...</option>
                            <option value="usb">USB Scanner</option>
                            <option value="camera">Camera/Webcam</option>
                            <option value="both">Both</option>
                        </select>
                    </div>

                    <div class="form-group form-check">
                        <input type="checkbox" name="isbn_api_enabled" class="form-check-input" id="isbnCheck">
                        <label class="form-check-label" for="isbnCheck">Enable ISBN Auto-fill (Open Library API)</label>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Backup Settings -->
        <div class="tab-pane fade" id="backup">
            <div class="setting-section">
                <h5>Backup Management</h5>

                <form action="{{ route('admin.settings.backup') }}" method="POST" class="mb-4">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-cloud-upload"></i> Create Backup Now
                    </button>
                </form>

                <h5 class="mt-4">Recent Backups</h5>
                @forelse ($backupLogs as $backup)
                    <div class="backup-card">
                        <div class="backup-info">
                            <div>
                                <strong>{{ $backup->filename }}</strong>
                                <div class="backup-date">
                                    {{ $backup->created_at->format('M d, Y H:i') }} • {{ $backup->file_size }}
                                </div>
                            </div>
                            <div>
                                <span class="badge {{ $backup->status === 'completed' ? 'badge-success' : 'badge-warning' }}">
                                    {{ ucfirst($backup->status) }}
                                </span>
                                <a href="{{ route('admin.settings.backup.download', $backup) }}" class="btn btn-sm btn-outline-primary ms-2">
                                    <i class="bi bi-download"></i>
                                </a>
                                <form action="{{ route('admin.settings.backup.delete', $backup) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this backup?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">No backups yet</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection
