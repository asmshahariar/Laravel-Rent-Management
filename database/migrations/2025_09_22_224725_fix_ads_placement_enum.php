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
        // First, update existing data to map old values to new values
        DB::table('ads')->where('placement', 'banner')->update(['placement' => 'header']);
        
        // Now alter the enum to include the new values
        DB::statement("ALTER TABLE ads MODIFY COLUMN placement ENUM('header', 'sidebar', 'footer', 'in-content') DEFAULT 'header'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert the data mapping
        DB::table('ads')->where('placement', 'header')->update(['placement' => 'banner']);
        
        // Revert the enum to old values
        DB::statement("ALTER TABLE ads MODIFY COLUMN placement ENUM('banner', 'sidebar', 'in-content', 'footer') DEFAULT 'banner'");
    }
};