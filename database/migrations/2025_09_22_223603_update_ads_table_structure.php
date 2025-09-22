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
        Schema::table('ads', function (Blueprint $table) {
            // Add new columns if they don't exist
            if (!Schema::hasColumn('ads', 'description')) {
                $table->text('description')->nullable()->after('title');
            }
            if (!Schema::hasColumn('ads', 'image')) {
                $table->string('image')->nullable()->after('description');
            }
            if (!Schema::hasColumn('ads', 'link')) {
                $table->string('link')->nullable()->after('image');
            }
            if (!Schema::hasColumn('ads', 'button_text')) {
                $table->string('button_text')->default('Learn More')->after('link');
            }
            if (!Schema::hasColumn('ads', 'status')) {
                $table->enum('status', ['active', 'pending', 'inactive'])->default('pending')->after('button_text');
            }
            if (!Schema::hasColumn('ads', 'views')) {
                $table->integer('views')->default(0)->after('status');
            }
            if (!Schema::hasColumn('ads', 'clicks')) {
                $table->integer('clicks')->default(0)->after('views');
            }
            if (!Schema::hasColumn('ads', 'cost_per_click')) {
                $table->decimal('cost_per_click', 8, 2)->nullable()->after('clicks');
            }
            if (!Schema::hasColumn('ads', 'cost_per_view')) {
                $table->decimal('cost_per_view', 8, 2)->nullable()->after('cost_per_click');
            }
            if (!Schema::hasColumn('ads', 'start_date')) {
                $table->date('start_date')->nullable()->after('cost_per_view');
            }
            if (!Schema::hasColumn('ads', 'end_date')) {
                $table->date('end_date')->nullable()->after('start_date');
            }
            if (!Schema::hasColumn('ads', 'advertiser_name')) {
                $table->string('advertiser_name')->nullable()->after('end_date');
            }
            if (!Schema::hasColumn('ads', 'advertiser_email')) {
                $table->string('advertiser_email')->nullable()->after('advertiser_name');
            }
            if (!Schema::hasColumn('ads', 'advertiser_phone')) {
                $table->string('advertiser_phone')->nullable()->after('advertiser_email');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ads', function (Blueprint $table) {
            // Remove new columns
            $table->dropColumn([
                'description',
                'image',
                'link',
                'button_text',
                'status',
                'views',
                'clicks',
                'cost_per_click',
                'cost_per_view',
                'start_date',
                'end_date',
                'advertiser_name',
                'advertiser_email',
                'advertiser_phone'
            ]);
            
            // Restore old placement enum
            $table->dropColumn('placement');
            $table->enum('placement', ['banner', 'sidebar', 'in-content', 'footer'])->after('content');
        });
    }
};