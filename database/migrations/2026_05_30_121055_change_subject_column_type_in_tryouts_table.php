<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tryouts', function (Blueprint $table) {
            // Mengubah tipe/panjang kolom subject agar muat hingga 50 karakter
            $table->string('subject', 50)->change();
        });
    }

    public function down()
    {
        Schema::table('tryouts', function (Blueprint $table) {
            // Kembalikan ke panjang semula jika diperlukan
            $table->string('subject', 4)->change();
        });
    }
};