<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Program;
use App\Models\Student;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('programs')) {
            return;
        }

        $correctProgram = Program::where('code', 'PDCASM')
            ->orWhere('name', 'Pre-Diploma in Computer Application & Secretarial Management')
            ->first();

        $typoPrograms = Program::withTrashed()
            ->where(function ($q) {
                $q->where('code', 'PDCSM')
                  ->orWhere('name', 'Pre-Diploma in Compuer Application & Secretarial Management')
                  ->orWhere('name', 'like', '%Compuer Application%');
            })
            ->when($correctProgram, function ($q) use ($correctProgram) {
                $q->where('id', '!=', $correctProgram->id);
            })
            ->get();

        foreach ($typoPrograms as $typo) {
            if ($correctProgram) {
                DB::statement('SET FOREIGN_KEY_CHECKS=0;');
                if (Schema::hasColumn('books', 'program_id')) {
                    DB::table('books')->where('program_id', $typo->id)->update(['program_id' => $correctProgram->id]);
                }
                if (Schema::hasColumn('courses', 'program_id')) {
                    DB::table('courses')->where('program_id', $typo->id)->update(['program_id' => $correctProgram->id]);
                }
                if (Schema::hasColumn('students', 'program_id')) {
                    DB::table('students')->where('program_id', $typo->id)->update(['program_id' => $correctProgram->id]);
                }
                if (Schema::hasColumn('learning_resources', 'program_id')) {
                    DB::table('learning_resources')->where('program_id', $typo->id)->update(['program_id' => $correctProgram->id]);
                }
                if (Schema::hasColumn('assignments', 'program_id')) {
                    DB::table('assignments')->where('program_id', $typo->id)->update(['program_id' => $correctProgram->id]);
                }
                if (Schema::hasColumn('research_papers', 'program_id')) {
                    DB::table('research_papers')->where('program_id', $typo->id)->update(['program_id' => $correctProgram->id]);
                }
                DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            }
            $typo->forceDelete();
        }

        // Clean up any student department strings containing the typo
        if (Schema::hasTable('students') && Schema::hasColumn('students', 'department')) {
            Student::where('department', 'like', '%Compuer%')->update([
                'department' => 'Pre-Diploma in Computer Application & Secretarial Management'
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reverse needed as we are removing a typo duplicate
    }
};
