<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tidak melakukan apa-apa karena
        // option_text dan option_image
        // sudah dibuat di create_options_table
    }

    public function down(): void
    {
        //
    }
};