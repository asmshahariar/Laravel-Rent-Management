<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    /**
     * Get all properties with filters
     */
    public function index(Request $request)
    {
        $query = Property::approved()->available()->with('owner');

        // Apply filters
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('area')) {
            $query->where('area', 'like', '%' . $request->area . '%');
        }

        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        if ($request->filled('min_rent')) {
            $query->where('rent_amount', '>=', $request->min_rent);
        }

        if ($request->filled('max_rent')) {
            $query->where('rent_amount', '<=', $request->max_rent);
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', $request->bedrooms);
        }

        if ($request->filled('is_furnished')) {
            $query->where('is_furnished', $request->is_furnished);
        }

        // Sort by featured first, then by date
        $properties = $query->orderBy('is_featured', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $properties
        ]);
    }

    /**
     * Get featured properties
     */
    public function featured()
    {
        $properties = Property::approved()
            ->available()
            ->featured()
            ->with('owner')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $properties
        ]);
    }

    /**
     * Get latest properties
     */
    public function latest()
    {
        $properties = Property::approved()
            ->available()
            ->with('owner')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $properties
        ]);
    }

    /**
     * Get property details
     */
    public function show(Property $property)
    {
        // Increment view count
        $property->increment('views_count');

        $property->load('owner');

        // Check if user has favorited this property
        $isFavorited = false;
        if (Auth::check()) {
            $isFavorited = Favorite::where('user_id', Auth::id())
                ->where('property_id', $property->id)
                ->exists();
        }

        // Get similar properties
        $similarProperties = Property::approved()
            ->available()
            ->where('id', '!=', $property->id)
            ->where('property_type', $property->property_type)
            ->where('area', $property->area)
            ->with('owner')
            ->limit(4)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'property' => $property,
                'is_favorited' => $isFavorited,
                'similar_properties' => $similarProperties
            ]
        ]);
    }

    /**
     * Toggle favorite status
     */
    public function toggleFavorite(Property $property)
    {
        $user = Auth::user();
        
        if (!$user->isTenant()) {
            return response()->json([
                'success' => false,
                'message' => 'Only tenants can favorite properties'
            ], 403);
        }

        // Check favorite limit for free users
        if (!$user->isPro()) {
            $favoriteCount = $user->favorites()->count();
            if ($favoriteCount >= 5) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have reached the maximum limit of 5 favorites for free users. Upgrade to Pro for unlimited favorites.'
                ], 403);
            }
        }

        $favorite = Favorite::where('user_id', $user->id)
            ->where('property_id', $property->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $isFavorited = false;
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'property_id' => $property->id,
            ]);
            $isFavorited = true;
        }

        return response()->json([
            'success' => true,
            'data' => ['is_favorited' => $isFavorited]
        ]);
    }

    /**
     * Get user's favorites
     */
    public function favorites()
    {
        $user = Auth::user();
        
        if (!$user->isTenant()) {
            return response()->json([
                'success' => false,
                'message' => 'Only tenants can view favorites'
            ], 403);
        }

        $favorites = $user->favorites()
            ->with('property.owner')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $favorites
        ]);
    }

    /**
     * Get property statistics
     */
    public function stats()
    {
        $stats = [
            'total_properties' => Property::approved()->available()->count(),
            'featured_properties' => Property::featured()->count(),
            'property_types' => Property::approved()->available()
                ->selectRaw('property_type, COUNT(*) as count')
                ->groupBy('property_type')
                ->get(),
            'average_rent' => Property::approved()->available()->avg('rent_amount'),
            'areas' => Property::approved()->available()
                ->selectRaw('area, COUNT(*) as count')
                ->groupBy('area')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}