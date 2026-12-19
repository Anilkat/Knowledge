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
        Schema::table('reservations', function (Blueprint $table) {
            if (!Schema::hasColumn('reservations', 'book_copy_id')) {
                $table->foreignId('book_copy_id')->nullable()->after('book_id')->constrained('book_copies')->nullOnDelete();
            }
            if (!Schema::hasColumn('reservations', 'notified_at')) {
                $table->timestamp('notified_at')->nullable()->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (Schema::hasColumn('reservations', 'book_copy_id')) {
                $table->dropConstrainedForeignId('book_copy_id');
            }
            if (Schema::hasColumn('reservations', 'notified_at')) {
                $table->dropColumn('notified_at');
            }
        });
    }
};
