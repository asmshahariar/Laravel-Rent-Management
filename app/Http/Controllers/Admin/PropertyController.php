<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    /**
     * Display all properties for admin review
     */
    public function index()
    {
        $this->authorize('admin', Property::class);
        
        $properties = Property::with('owner')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        $stats = [
            'total' => Property::count(),
            'pending' => Property::where('status', 'pending')->count(),
            'active' => Property::where('status', 'active')->count(),
            'inactive' => Property::where('status', 'inactive')->count(),
        ];
        
        return view('admin.properties.index', compact('properties', 'stats'));
    }

    /**
     * Show property details
     */
    public function show(Property $property)
    {
        $this->authorize('admin', Property::class);
        
        $property->load(['owner', 'images']);
        
        return view('admin.properties.show', compact('property'));
    }

    /**
     * Approve a property
     */
    public function approve(Property $property)
    {
        $this->authorize('admin', Property::class);
        
        if ($property->status !== 'pending') {
            return back()->withErrors(['error' => 'Only pending properties can be approved']);
        }
        
        $property->update([
            'status' => 'active',
        ]);
        
        return back()->with('success', 'Property approved successfully!');
    }

    /**
     * Reject a property
     */
    public function reject(Property $property)
    {
        $this->authorize('admin', Property::class);
        
        if ($property->status !== 'pending') {
            return back()->withErrors(['error' => 'Only pending properties can be rejected']);
        }
        
        $property->update([
            'status' => 'inactive',
        ]);
        
        return back()->with('success', 'Property rejected successfully.');
    }

    /**
     * Get pending properties for quick review
     */
    public function pending()
    {
        $this->authorize('admin', Property::class);
        
        $pendingProperties = Property::with('owner')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.properties.pending', compact('pendingProperties'));
    }
}
