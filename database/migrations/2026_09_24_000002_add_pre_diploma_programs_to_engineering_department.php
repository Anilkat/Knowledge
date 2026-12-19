<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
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

        // Ensure Engineering Department exists
        $engDept = Department::where('name', 'Engineering')->first();
        if (!$engDept) {
            $engDept = Department::firstOrCreate(
                ['name' => 'Engineering'],
                ['code' => 'ENG', 'description' => 'Department of Engineering']
            );
        }

        $programsToAdd = [
            [
                'name' => 'Pre Diploma in Electrical Engineering',
                'code' => 'PDEE',
                'duration_years' => 1.5,
            ],
            [
                'name' => 'Pre Diploma in Electronics Engineering',
                'code' => 'PDEX',
                'duration_years' => 1.5,
            ],
            [
                'name' => 'Pre Diploma in Mechanical Engineering',
                'code' => 'PDME',
                'duration_years' => 1.5,
            ],
            [
                'name' => 'Pre Diploma in Refrigeration & Air-Conditioning Engineering',
                'code' => 'PDRAC',
                'duration_years' => 1.5,
            ],
            
            [
                'name' => 'Pre-Diploma in Computer Application & Secretarial Management',
                'code' => 'PDCASM',
                'duration_years' => 1.5,
            ],
        ];

        foreach ($programsToAdd as $item) {
            $prog = Program::where('name', $item['name'])
                ->orWhere('code', $item['code'])
                ->first();

            if ($prog) {
                $prog->update([
                    'department_id' => $engDept->id,
                    'name' => $item['name'],
                    'duration_years' => $item['duration_years'],
                ]);
            } else {
                Program::create([
                    'department_id' => $engDept->id,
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

        Program::whereIn('code', ['PDEE', 'PDEX', 'PDME', 'PDRAC', 'PDCSM', 'PDCASM'])->delete();
    }
};
