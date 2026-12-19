<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    public const PROGRAMS = [
        'Computer Science & Engineering',
        'Diploma in Computer Engineering',
        'Diploma in Electrical Engineering',
        'Diploma in Electronics Engineering',
        'Diploma in Civil Engineering',
        'Diploma in Pharmacy',
        'Diploma In Pharmacy',
        'Pre Diploma in Automobile Engineering',
        'Diploma in Diagnostic Radiography (X-RAy)',
        'Diploma in Diagnostic Radiography (x-ray)',
        'Pre Diploma in Civil Engineering',
        'Pre Diploma in Electrical Engineering',
        'Pre Diploma in Electronics Engineering',
        'Pre Diploma in Mechanical Engineering',
        'Pre Diploma in Refrigeration & Air-Conditioning Engineering',
        'Pre Diploma In Refrigeration & Air-Conditioning Engineering',
        'Diploma in Mechanical Engineering',
        'Pre-Diploma in Computer Application & Secretarial Management',
    ];

    public const SEMESTERS = [
        '1st Semester',
        '2nd Semester',
        '3rd Semester',
        '4th Semester',
        '5th Semester',
        '6th Semester',
    ];

    /**
     * Get active programs dynamically from the programs database table.
     */
    public static function getPrograms(): array
    {
        try {
            $dbNames = Program::orderBy('name')->pluck('name')->toArray();
            if (!empty($dbNames)) {
                return array_values(array_unique(array_merge($dbNames, self::PROGRAMS)));
            }
        } catch (\Throwable $e) {}

        return self::PROGRAMS;
    }

    protected $fillable = [
        'user_id', 'student_id', 'name', 'department', 'faculty', 
        'semester', 'email', 'phone', 'address', 'photo', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if student is enrolled in Civil Engineering.
     */
    public function isCivilEngineering(): bool
    {
        return str_contains(strtolower($this->department ?? ''), 'civil');
    }

    /**
     * Check if student is enrolled in Computer Science / Computer Engineering.
     */
    public function isComputerEngineering(): bool
    {
        $dept = strtolower($this->department ?? '');
        return str_contains($dept, 'computer') || str_contains($dept, 'software') || str_contains($dept, 'information') || str_contains($dept, 'secretarial');
    }

    /**
     * Get the resolved Program model for this student.
     */
    public function enrolledProgram(): ?Program
    {
        $dept = trim($this->department ?? '');
        if (empty($dept)) {
            return null;
        }

        // Exact match
        $program = Program::where('name', $dept)->first();
        if ($program) {
            return $program;
        }

        // If civil engineering student, look for civil engineering program
        if ($this->isCivilEngineering()) {
            return Program::where('name', 'like', '%Civil%')->first();
        }

        return Program::where('name', 'like', "%{$dept}%")->first();
    }

    /**
     * Get the resolved Department model for this student.
     */
    public function enrolledDepartment(): ?Department
    {
        $program = $this->enrolledProgram();
        if ($program && $program->department) {
            return $program->department;
        }

        $dept = trim($this->department ?? '');
        if (empty($dept)) {
            return null;
        }

        if ($this->isCivilEngineering() || str_contains(strtolower($dept), 'eng') || str_contains(strtolower($dept), 'civil') || str_contains(strtolower($dept), 'comp') || str_contains(strtolower($dept), 'electr') || str_contains(strtolower($dept), 'mech') || str_contains(strtolower($dept), 'refrigeration') || str_contains(strtolower($dept), 'secretarial')) {
            return Department::where('name', 'Engineering')->first();
        }

        if (str_contains(strtolower($dept), 'health') || str_contains(strtolower($dept), 'pharm')) {
            return Department::where('name', 'Health')->first();
        }

        return Department::where('name', 'like', "%{$dept}%")->first() ?? Department::where('name', 'Engineering')->first();
    }
}

