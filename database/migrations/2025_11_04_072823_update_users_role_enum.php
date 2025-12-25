<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, add the new role value to the enum
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'editor', 'writer', 'user') DEFAULT 'user'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove the 'user' value from enum
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'editor', 'writer') DEFAULT 'writer'");
    }
};