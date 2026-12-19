<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Department;
use App\Models\Program;
use App\Models\Semester;
use App\Models\Course;
use App\Models\User;
use App\Models\Student;

class StudentManagementController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ensure academic structure and student cohorts are up to date
        \App\Support\AcademicProgramManager::ensureAllAcademicStructure();

        // 2. Fetch Academic Departments (Engineering and Health)
        $engDept = Department::where('name', 'Engineering')->first();
        if (!$engDept) {
            $engDept = Department::firstOrCreate(
                ['name' => 'Engineering'],
                ['code' => 'ENG', 'description' => 'Department of Engineering']
            );
        }

        $healthDept = Department::where('name', 'Health')->first();
        if (!$healthDept) {
            $healthDept = Department::firstOrCreate(
                ['name' => 'Health'],
                ['code' => 'HLT', 'description' => 'Department of Health & Medical Sciences']
            );
        }

        // 3. Fetch Academic Programs
        $engProgCivil = Program::where('department_id', $engDept->id)->where('name', 'Diploma in Civil Engineering')->first()
            ?? Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Diploma in Civil Engineering'], ['code' => 'DCE', 'duration_years' => 3]);

        $engProgMech = Program::where('department_id', $engDept->id)->where('name', 'Diploma in Mechanical Engineering')->first()
            ?? Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Diploma in Mechanical Engineering'], ['code' => 'DME', 'duration_years' => 3]);

        $engProgElec = Program::where('department_id', $engDept->id)->where('name', 'Diploma in Electrical Engineering')->first()
            ?? Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Diploma in Electrical Engineering'], ['code' => 'DEE', 'duration_years' => 3]);

        $engProgElectronics = Program::where('department_id', $engDept->id)->where('name', 'Diploma in Electronics Engineering')->first()
            ?? Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Diploma in Electronics Engineering'], ['code' => 'DEX', 'duration_years' => 3]);

        $engProgPDEE = Program::where('department_id', $engDept->id)->where('name', 'Pre Diploma in Electrical Engineering')->first()
            ?? Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Pre Diploma in Electrical Engineering'], ['code' => 'PDEE', 'duration_years' => 2]);

        $engProgPDEX = Program::where('department_id', $engDept->id)->where('name', 'Pre Diploma in Electronics Engineering')->first()
            ?? Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Pre Diploma in Electronics Engineering'], ['code' => 'PDEX', 'duration_years' => 2]);

        $engProgPDME = Program::where('department_id', $engDept->id)->where('name', 'Pre Diploma in Mechanical Engineering')->first()
            ?? Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Pre Diploma in Mechanical Engineering'], ['code' => 'PDME', 'duration_years' => 2]);

        $engProgPDRAC = Program::where('department_id', $engDept->id)->where('name', 'like', '%Refrigeration%')->first()
            ?? Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Pre Diploma in Refrigeration & Air-Conditioning Engineering'], ['code' => 'PDRAC', 'duration_years' => 2]);

        $engProgPDCASM = Program::where('department_id', $engDept->id)->where(function($q) {
                $q->where('name', 'Pre-Diploma in Computer Application & Secretarial Management')
                  ->orWhere('code', 'PDCASM')
                  ->orWhere('name', 'like', '%Secretarial%');
            })->first()
            ?? Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Pre-Diploma in Computer Application & Secretarial Management'], ['code' => 'PDCASM', 'duration_years' => 2]);
        if ($engProgPDCASM->name !== 'Pre-Diploma in Computer Application & Secretarial Management' || $engProgPDCASM->code !== 'PDCASM') {
            $engProgPDCASM->update(['name' => 'Pre-Diploma in Computer Application & Secretarial Management', 'code' => 'PDCASM']);
        }

        $healthProgPharm = Program::where('department_id', $healthDept->id)->where(function($q) {
                $q->where('name', 'Diploma in Pharmacy')->orWhere('name', 'Pharmacy');
            })->first()
            ?? Program::firstOrCreate(['department_id' => $healthDept->id, 'name' => 'Diploma in Pharmacy'], ['code' => 'DPHARM', 'duration_years' => 3]);

        $healthProgRadio = Program::where('department_id', $healthDept->id)->where(function($q) {
                $q->where('name', 'Diploma in Diagnostic Radiography (X-RAy)')->orWhere('name', 'Radiology');
            })->first()
            ?? Program::firstOrCreate(['department_id' => $healthDept->id, 'name' => 'Diploma in Diagnostic Radiography (X-RAy)'], ['code' => 'DXRAY', 'duration_years' => 3]);

        $departments = collect([$engDept, $healthDept]);
        $programs = collect([
            $engProgCivil, $engProgMech, $engProgElec, $engProgElectronics,
            $engProgPDEE, $engProgPDEX, $engProgPDME, $engProgPDRAC, $engProgPDCASM,
            $healthProgPharm, $healthProgRadio
        ]);
        
        $allExistingPrograms = Program::with('department')->get();
        $allPrograms = $programs->merge($allExistingPrograms)->unique('id')->values();

        // 4. Semesters 1 to 6
        $semesters = Semester::where('order_index', '<=', 6)
            ->where('order_index', '>=', 1)
            ->orderBy('order_index')
            ->get()
            ->unique('order_index')
            ->values();

        if ($semesters->isEmpty()) {
            $semNames = ['1st Semester', '2nd Semester', '3rd Semester', '4th Semester', '5th Semester', '6th Semester'];
            foreach ($semNames as $idx => $sName) {
                Semester::firstOrCreate(['order_index' => $idx + 1], ['name' => $sName]);
            }
            $semesters = Semester::where('order_index', '<=', 6)->orderBy('order_index')->get();
        }

        // 5. Resolve staff member's enrolled academic program
        $user = Auth::user();
        $enrolledPrograms = $user ? $this->resolveStaffEnrolledPrograms($user, $departments, $allPrograms) : collect();

        // Scope available programs and departments strictly to enrolled program
        if ($enrolledPrograms->isNotEmpty()) {
            $programs = $enrolledPrograms;
            $enrolledDeptIds = $enrolledPrograms->pluck('department_id')->filter()->unique();
            $filteredDepts = $departments->filter(fn($d) => $enrolledDeptIds->contains($d->id))->values();
            if ($filteredDepts->isNotEmpty()) {
                $departments = $filteredDepts;
            }
        }

        // 6. Input handling
        $semesterId = $request->input('semester_id', $request->input('semester', 'all'));
        $courseId = $request->input('course_id');
        $search = $request->input('search');

        if ($enrolledPrograms->isNotEmpty()) {
            $selectedProgModel = $enrolledPrograms->first();
            $programId = (string)$selectedProgModel->id;
            $selectedDeptModel = $departments->first() ?? $selectedProgModel->department;
            $departmentId = (string)($selectedDeptModel?->id ?? $selectedProgModel->department_id);
        } else {
            $departmentId = $request->input('department_id', 'all');
            $programId = $request->input('program_id', 'all');
            $selectedDeptModel = ($departmentId && $departmentId !== 'all')
                ? $departments->first(fn($d) => (string)$d->id === (string)$departmentId || strcasecmp($d->name, $departmentId) === 0)
                : null;
            $selectedProgModel = ($programId && $programId !== 'all')
                ? $programs->first(fn($p) => (string)$p->id === (string)$programId || strcasecmp($p->name, $programId) === 0)
                : null;
        }

        $selectedSemModel = ($semesterId && $semesterId !== 'all')
            ? $semesters->first(fn($s) => (string)$s->id === (string)$semesterId || (string)$s->order_index === (string)$semesterId || strcasecmp($s->name, $semesterId) === 0)
            : null;

        // Query strictly the real students stored in the database
        $studentsQuery = Student::with('user');

        // 7. Apply STRICT staff program scoping - ONLY students in staff enrolled program
        if ($enrolledPrograms->isNotEmpty()) {
            $this->applyProgramsScope($studentsQuery, $enrolledPrograms);
        } elseif ($selectedProgModel) {
            $this->applyProgramsScope($studentsQuery, collect([$selectedProgModel]));
        }

        // 8. Semester filter
        if ($selectedSemModel) {
            $order = $selectedSemModel->order_index;
            $romanMap = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI'];
            $roman = $romanMap[$order] ?? (string)$order;
            $suffixes = [1 => '1st', 2 => '2nd', 3 => '3rd', 4 => '4th', 5 => '5th', 6 => '6th'];
            $suffix = $suffixes[$order] ?? "{$order}th";

            $studentsQuery->where(function($sq) use ($order, $roman, $suffix, $selectedSemModel) {
                $sq->where('semester', 'like', "%{$order}%")
                  ->orWhere('semester', 'like', "%{$suffix}%")
                  ->orWhere('semester', 'like', "%{$selectedSemModel->name}%")
                  ->orWhere('semester', '=', $roman)
                  ->orWhere('semester', 'like', "% {$roman}%")
                  ->orWhere('semester', 'like', "%{$roman} %")
                  ->orWhere('semester', 'like', "%Year {$order}%");
            });
        }

        // 9. Search filter
        if (!empty($search)) {
            $studentsQuery->where(function($sq) use ($search) {
                $sq->where('name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $courses = Course::whereHas('staff', fn($q) => $q->where('user_id', $user?->id))->get();
        if ($courses->isEmpty()) {
            $courses = Course::take(10)->get();
        }

        $students = $studentsQuery->orderBy('semester')->orderBy('name')->paginate(25)->withQueryString();

        return view('staff.students.index', compact(
            'departments', 'programs', 'semesters', 'courses', 'students',
            'departmentId', 'programId', 'semesterId', 'courseId', 'search',
            'selectedDeptModel', 'selectedProgModel', 'selectedSemModel',
            'enrolledPrograms'
        ));
    }

    /**
     * Resolve the enrolled program for the staff member.
     */
    protected function resolveStaffEnrolledPrograms(User $user, $allDepartments, $allPrograms): \Illuminate\Support\Collection
    {
        // 1. Primary canonical source: getStudentProgram
        $canonicalProgramName = \App\Support\AcademicProgramManager::getStudentProgram($user);
        if (!empty($canonicalProgramName)) {
            $matched = $allPrograms->first(function($p) use ($canonicalProgramName) {
                if (strcasecmp($p->name, $canonicalProgramName) === 0) return true;
                $pLow = strtolower($p->name);
                $targetLow = strtolower($canonicalProgramName);
                if (str_contains($targetLow, 'electr') && str_contains($pLow, 'electr')) return true;
                if (str_contains($targetLow, 'civil') && str_contains($pLow, 'civil')) return true;
                if (str_contains($targetLow, 'mech') && (str_contains($pLow, 'mech') || str_contains($pLow, 'auto'))) return true;
                if (str_contains($targetLow, 'pharm') && str_contains($pLow, 'pharm')) return true;
                if (str_contains($targetLow, 'radio') && str_contains($pLow, 'radio')) return true;
                if ((str_contains($targetLow, 'comp') || str_contains($targetLow, 'cs')) && (str_contains($pLow, 'comp') || str_contains($pLow, 'cs'))) return true;
                return false;
            });

            if ($matched) {
                return collect([$matched]);
            }
        }

        // 2. Fallback: check programs from courses assigned to this staff member
        $coursePrograms = Program::whereHas('courses.staff', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })->with('department')->get();

        if ($coursePrograms->isNotEmpty()) {
            return $coursePrograms->unique('id')->values();
        }

        return collect();
    }

    /**
     * Scope student query strictly to the given programs.
     */
    protected function applyProgramsScope($query, $programs)
    {
        $query->where(function ($sq) use ($programs) {
            foreach ($programs as $prog) {
                $progName = strtolower($prog->name);
                $progCode = $prog->code;

                $sq->orWhere('department', 'like', "%{$prog->name}%");
                if (!empty($progCode)) {
                    $sq->orWhere('department', 'like', "%{$progCode}%");
                }

                if (str_contains($progName, 'civil')) {
                    $sq->orWhere('department', 'like', '%civil%');
                } elseif (str_contains($progName, 'mech')) {
                    $sq->orWhere('department', 'like', '%mech%')
                      ->orWhere('department', 'like', '%auto%');
                } elseif (str_contains($progName, 'electr')) {
                    $sq->orWhere('department', 'like', '%electr%');
                } elseif (str_contains($progName, 'pharm')) {
                    $sq->orWhere('department', 'like', '%pharm%');
                } elseif (str_contains($progName, 'radio')) {
                    $sq->orWhere('department', 'like', '%radio%')
                      ->orWhere('department', 'like', '%x-ray%');
                } elseif (str_contains($progName, 'comp') || str_contains($progName, 'cs')) {
                    $sq->orWhere('department', 'like', '%comp%')
                      ->orWhere('department', 'like', '%cs%')
                      ->orWhere('department', 'like', '%software%')
                      ->orWhere('department', 'like', '%information technology%');
                }
            }
        });
    }

    public function attendance(Request $request)
    {
        $courses = Course::whereHas('staff', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();

        return view('staff.students.attendance', compact('courses'));
    }

    public function performance(Request $request)
    {
        $courses = Course::whereHas('staff', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();
        
        return view('staff.students.performance', compact('courses'));
    }
}
