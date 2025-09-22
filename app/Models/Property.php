<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'title',
        'description',
        'rent_amount',
        'location',
        'address',
        'city',
        'area',
        'property_type',
        'bedrooms',
        'bathrooms',
        'balconies',
        'is_furnished',
        'has_parking',
        'has_elevator',
        'has_generator',
        'has_security',
        'has_swimming_pool',
        'has_gym',
        'floor_number',
        'total_floors',
        'size_sqft',
        'images',
        'amenities',
        'status',
        'is_featured',
        'is_available',
        'views_count',
        'inquiries_count',
        'featured_until',
    ];

    protected $casts = [
        'images' => 'array',
        'amenities' => 'array',
        'rent_amount' => 'decimal:2',
        'size_sqft' => 'decimal:2',
        'is_furnished' => 'boolean',
        'has_parking' => 'boolean',
        'has_elevator' => 'boolean',
        'has_generator' => 'boolean',
        'has_security' => 'boolean',
        'has_swimming_pool' => 'boolean',
        'has_gym' => 'boolean',
        'is_featured' => 'boolean',
        'is_available' => 'boolean',
        'featured_until' => 'datetime',
    ];

    /**
     * Get the owner of the property
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get favorites for this property
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * Get messages for this property
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Get payments for this property
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Check if property is approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if property is featured
     */
    public function isFeatured(): bool
    {
        return $this->is_featured && 
               $this->featured_until && 
               $this->featured_until->isFuture();
    }

    /**
     * Get formatted rent amount
     */
    public function getFormattedRentAttribute(): string
    {
        return '৳' . number_format($this->rent_amount, 0);
    }

    /**
     * Get main image
     */
    public function getMainImageAttribute(): ?string
    {
        $images = $this->images;
        return $images && count($images) > 0 ? $images[0] : null;
    }

    /**
     * Scope for approved properties
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope for available properties
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    /**
     * Scope for featured properties
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)
                    ->where('featured_until', '>', now());
    }

    /**
     * Scope for search filters
     */
    public function scopeFilter($query, $filters)
    {
        if (isset($filters['location'])) {
            $query->where('location', 'like', '%' . $filters['location'] . '%');
        }

        if (isset($filters['area'])) {
            $query->where('area', 'like', '%' . $filters['area'] . '%');
        }

        if (isset($filters['property_type'])) {
            $query->where('property_type', $filters['property_type']);
        }

        if (isset($filters['min_rent'])) {
            $query->where('rent_amount', '>=', $filters['min_rent']);
        }

        if (isset($filters['max_rent'])) {
            $query->where('rent_amount', '<=', $filters['max_rent']);
        }

        if (isset($filters['bedrooms'])) {
            $query->where('bedrooms', $filters['bedrooms']);
        }

        if (isset($filters['is_furnished'])) {
            $query->where('is_furnished', $filters['is_furnished']);
        }

        return $query;
    }
}