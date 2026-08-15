<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Academic Structure
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('code')->unique();
            $table->integer('duration_years');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "First Semester"
            $table->integer('order_index');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->onDelete('cascade');
            $table->foreignId('semester_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('code')->unique();
            $table->integer('credits')->default(3);
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Staff Course Assignment
        Schema::create('staff_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        // 3. Learning Resources
        Schema::create('learning_resources', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('resource_code')->unique();
            $table->text('description')->nullable();
            $table->string('type'); // Notes, Assignments, Question Papers, etc.
            
            $table->foreignId('faculty_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('program_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('semester_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('course_id')->nullable()->constrained()->onDelete('set null');
            
            $table->string('subject')->nullable();
            $table->string('academic_year')->nullable();
            $table->string('section')->nullable();
            $table->string('batch')->nullable();
            
            $table->string('visibility')->default('Course'); // Public, Faculty, Department, Program, Semester, Course, Selected
            
            $table->string('file_path')->nullable();
            $table->string('file_type')->nullable(); // pdf, docx, mp4
            $table->integer('file_size')->nullable(); // in KB
            $table->string('external_url')->nullable();
            
            $table->text('keywords')->nullable();
            $table->text('tags')->nullable();
            
            $table->date('publish_date')->nullable();
            $table->date('expiry_date')->nullable();
            
            $table->boolean('allow_download')->default(true);
            $table->boolean('allow_preview')->default(true);
            $table->boolean('require_login')->default(true);
            
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
            
            $table->integer('view_count')->default(0);
            $table->integer('download_count')->default(0);
            
            $table->timestamps();
            $table->softDeletes();
        });

        // 4. Assignments
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('semester_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            
            $table->decimal('total_marks', 5, 2)->nullable();
            $table->decimal('passing_marks', 5, 2)->nullable();
            
            $table->dateTime('due_date')->nullable();
            $table->dateTime('submission_deadline')->nullable();
            $table->boolean('allow_late_submission')->default(false);
            $table->integer('max_attempts')->default(1);
            
            $table->string('attachment_path')->nullable();
            
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        // 5. Assignment Submissions
        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            
            $table->string('file_path')->nullable();
            $table->text('submission_text')->nullable();
            $table->dateTime('submitted_at');
            $table->integer('attempt_number')->default(1);
            
            $table->decimal('marks_obtained', 5, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->foreignId('graded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->dateTime('graded_at')->nullable();
            
            $table->string('status')->default('pending'); // pending, graded, returned
            $table->timestamps();
            $table->softDeletes();
        });

        // 6. Announcements
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('program_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('semester_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->nullable()->constrained()->onDelete('cascade');
            
            $table->string('priority')->default('normal'); // normal, high, urgent
            $table->date('expiry_date')->nullable();
            $table->string('attachment_path')->nullable();
            
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        // 7. Student Interactions
        Schema::create('student_resource_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_resource_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('view_duration_seconds')->nullable();
            $table->timestamps();
        });

        Schema::create('student_downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_resource_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_downloads');
        Schema::dropIfExists('student_resource_views');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('learning_resources');
        Schema::dropIfExists('staff_courses');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('semesters');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('faculties');
    }
};
