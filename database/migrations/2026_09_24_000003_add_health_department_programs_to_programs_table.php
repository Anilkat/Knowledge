<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\AcademicFaculty;
use App\Models\Department;
use App\Models\Program;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('departments') || !Schema::hasTable('programs')) {
            return;
        }

        // Ensure Health Department exists
        $healthDept = Department::where('name', 'Health')
            ->orWhere('code', 'HLT')
            ->first();

        if (!$healthDept) {
            $healthFaculty = null;
            if (Schema::hasTable('academic_faculties')) {
                $healthFaculty = AcademicFaculty::firstOrCreate(
                    ['name' => 'Health & Medical Sciences'],
                    ['description' => 'Faculty of Health, Allied & Medical Sciences']
                );
            }

            $healthDept = Department::firstOrCreate(
                ['name' => 'Health'],
                [
                    'code' => 'HLT',
                    'faculty_id' => $healthFaculty?->id ?? 1,
                    'description' => 'Department of Health & Medical Sciences'
                ]
            );
        }

        $programsToAdd = [
            [
                'name' => 'Diploma in Pharmacy',
                'code' => 'DPHARM',
                'legacy_codes' => ['PHARM', 'DPHARM'],
                'legacy_names' => ['Pharmacy', 'Diploma in Pharmacy', 'Diploma In Pharmacy'],
                'duration_years' => 3,
            ],
            [
                'name' => 'Diploma in Diagnostic Radiography (X-RAy)',
                'code' => 'DXRAY',
                'legacy_codes' => ['RADIO', 'DXRAY', 'DRAD', 'DDR'],
                'legacy_names' => [
                    'Radiology',
                    'Diploma in Diagnostic Radiography (X-RAy)',
                    'Diploma in Diagnostic Radiography (x-ray)',
                    'Diploma In Diagnostic Radiography (X-Ray)',
                    'Diploma in Diagnostic Radiography',
                ],
                'duration_years' => 3,
            ],
        ];

        foreach ($programsToAdd as $item) {
            $prog = Program::where('department_id', $healthDept->id)
                ->where(function ($q) use ($item) {
                    $q->whereIn('name', $item['legacy_names'])
                      ->orWhereIn('code', $item['legacy_codes']);
                })
                ->first();

            if (!$prog) {
                $prog = Program::whereIn('name', $item['legacy_names'])
                    ->orWhereIn('code', $item['legacy_codes'])
                    ->first();
            }

            if ($prog) {
                $prog->update([
                    'department_id' => $healthDept->id,
                    'name' => $item['name'],
                    'code' => $item['code'],
                    'duration_years' => $item['duration_years'],
                ]);
            } else {
                Program::create([
                    'department_id' => $healthDept->id,
                    'name' => $item['name'],
                    'code' => $item['code'],
                    'duration_years' => $item['duration_years'],
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('programs')) {
            return;
        }

        Program::whereIn('name', [
            'Diploma in Pharmacy',
            'Diploma in Diagnostic Radiography (X-RAy)'
        ])->delete();
    }
};
