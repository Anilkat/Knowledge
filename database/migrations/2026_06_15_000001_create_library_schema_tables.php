<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Roles and Permissions
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('display_name')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('display_name')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('permission_role', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permission_id')->constrained()->onDelete('cascade');
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        // 2. Library Catalog Auxiliaries
        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('biography')->nullable();
            $table->timestamps();
        });

        Schema::create('publishers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address')->nullable();
            $table->string('contact_email')->nullable();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('shelf');
            $table->string('rack');
            $table->string('section')->nullable();
            $table->timestamps();
        });

        // 3. User Subtypes
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('student_id')->unique();
            $table->string('name');
            $table->string('department');
            $table->string('faculty');
            $table->string('semester');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('photo')->nullable();
            $table->string('status')->default('active'); // active, suspended, graduated
            $table->timestamps();
        });

        Schema::create('faculty', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('faculty_id')->unique();
            $table->string('name');
            $table->string('department');
            $table->string('designation');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('contact_info')->nullable();
            $table->timestamps();
        });

        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('staff_id')->unique();
            $table->string('name');
            $table->string('role'); // e.g. Librarian, Assistant Librarian
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->timestamps();
        });

        // 4. Books and Copies
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('book_code')->unique();
            $table->string('isbn')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->foreignId('author_id')->constrained()->onDelete('cascade');
            $table->foreignId('publisher_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('edition')->nullable();
            $table->string('language')->default('English');
            $table->integer('publication_year')->nullable();
            $table->text('description')->nullable();
            $table->text('keywords')->nullable(); // comma-separated keywords for recommendations
            $table->string('cover_image')->nullable();
            $table->integer('total_copies')->default(1);
            $table->integer('available_copies')->default(1);
            $table->foreignId('location_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('available'); // available, out_of_stock, damaged
            $table->timestamps();
        });

        Schema::create('book_copies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->string('copy_code')->unique(); // unique barcode/QR code
            $table->string('status')->default('available'); // available, issued, reserved, damaged, lost
            $table->timestamps();
        });

        // 5. Circulation, Reservations, and Fines
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_copy_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('issued_by')->nullable()->constrained('users')->onDelete('set null');
            $table->date('issue_date');
            $table->date('due_date');
            $table->string('status')->default('issued'); // issued, returned, overdue
            $table->timestamps();
        });

        Schema::create('returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained()->onDelete('cascade');
            $table->date('return_date');
            $table->foreignId('received_by')->nullable()->constrained('users')->onDelete('set null');
            $table->decimal('fine_amount', 8, 2)->default(0.00);
            $table->string('status')->default('completed'); // completed, disputed
            $table->timestamps();
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('reservation_date');
            $table->date('expiry_date');
            $table->string('status')->default('pending'); // pending, fulfilled, cancelled, expired
            $table->timestamps();
        });

        Schema::create('fines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('fine_amount', 8, 2);
            $table->string('paid_status')->default('unpaid'); // unpaid, paid
            $table->date('paid_date')->nullable();
            $table->string('payment_method')->nullable(); // cash, online, card
            $table->timestamps();
        });

        // 6. Research Repository
        Schema::create('research_papers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('authors'); // comma-separated or text
            $table->text('abstract')->nullable();
            $table->text('keywords')->nullable();
            $table->string('doi')->nullable()->unique();
            $table->string('department');
            $table->integer('publication_year');
            $table->string('pdf_path')->nullable();
            $table->integer('citation_count')->default(0);
            $table->integer('view_count')->default(0);
            $table->integer('download_count')->default(0);
            $table->string('paper_type'); // thesis, dissertation, journal, conference, report
            $table->timestamps();
        });

        Schema::create('paper_downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_paper_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamp('downloaded_at')->useCurrent();
        });

        // 7. Recommendations, Chatbot Logs, Search History, Activity, Settings
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('book_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('research_paper_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('recommendation_type'); // book, paper
            $table->decimal('score', 5, 2);
            $table->string('explanation')->nullable();
            $table->timestamps();
        });

        Schema::create('chatbot_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->text('query');
            $table->text('response');
            $table->string('intent')->nullable();
            $table->decimal('confidence', 5, 2)->nullable();
            $table->string('language')->default('en'); // en, ne
            $table->string('session_id')->nullable();
            $table->timestamps();
        });

        Schema::create('search_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->text('query');
            $table->string('search_type')->default('general'); // book, paper, general
            $table->integer('result_count')->default(0);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('action');
            $table->text('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('search_history');
        Schema::dropIfExists('chatbot_logs');
        Schema::dropIfExists('recommendations');
        Schema::dropIfExists('paper_downloads');
        Schema::dropIfExists('research_papers');
        Schema::dropIfExists('fines');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('returns');
        Schema::dropIfExists('borrowings');
        Schema::dropIfExists('book_copies');
        Schema::dropIfExists('books');
        Schema::dropIfExists('staff');
        Schema::dropIfExists('faculty');
        Schema::dropIfExists('students');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('publishers');
        Schema::dropIfExists('authors');
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};
