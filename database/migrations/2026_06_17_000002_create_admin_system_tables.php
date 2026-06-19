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
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->longText('value')->nullable();
                $table->string('type')->default('string'); // string, boolean, json, array
                $table->string('group')->default('general'); // general, loans, fines, notifications, integrations, backup
                $table->boolean('is_public')->default(false);
                $table->timestamps();
                $table->index('group');
            });
        }

        if (!Schema::hasTable('system_logs')) {
            Schema::create('system_logs', function (Blueprint $table) {
                $table->id();
                $table->string('action');
                $table->string('model_type')->nullable();
                $table->unsignedBigInteger('model_id')->nullable();
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
                $table->json('changes')->nullable();
                $table->string('ip_address')->nullable();
                $table->string('user_agent')->nullable();
                $table->timestamps();
                $table->index(['model_type', 'model_id']);
                $table->index('user_id');
                $table->index('created_at');
            });
        }

        if (!Schema::hasTable('backup_logs')) {
            Schema::create('backup_logs', function (Blueprint $table) {
                $table->id();
                $table->string('filename');
                $table->string('path');
                $table->unsignedBigInteger('size');
                $table->string('type')->default('manual'); // manual, automatic, cloud
                $table->string('status')->default('pending'); // pending, completed, failed
                $table->text('error_message')->nullable();
                $table->timestamp('started_at');
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
                $table->index('status');
                $table->index('created_at');
            });
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'member_id')) {
                $table->string('member_id')->unique()->nullable()->after('id');
            }
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('email');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['member_id', 'avatar']);
        });

        Schema::dropIfExists('backup_logs');
        Schema::dropIfExists('system_logs');
        Schema::dropIfExists('settings');
    }
};
