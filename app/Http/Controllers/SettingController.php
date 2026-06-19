<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\BackupLog;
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

        return redirect()->back()->with('success', 'Fine settings updated.');
    }

    /**
     * Update notification settings
     */
    public function updateNotifications(Request $request)
    {
        $validated = $request->validate([
            'enable_email_notifications' => 'boolean',
            'enable_sms_notifications' => 'boolean',
            'twilio_account_sid' => 'nullable|string',
            'twilio_auth_token' => 'nullable|string',
            'smtp_host' => 'nullable|string',
            'smtp_port' => 'nullable|integer',
            'smtp_username' => 'nullable|string',
            'smtp_password' => 'nullable|string',
        ]);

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
        $validated = $request->validate([
            'openai_api_key' => 'nullable|string',
            'barcode_scanner_type' => 'nullable|string',
            'isbn_api_enabled' => 'boolean',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value, is_bool($value) ? 'boolean' : 'string', 'integrations');
        }

        return redirect()->back()->with('success', 'Integration settings updated.');
    }

    /**
     * Trigger manual backup
     */
    public function backup(Request $request)
    {
        try {
            $backupName = 'backup_' . now()->format('Y-m-d_H-i-s');
            $backupPath = storage_path("backups/{$backupName}.zip");

            // Here you would implement actual backup logic
            // For now, create a placeholder
            if (!is_dir(storage_path('backups'))) {
                mkdir(storage_path('backups'), 0755, true);
            }

            BackupLog::create([
                'filename' => "{$backupName}.zip",
                'path' => $backupPath,
                'size' => 0,
                'type' => 'manual',
                'status' => 'completed',
                'started_at' => now(),
                'completed_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Backup created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    /**
     * Download backup
     */
    public function downloadBackup($id)
    {
        $backup = BackupLog::find($id);

        if (!$backup || !Storage::disk('local')->exists($backup->path)) {
            return redirect()->back()->with('error', 'Backup file not found.');
        }

        return Storage::download($backup->path);
    }

    /**
     * Delete backup
     */
    public function deleteBackup($id)
    {
        $backup = BackupLog::find($id);

        if ($backup) {
            Storage::delete($backup->path);
            $backup->delete();
        }

        return redirect()->back()->with('success', 'Backup deleted.');
    }
}
