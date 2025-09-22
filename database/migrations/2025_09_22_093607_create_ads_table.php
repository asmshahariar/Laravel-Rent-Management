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
        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content')->nullable();
            $table->string('image_url')->nullable();
            $table->string('link_url')->nullable();
            $table->enum('placement', ['banner', 'sidebar', 'in-content', 'footer']);
            $table->enum('size', ['small', 'medium', 'large']);
            $table->boolean('is_active')->default(true);
            $table->integer('display_order')->default(0);
            $table->integer('click_count')->default(0);
            $table->integer('view_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
