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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->enum('role', ['tenant', 'owner', 'admin'])->default('tenant')->after('phone');
            $table->enum('subscription_status', ['free', 'pro', 'expired'])->default('free')->after('role');
            $table->timestamp('subscription_expires_at')->nullable()->after('subscription_status');
            $table->string('avatar')->nullable()->after('subscription_expires_at');
            $table->text('bio')->nullable()->after('avatar');
            $table->boolean('is_verified')->default(false)->after('bio');
            $table->string('verification_token')->nullable()->after('is_verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'role', 'subscription_status', 'subscription_expires_at',
                'avatar', 'bio', 'is_verified', 'verification_token'
            ]);
        });
    }
};
