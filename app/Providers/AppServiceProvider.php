<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        try {
            // Configure Password Reset URL generator using dynamic host/port
            \Illuminate\Auth\Notifications\ResetPassword::createUrlUsing(function ($user, string $token) {
                return url("/password/reset/{$token}?email=" . urlencode($user->email));
            });

            // Dynamically load mail settings from database settings table if configured (cached 5 min)
            $smtpSettings = \Illuminate\Support\Facades\Cache::remember('app_smtp_settings_v1', 300, function () {
                if (!\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                    return null;
                }

                return [
                    'host' => \App\Models\Setting::get('smtp_host'),
                    'port' => \App\Models\Setting::get('smtp_port'),
                    'user' => \App\Models\Setting::get('smtp_username'),
                    'pass' => \App\Models\Setting::get('smtp_password'),
                ];
            });

            if ($smtpSettings && !empty($smtpSettings['host']) && !empty($smtpSettings['user']) && $smtpSettings['user'] !== 'your-gmail-address@gmail.com') {
                config([
                    'mail.default' => 'smtp',
                    'mail.mailers.smtp.host' => $smtpSettings['host'],
                    'mail.mailers.smtp.port' => $smtpSettings['port'] ?: 587,
                    'mail.mailers.smtp.username' => $smtpSettings['user'],
                    'mail.mailers.smtp.password' => $smtpSettings['pass'],
                    'mail.from.address' => $smtpSettings['user'],
                ]);
            }

            // Fallback protection: if SMTP credentials in config are still the dummy placeholders,
            // switch default mailer to 'log' so it writes to laravel.log instead of throwing a fatal 535 BadCredentials error
            if (config('mail.default') === 'smtp') {
                $currentSmtpUser = config('mail.mailers.smtp.username');
                $currentSmtpPass = config('mail.mailers.smtp.password');
                if (
                    empty($currentSmtpUser) ||
                    $currentSmtpUser === 'your-gmail-address@gmail.com' ||
                    empty($currentSmtpPass) ||
                    $currentSmtpPass === 'your-app-password' ||
                    str_contains($currentSmtpPass, 'your-') ||
                    strlen(str_replace(' ', '', $currentSmtpPass)) < 16
                ) {
                    config(['mail.default' => 'log']);
                }
            }

            \Illuminate\Support\Facades\Cache::remember('app_schema_ensured_v1', 3600, function () {
                if (\Illuminate\Support\Facades\Schema::hasTable('reservations')) {
                    \Illuminate\Support\Facades\Schema::table('reservations', function ($table) {
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('reservations', 'book_copy_id')) {
                            $table->foreignId('book_copy_id')->nullable()->after('book_id')->constrained('book_copies')->nullOnDelete();
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('reservations', 'notified_at')) {
                            $table->timestamp('notified_at')->nullable()->after('status');
                        }
                    });
                }

                if (\Illuminate\Support\Facades\Schema::hasTable('borrowings')) {
                    \Illuminate\Support\Facades\Schema::table('borrowings', function ($table) {
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('borrowings', 'renewal_count')) {
                            $table->unsignedInteger('renewal_count')->default(0)->after('status');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('borrowings', 'renewal_status')) {
                            $table->string('renewal_status')->nullable()->after('renewal_count');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('borrowings', 'renewal_requested_at')) {
                            $table->timestamp('renewal_requested_at')->nullable()->after('renewal_status');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('borrowings', 'renewal_reviewed_at')) {
                            $table->timestamp('renewal_reviewed_at')->nullable()->after('renewal_requested_at');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('borrowings', 'renewal_reviewed_by')) {
                            $table->unsignedBigInteger('renewal_reviewed_by')->nullable()->after('renewal_reviewed_at');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('borrowings', 'renewal_note')) {
                            $table->string('renewal_note')->nullable()->after('renewal_reviewed_by');
                        }
                    });
                }

                if (\Illuminate\Support\Facades\Schema::hasTable('users')) {
                    \Illuminate\Support\Facades\Schema::table('users', function ($table) {
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'phone')) {
                            $table->string('phone')->nullable()->after('email');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'photo')) {
                            $table->string('photo')->nullable()->after('phone');
                        }
                    });
                }

                if (\Illuminate\Support\Facades\Schema::hasTable('departments') && \Illuminate\Support\Facades\Schema::hasTable('programs')) {
                    $engDept = \App\Models\Department::firstOrCreate(
                        ['name' => 'Engineering'],
                        ['code' => 'ENG', 'description' => 'Department of Engineering']
                    );
                    \App\Models\Program::firstOrCreate(
                        ['name' => 'Diploma in Electronics Engineering'],
                        ['code' => 'DEX', 'department_id' => $engDept->id, 'duration_years' => 3]
                    );

                    $preDiplomaList = [
                        ['name' => 'Pre Diploma in Electrical Engineering', 'code' => 'PDEE', 'duration_years' => 2],
                        ['name' => 'Pre Diploma in Electronics Engineering', 'code' => 'PDEX', 'duration_years' => 2],
                        ['name' => 'Pre Diploma in Mechanical Engineering', 'code' => 'PDME', 'duration_years' => 2],
                        ['name' => 'Pre Diploma in Refrigeration & Air-Conditioning Engineering', 'code' => 'PDRAC', 'duration_years' => 2],
                        ['name' => 'Pre-Diploma in Computer Application & Secretarial Management', 'code' => 'PDCASM', 'duration_years' => 2],
                    ];

                    // Remove legacy typo program if it exists
                    \App\Models\Program::withTrashed()
                        ->where('code', 'PDCSM')
                        ->orWhere('name', 'Pre-Diploma in Compuer Application & Secretarial Management')
                        ->forceDelete();

                    foreach ($preDiplomaList as $pItem) {
                        $pModel = \App\Models\Program::where('name', $pItem['name'])->first();
                        if ($pModel) {
                            if ($pModel->department_id !== $engDept->id) {
                                $pModel->update(['department_id' => $engDept->id]);
                            }
                        } else {
                            \App\Models\Program::firstOrCreate(
                                ['code' => $pItem['code']],
                                [
                                    'name' => $pItem['name'],
                                    'department_id' => $engDept->id,
                                    'duration_years' => $pItem['duration_years'],
                                ]
                            );
                        }
                    }

                    \App\Support\AcademicProgramManager::ensureAllAcademicStructure();
                }

                return true;
            });
        } catch (\Throwable $e) {
            // Ignore if columns exist or during DB migrations
        }
    }
}
