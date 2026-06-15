<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('questions', function (Blueprint $table) {
            // 1. Kolom penanda jenis soal (ditaruh setelah kolom 'question')
            $table->enum('type', ['pilihan_ganda', 'ganda_kompleks', 'benar_salah'])
                  ->default('pilihan_ganda')
                  ->after('question'); 
            
            // 2. Kolom JSON untuk menyimpan opsi (A, B, C, D atau Benar/Salah)
            $table->json('options')->nullable()->after('type');
            
            // 3. Kolom JSON untuk menyimpan kunci jawaban
            $table->json('correct_answer')->nullable()->after('options');
        });
    }

    public function down()
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn(['type', 'options', 'correct_answer']);
        });
    }
};