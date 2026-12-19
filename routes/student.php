<?php

use Illuminate\Support\Facades\Route;

// All routes in this file are prefixed with 'student' and have the 'student.' name prefix.
// Middleware 'auth', 'approved' are applied via the route loading configuration in bootstrap/app.php

Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('index');

// Module 1: Academic Program & Curriculum
Route::get('/program', [\App\Http\Controllers\Student\ProgramController::class, 'index'])->name('program.index');
Route::get('/program/{program}', [\App\Http\Controllers\Student\ProgramController::class, 'show'])->name('program.show');

// Module 2: Profile
Route::get('/profile', [\App\Http\Controllers\Student\ProfileController::class, 'index'])->name('profile');


// Module 3, 4, 5: Library
Route::get('/library/borrowed', [\App\Http\Controllers\Student\LibraryController::class, 'borrowed'])->name('library.borrowed');
Route::get('/library/reserved', [\App\Http\Controllers\Student\LibraryController::class, 'reserved'])->name('library.reserved');
Route::get('/library/favorites', [\App\Http\Controllers\Student\LibraryController::class, 'favorites'])->name('library.favorites');

// Module 13: Assignments
Route::get('/assignments', [\App\Http\Controllers\Student\AssignmentController::class, 'index'])->name('assignments.index');
Route::get('/assignments/{assignment}', [\App\Http\Controllers\Student\AssignmentController::class, 'show'])->name('assignments.show');

// Module 6: Study Resources
Route::get('/study-resources', [\App\Http\Controllers\Student\StudyResourceController::class, 'index'])->name('study-resources.index');
Route::get('/study-resources/{resource}', [\App\Http\Controllers\Student\StudyResourceController::class, 'show'])->name('study-resources.show');

// Module 7: Project Repository
Route::get('/project', [\App\Http\Controllers\Student\ResearchController::class, 'index'])->name('project.index');
Route::get('/project/{paper}', [\App\Http\Controllers\Student\ResearchController::class, 'show'])->name('project.show');
Route::post('/project/{paper}/download', [\App\Http\Controllers\Student\ResearchController::class, 'download'])->name('project.download');

Route::get('/research', function (\Illuminate\Http\Request $request) {
    return redirect()->route('student.project.index', $request->query());
})->name('research.index');
Route::get('/research/{paper}', function ($paper) {
    return redirect()->route('student.project.show', $paper);
})->name('research.show');
Route::post('/research/{paper}/download', [\App\Http\Controllers\Student\ResearchController::class, 'download'])->name('research.download');

// Module 10: Downloads History
Route::get('/downloads', [\App\Http\Controllers\Student\DownloadController::class, 'index'])->name('downloads.index');

// Phase 3 Modules
Route::get('/analytics', [\App\Http\Controllers\Student\AnalyticsController::class, 'index'])->name('analytics.index');
Route::get('/calendar', [\App\Http\Controllers\Student\CalendarController::class, 'index'])->name('calendar.index');
Route::get('/forum', [\App\Http\Controllers\Student\ForumController::class, 'index'])->name('forum.index');
Route::get('/messages', [\App\Http\Controllers\Student\MessageController::class, 'index'])->name('messages.index');
Route::get('/notifications', [\App\Http\Controllers\Student\NotificationController::class, 'index'])->name('notifications.index');

// Phase 4: AI Assistant Modules
Route::get('/ai/ask', [\App\Http\Controllers\Student\AiAssistantController::class, 'askAi'])->name('ai.ask');
Route::get('/ai/summarizer', [\App\Http\Controllers\Student\AiAssistantController::class, 'summarizer'])->name('ai.summarizer');
Route::get('/ai/citation-generator', [\App\Http\Controllers\Student\AiAssistantController::class, 'citationGenerator'])->name('ai.citation-generator');
Route::get('/ai/translator', [\App\Http\Controllers\Student\AiAssistantController::class, 'translator'])->name('ai.translator');
Route::get('/ai/writing-assistant', [\App\Http\Controllers\Student\AiAssistantController::class, 'writingAssistant'])->name('ai.writing-assistant');
