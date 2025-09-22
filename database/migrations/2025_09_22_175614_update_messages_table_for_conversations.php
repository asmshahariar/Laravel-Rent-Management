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
        Schema::table('messages', function (Blueprint $table) {
            // Add new fields for conversation system
            $table->string('conversation_id')->nullable()->after('id');
            $table->foreignId('sender_id')->nullable()->constrained('users')->onDelete('cascade')->after('conversation_id');
            $table->foreignId('receiver_id')->nullable()->constrained('users')->onDelete('cascade')->after('sender_id');
            $table->enum('sender_type', ['tenant', 'owner'])->nullable()->after('receiver_id');
            $table->boolean('is_reply')->default(false)->after('sender_type');
            $table->foreignId('parent_message_id')->nullable()->constrained('messages')->onDelete('cascade')->after('is_reply');
            
            // Make existing fields nullable since we're adding new structure
            $table->foreignId('tenant_id')->nullable()->change();
            $table->foreignId('owner_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['sender_id']);
            $table->dropForeign(['receiver_id']);
            $table->dropForeign(['parent_message_id']);
            
            $table->dropColumn([
                'conversation_id',
                'sender_id', 
                'receiver_id',
                'sender_type',
                'is_reply',
                'parent_message_id'
            ]);
            
            // Restore original constraints
            $table->foreignId('tenant_id')->nullable(false)->change();
            $table->foreignId('owner_id')->nullable(false)->change();
        });
    }
};