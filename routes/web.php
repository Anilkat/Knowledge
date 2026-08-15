<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CirculationController;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\UserApprovalController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\MemberVerificationController;

// Public Member QR Code Verification
Route::get('/verify/member/{code}', [MemberVerificationController::class, 'verify'])->name('members.verify');

// Storage fallback route for Windows when symlinks fail
Route::get('/storage/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);
    if (!file_exists($fullPath)) {
        abort(404);
    }
    return response(file_get_contents($fullPath))
        ->header('Content-Type', \Illuminate\Support\Facades\File::mimeType($fullPath));
})->where('path', '.*');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset
Route::get('/password/reset', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/password/email', [AuthController::class, 'sendPasswordResetLink'])->name('password.email');
Route::get('/password/reset/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/password/reset', [AuthController::class, 'resetPassword'])->name('password.update');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Approval Pending
    Route::get('/approval-pending', [AuthController::class, 'approvalPending'])->name('approval.pending');

    Route::middleware(['approved'])->group(function () {
        // Dashboard & Global Search
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/realtime', [DashboardController::class, 'getRealtimeData'])->name('dashboard.realtime');
        Route::get('/search', [GlobalSearchController::class, 'search'])->name('global.search');
        Route::get('/api/search/suggest', [GlobalSearchController::class, 'suggest'])->name('global.search.suggest');
        Route::get('/api/members/barcode-lookup', [MemberVerificationController::class, 'lookup'])->name('members.barcode-lookup');

    // Books
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/api/books/barcode-lookup', [BookController::class, 'barcodeLookup'])->name('books.barcode-lookup');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::post('/books/ocr-scan', [BookController::class, 'ocrScan'])->name('books.ocr');
    Route::post('/books/bulk-import', [BookController::class, 'bulkImport'])->name('books.bulk-import');
    Route::put('/books/copies/{copy}/status', [BookController::class, 'updateCopyStatus'])->name('books.copies.status');

    // Circulation
    Route::get('/circulation', [CirculationController::class, 'index'])->name('circulation.index');
    Route::post('/circulation/issue', [CirculationController::class, 'issueBook'])->name('circulation.issue');
    Route::post('/circulation/return', [CirculationController::class, 'returnBook'])->name('circulation.return');
    Route::post('/circulation/renew', [CirculationController::class, 'renewBook'])->name('circulation.renew');
    Route::post('/circulation/reserve', [CirculationController::class, 'reserveBook'])->name('circulation.reserve');
    Route::post('/circulation/cancel-reservation', [CirculationController::class, 'cancelReservation'])->name('circulation.cancel-reservation');
    Route::post('/circulation/predict', [CirculationController::class, 'predictLateReturn'])->name('circulation.predict');

    // Research Papers
    Route::get('/research', [ResearchController::class, 'index'])->name('research.index');
    Route::get('/research/create', [ResearchController::class, 'create'])->name('research.create');
    Route::post('/research', [ResearchController::class, 'store'])->name('research.store');
    Route::get('/research/{researchPaper}', [ResearchController::class, 'show'])->name('research.show');
    Route::get('/research/{researchPaper}/download', [ResearchController::class, 'download'])->name('research.download');

    // Chatbot
    Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot/query', [ChatbotController::class, 'query'])->name('chatbot.query');

    // Admin - User Approvals & Management
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        // Users — static routes MUST come before {user} wildcard routes
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/pending', [UserApprovalController::class, 'pending'])->name('users.pending');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::get('/users/export/{format}', [UserController::class, 'export'])->name('users.export');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::post('/users/bulk-approve', [UserApprovalController::class, 'bulkApprove'])->name('users.bulk-approve');
        Route::post('/users/bulk-delete', [UserController::class, 'bulkDelete'])->name('users.bulk-delete');
        // Dynamic {user} routes below
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/dashboard', [DashboardController::class, 'viewAs'])->name('users.dashboard');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/{user}/approve', [UserApprovalController::class, 'approve'])->name('users.approve');
        Route::post('/users/{user}/reject', [UserApprovalController::class, 'reject'])->name('users.reject');
        Route::post('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
        Route::post('/users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

        // Categories
        Route::resource('categories', CategoryController::class)->names('categories');
        Route::post('/categories/reorder', [CategoryController::class, 'reorder'])->name('categories.reorder');

        // Authors
        Route::resource('authors', AuthorController::class)->names('author');

        // Publishers
        Route::resource('publishers', PublisherController::class)->names('publisher');

        // Storage Locations
        Route::resource('locations', LocationController::class)->names('location');

        // Reports
        Route::get('/reports/issues', [ReportController::class, 'issues'])->name('reports.issues');
        Route::get('/reports/overdue', [ReportController::class, 'overdue'])->name('reports.overdue');
        Route::post('/reports/overdue/{borrowing}/notify', [ReportController::class, 'sendOverdueNotification'])->name('reports.overdue.notify');
        Route::get('/reports/popular', [ReportController::class, 'popular'])->name('reports.popular');
        Route::get('/reports/members', [ReportController::class, 'members'])->name('reports.members');
        Route::get('/reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
        Route::get('/reports/fines', [ReportController::class, 'fines'])->name('reports.fines');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

        // Transactions
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
        Route::get('/transactions/realtime', [TransactionController::class, 'realtime'])->name('transactions.realtime');

        // Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings/general', [SettingController::class, 'updateGeneral'])->name('settings.general');
        Route::post('/settings/loans', [SettingController::class, 'updateLoans'])->name('settings.loans');
        Route::post('/settings/fines', [SettingController::class, 'updateFines'])->name('settings.fines');
        Route::post('/settings/notifications', [SettingController::class, 'updateNotifications'])->name('settings.notifications');
        Route::post('/settings/integrations', [SettingController::class, 'updateIntegrations'])->name('settings.integrations');
        Route::post('/settings/backup', [SettingController::class, 'backup'])->name('settings.backup');
        Route::get('/settings/backup/{id}/download', [SettingController::class, 'downloadBackup'])->name('settings.backup.download');
        Route::delete('/settings/backup/{id}', [SettingController::class, 'deleteBackup'])->name('settings.backup.delete');
        // System Activities
        Route::get('/activities', [\App\Http\Controllers\ActivityController::class, 'index'])->name('activities.index');
    });
    });
});
