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
        Schema::table('student_results', function (Blueprint $table) {
            $table->index(['user_id', 'tryout_id'], 'sr_user_tryout_idx');
            $table->index('score', 'sr_score_idx');
        });

        Schema::table('tryouts', function (Blueprint $table) {
            $table->index(['status', 'schedule'], 'to_status_schedule_idx');
            $table->index('created_by', 'to_created_by_idx');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->index(['tryout_id', 'order'], 'q_tryout_order_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('role', 'users_role_idx');
            $table->index('student_nisn', 'users_student_nisn_idx');
            $table->index('class', 'users_class_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_results', function (Blueprint $table) {
            $table->dropIndex('sr_user_tryout_idx');
            $table->dropIndex('sr_score_idx');
        });

        Schema::table('tryouts', function (Blueprint $table) {
            $table->dropIndex('to_status_schedule_idx');
            $table->dropIndex('to_created_by_idx');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropIndex('q_tryout_order_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_role_idx');
            $table->dropIndex('users_student_nisn_idx');
            $table->dropIndex('users_class_idx');
        });
    }
};
