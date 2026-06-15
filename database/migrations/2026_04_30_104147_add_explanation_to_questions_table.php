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
        Schema::table('questions', function (Blueprint $table) {
            // 🔥 TAMBAH KOLOM BARU
            $table->text('explanation')->nullable()->after('question');
            $table->string('question_image')->nullable()->after('explanation');
            $table->string('explanation_image')->nullable()->after('question_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            // 🔥 HAPUS KOLOM JIKA ROLLBACK
            $table->dropColumn([
                'explanation',
                'question_image',
                'explanation_image'
            ]);
        });
    }
};