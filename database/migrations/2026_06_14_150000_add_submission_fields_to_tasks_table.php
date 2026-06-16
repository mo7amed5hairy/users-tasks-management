<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->text('submission_notes')->nullable()->after('description');
            $table->timestamp('submitted_at')->nullable()->after('submission_notes');
            $table->text('admin_notes')->nullable()->after('submitted_at');
            $table->timestamp('admin_responded_at')->nullable()->after('admin_notes');
            $table->enum('admin_response', ['accepted', 'rejected'])->nullable()->after('admin_responded_at');
        });

        Schema::table('task_attachments', function (Blueprint $table) {
            $table->string('type', 20)->default('task')->after('task_id');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['submission_notes', 'submitted_at', 'admin_notes', 'admin_responded_at', 'admin_response']);
        });

        Schema::table('task_attachments', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
