<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AcademicFaculty;
use App\Models\Department;
use App\Models\Program;
use App\Models\Semester;
use App\Models\Course;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

class GyankoshLmsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Faculties
        $science = AcademicFaculty::firstOrCreate(
            ['name' => 'Science and Technology'],
            ['description' => 'Faculty of Science and Technology']
        );

        // 2. Departments
        $cs = Department::firstOrCreate(
            ['code' => 'CS'],
            ['faculty_id' => $science->id, 'name' => 'Computer Science', 'description' => 'Department of Computer Science']
        );

        // 3. Programs
        $bscCsit = Program::firstOrCreate(
            ['code' => 'BScCSIT'],
            ['department_id' => $cs->id, 'name' => 'BSc in Computer Science and Information Technology', 'duration_years' => 4]
        );

        // 4. Semesters
        $semesters = [
            'First Semester', 'Second Semester', 'Third Semester', 'Fourth Semester',
            'Fifth Semester', 'Sixth Semester', 'Seventh Semester', 'Eighth Semester'
        ];

        foreach ($semesters as $index => $name) {
            Semester::firstOrCreate(
                ['name' => $name],
                ['order_index' => $index + 1]
            );
        }

        $fifthSem = Semester::where('name', 'Fifth Semester')->first();

        // 5. Courses
        $ai = Course::firstOrCreate(
            ['code' => 'CSC314'],
            ['program_id' => $bscCsit->id, 'semester_id' => $fifthSem->id, 'name' => 'Artificial Intelligence', 'credits' => 3]
        );

        $dbms = Course::firstOrCreate(
            ['code' => 'CSC315'],
            ['program_id' => $bscCsit->id, 'semester_id' => $fifthSem->id, 'name' => 'Database Management System', 'credits' => 3]
        );

        // 6. Assign courses to a staff member (if available)
        $staffRole = Role::where('name', 'staff')->first();
        if ($staffRole) {
            $staffMember = $staffRole->users()->first();
            if ($staffMember) {
                // Attach course to staff
                DB::table('staff_courses')->updateOrInsert(
                    ['user_id' => $staffMember->id, 'course_id' => $ai->id]
                );
                DB::table('staff_courses')->updateOrInsert(
                    ['user_id' => $staffMember->id, 'course_id' => $dbms->id]
                );
            }
        }
    }
}
