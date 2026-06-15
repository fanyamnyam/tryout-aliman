<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_results', function (Blueprint $table) {
            // 🔥 Tambahkan 3 kolom ini
            $table->integer('correct_answers')->default(0)->after('score');
            $table->integer('total_questions')->default(0)->after('correct_answers');
            $table->longText('answers_data')->nullable()->after('total_questions'); 
        });
    }

    public function down(): void
    {
        Schema::table('student_results', function (Blueprint $table) {
            $table->dropColumn(['correct_answers', 'total_questions', 'answers_data']);
        });
    }
};