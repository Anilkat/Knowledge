<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (!Schema::hasColumn('borrowings', 'renewal_status')) {
                $table->string('renewal_status')->nullable()->after('renewal_count'); // null, pending, approved, rejected
            }
            if (!Schema::hasColumn('borrowings', 'renewal_requested_at')) {
                $table->timestamp('renewal_requested_at')->nullable()->after('renewal_status');
            }
            if (!Schema::hasColumn('borrowings', 'renewal_reviewed_at')) {
                $table->timestamp('renewal_reviewed_at')->nullable()->after('renewal_requested_at');
            }
            if (!Schema::hasColumn('borrowings', 'renewal_reviewed_by')) {
                $table->foreignId('renewal_reviewed_by')->nullable()->after('renewal_reviewed_at')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('borrowings', 'renewal_note')) {
                $table->string('renewal_note')->nullable()->after('renewal_reviewed_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $columnsToDrop = [];
            foreach (['renewal_note', 'renewal_reviewed_by', 'renewal_reviewed_at', 'renewal_requested_at', 'renewal_status'] as $col) {
                if (Schema::hasColumn('borrowings', $col)) {
                    $columnsToDrop[] = $col;
                }
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
