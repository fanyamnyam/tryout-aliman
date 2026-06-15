<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah komentar keseluruhan di profil Siswa
        Schema::table('users', function (Blueprint $table) {
            $table->text('overall_comment')->nullable()->after('class');
        });

        // 2. Tambah komentar spesifik di hasil Tryout
        Schema::table('student_results', function (Blueprint $table) {
            $table->text('teacher_comment')->nullable()->after('answers_data');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('overall_comment');
        });
        Schema::table('student_results', function (Blueprint $table) {
            $table->dropColumn('teacher_comment');
        });
    }
};