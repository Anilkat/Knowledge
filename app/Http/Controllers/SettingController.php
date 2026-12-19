<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\BackupLog;
use App\Models\Fine;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Show settings dashboard
     */
    public function index()
    {
        $generalSettings = Setting::where('group', 'general')->get()->keyBy('key');
        $loanSettings = Setting::where('group', 'loans')->get()->keyBy('key');
        $fineSettings = Setting::where('group', 'fines')->get()->keyBy('key');
        $notificationSettings = Setting::where('group', 'notifications')->get()->keyBy('key');
        $integrationSettings = Setting::where('group', 'integrations')->get()->keyBy('key');
        $backupSettings = Setting::where('group', 'backup')->get()->keyBy('key');

        $backupLogs = BackupLog::latest('created_at')->limit(10)->get();

        return view('admin.settings.index', compact(
            'generalSettings',
            'loanSettings',
            'fineSettings',
            'notificationSettings',
            'integrationSettings',
            'backupSettings',
            'backupLogs'
        ));
    }

    /**
     * Update general settings
     */
    public function updateGeneral(Request $request)
    {
        $validated = $request->validate([
            'library_name' => 'required|string',
            'library_address' => 'required|string',
            'library_phone' => 'required|string',
            'library_email' => 'required|email',
            'working_hours' => 'required|string',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value, 'string', 'general');
        }

        return redirect()->back()->with('success', 'General settings updated.');
    }

    /**
     * Update loan settings
     */
    public function updateLoans(Request $request)
    {
        $validated = $request->validate([
            'default_loan_duration' => 'required|integer|min:1',
            'max_books_per_member' => 'required|integer|min:1',
            'max_renewal_count' => 'required|integer|min:0',
            'renewal_days' => 'required|integer|min:1',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value, 'integer', 'loans');
        }

        return redirect()->back()->with('success', 'Loan settings updated.');
    }

    /**
     * Update fine settings
     */
    public function updateFines(Request $request)
    {
        $validated = $request->validate([
            'fine_per_day' => 'required|numeric|min:0',
            'grace_period_days' => 'required|integer|min:0',
            'max_fine_amount' => 'required|numeric|min:0',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value, 'numeric', 'fines');
        }

        // Also synchronize fine_rate with fine_per_day
        Setting::set('fine_rate', $validated['fine_per_day'], 'numeric', 'fines');

        // Automatically recalculate all unpaid fines for student and staff based on due dates
        $recalculated = Fine::recalculateAllFines();

        return redirect()->back()->with('success', "Fine settings updated. {$recalculated} student and staff fine record(s) automatically updated based on due date.");
    }

    /**
     * Update notification settings
     */
    public function updateNotifications(Request $request)
    {
        $request->merge([
            'enable_email_notifications' => $request->boolean('enable_email_notifications'),
            'enable_sms_notifications' => $request->boolean('enable_sms_notifications'),
        ]);

        $validated = $request->validate([
            'enable_email_notifications' => 'nullable|boolean',
            'enable_sms_notifications' => 'nullable|boolean',
            'twilio_account_sid' => 'nullable|string',
            'twilio_auth_token' => 'nullable|string',
            'smtp_host' => 'nullable|string',
            'smtp_port' => 'nullable|integer',
            'smtp_username' => 'nullable|string',
            'smtp_password' => 'nullable|string',
        ]);

        $validated['enable_email_notifications'] = $request->boolean('enable_email_notifications');
        $validated['enable_sms_notifications'] = $request->boolean('enable_sms_notifications');

        foreach ($validated as $key => $value) {
            Setting::set($key, $value, is_bool($value) ? 'boolean' : 'string', 'notifications');
        }

        return redirect()->back()->with('success', 'Notification settings updated.');
    }

    /**
     * Update integration settings
     */
    public function updateIntegrations(Request $request)
    {
        $request->merge([
            'isbn_api_enabled' => $request->boolean('isbn_api_enabled'),
        ]);

        $validated = $request->validate([
            'openai_api_key' => 'nullable|string',
            'barcode_scanner_type' => 'nullable|string',
            'isbn_api_enabled' => 'nullable|boolean',
        ]);

        $validated['isbn_api_enabled'] = $request->boolean('isbn_api_enabled');

        foreach ($validated as $key => $value) {
            Setting::set($key, $value, is_bool($value) ? 'boolean' : 'string', 'integrations');
        }

        return redirect()->back()->with('success', 'Integration settings updated.');
    }

    /**
     * Trigger manual backup
     */
    public function backup(Request $request, BackupService $backupService)
    {
        try {
            $backup = $backupService->createBackup('manual');

            return redirect()->back()->with('success', "Database backup created successfully ({$backup->file_size}).");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    /**
     * Download backup
     */
    public function downloadBackup($id, BackupService $backupService)
    {
        $backup = BackupLog::find($id);

        if (!$backup) {
            return redirect()->back()->with('error', 'Backup record not found.');
        }

        try {
            $filePath = $backupService->resolveOrGenerateZip($backup);

            if (!file_exists($filePath)) {
                return redirect()->back()->with('error', 'Backup file could not be found or generated.');
            }

            return response()->download($filePath, $backup->filename, [
                'Content-Type' => 'application/zip',
                'Content-Disposition' => 'attachment; filename="' . $backup->filename . '"'
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Download failed: ' . $e->getMessage());
        }
    }

    /**
     * Delete backup
     */
    public function deleteBackup($id)
    {
        $backup = BackupLog::find($id);

        if ($backup) {
            $possiblePaths = [
                storage_path('app/' . $backup->path),
                storage_path('app/backups/' . $backup->filename),
                storage_path('backups/' . $backup->filename),
                $backup->path,
            ];

            foreach ($possiblePaths as $p) {
                if (!empty($p) && file_exists($p)) {
                    @unlink($p);
                }
            }

            $backup->delete();
        }

        return redirect()->back()->with('success', 'Backup archive deleted successfully.');
    }
}
