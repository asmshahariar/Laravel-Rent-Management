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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->decimal('rent_amount', 10, 2);
            $table->string('location');
            $table->string('address');
            $table->string('city')->default('Sylhet');
            $table->string('area');
            $table->enum('property_type', ['apartment', 'house', 'flat', 'duplex', 'villa']);
            $table->integer('bedrooms');
            $table->integer('bathrooms');
            $table->integer('balconies')->default(0);
            $table->boolean('is_furnished')->default(false);
            $table->boolean('has_parking')->default(false);
            $table->boolean('has_elevator')->default(false);
            $table->boolean('has_generator')->default(false);
            $table->boolean('has_security')->default(false);
            $table->boolean('has_swimming_pool')->default(false);
            $table->boolean('has_gym')->default(false);
            $table->string('floor_number')->nullable();
            $table->string('total_floors')->nullable();
            $table->decimal('size_sqft', 8, 2)->nullable();
            $table->json('images')->nullable();
            $table->json('amenities')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'rented'])->default('pending');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_available')->default(true);
            $table->integer('views_count')->default(0);
            $table->integer('inquiries_count')->default(0);
            $table->timestamp('featured_until')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
