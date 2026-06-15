<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('options', function (Blueprint $table) {
            // Mengubah kolom yang sudah ada menjadi boleh kosong (nullable)
            $table->text('option_text')->nullable()->change();
            
            // Menambahkan kolom baru untuk gambar opsi
            $table->string('option_image')->nullable()->after('option_text');
        });
    }

    public function down(): void
    {
        Schema::table('options', function (Blueprint $table) {
            // Kembalikan seperti semula jika migration di-rollback
            $table->text('option_text')->nullable(false)->change();
            $table->dropColumn('option_image');
        });
    }
};