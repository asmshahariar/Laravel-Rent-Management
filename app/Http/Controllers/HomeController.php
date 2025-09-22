<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application homepage
     */
    public function index()
    {
        // Get featured properties (fallback to all approved if no featured)
        $featuredProperties = Property::approved()
            ->available()
            ->featured()
            ->with('owner')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();
            
        // If no featured properties, show recent approved properties
        if ($featuredProperties->isEmpty()) {
            $featuredProperties = Property::approved()
                ->available()
                ->with('owner')
                ->orderBy('created_at', 'desc')
                ->limit(6)
                ->get();
        }

        // Get latest properties
        $latestProperties = Property::approved()
            ->available()
            ->with('owner')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Get property statistics
        $stats = [
            'total_properties' => Property::approved()->available()->count(),
            'featured_properties' => Property::featured()->count(),
            'total_owners' => \App\Models\User::where('role', 'owner')->count(),
        ];

        return view('home', compact('featuredProperties', 'latestProperties', 'stats'));
    }

    /**
     * Search properties
     */
    public function search(Request $request)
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
            ->paginate(12);

        return view('properties.search', compact('properties'));
    }

    /**
     * Show about page
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Show contact page
     */
    public function contact()
    {
        return view('contact');
    }
}