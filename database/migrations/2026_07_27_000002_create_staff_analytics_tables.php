<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->date('date');
            $table->string('status'); // present, absent, late, excused
            $table->text('remarks')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            // A student can only have one attendance record per course per day
            $table->unique(['course_id', 'student_id', 'date']);
        });

        Schema::create('student_performances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('semester_id')->nullable()->constrained()->onDelete('cascade');
            
            $table->decimal('gpa', 4, 2)->nullable();
            $table->integer('total_attendance_percentage')->nullable();
            $table->integer('assignments_completed')->default(0);
            $table->text('faculty_notes')->nullable();
            
            $table->timestamps();
            
            $table->unique(['student_id', 'course_id']);
        });

        Schema::create('question_banks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->text('question');
            $table->string('type'); // multiple_choice, essay, short_answer
            $table->json('options')->nullable(); // For MCQ
            $table->text('correct_answer')->nullable();
            $table->integer('marks')->default(1);
            $table->string('difficulty_level')->default('medium'); // easy, medium, hard
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_banks');
        Schema::dropIfExists('student_performances');
        Schema::dropIfExists('attendances');
    }
};
