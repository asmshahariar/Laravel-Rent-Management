<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Favorite;
use App\Models\Message;
use App\Models\User;
use App\Notifications\NewMessageNotification;
use App\Services\ContentFilterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    /**
     * Display a listing of properties
     */
    public function index()
    {
        $properties = Property::approved()
            ->available()
            ->with('owner')
            ->orderBy('is_featured', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('properties.index', compact('properties'));
    }

    /**
     * Show the form for creating a new property
     */
    public function create()
    {
        $this->authorize('create', Property::class);
        
        return view('properties.create');
    }

    /**
     * Store a newly created property
     */
    public function store(Request $request)
    {
        $this->authorize('create', Property::class);

        // Check if user can create more properties
        $user = Auth::user();
        if (!$user->canCreateProperty()) {
            if ($user->isFree() && $user->isOwner()) {
                return redirect()->back()
                    ->withErrors(['error' => 'You have reached the maximum limit of 2 active properties for free users. Upgrade to Pro for unlimited properties.'])
                    ->withInput();
            }
            return redirect()->back()
                ->withErrors(['error' => 'You cannot create more properties at this time.'])
                ->withInput();
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'rent_amount' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'area' => 'required|string|max:255',
            'property_type' => 'required|in:apartment,house,flat,duplex,villa',
            'bedrooms' => 'required|integer|min:1',
            'bathrooms' => 'required|integer|min:1',
            'balconies' => 'integer|min:0',
            'floor_number' => 'nullable|string',
            'total_floors' => 'nullable|string',
            'size_sqft' => 'nullable|numeric|min:0',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'amenities' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['owner_id'] = Auth::id();
        
        // Set default values for required fields
        $data['status'] = 'pending';
        $data['is_featured'] = false;
        $data['is_available'] = true;
        $data['views_count'] = 0;
        $data['inquiries_count'] = 0;

        // Handle image uploads
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('properties', $filename, 'public');
                $images[] = $path;
            }
            $data['images'] = $images;
        }

        // Check if user can create more properties
        $user = Auth::user();
        $activeProperties = $user->properties()->where('status', '!=', 'rejected')->count();
        
        if (!$user->isPro() && $activeProperties >= 2) {
            return back()->with('error', 'You have reached the maximum limit of 2 properties for free users. Upgrade to Pro for unlimited listings.');
        }

        // Process amenities - convert string to array
        if (!empty($data['amenities'])) {
            $data['amenities'] = array_filter(array_map('trim', explode("\n", $data['amenities'])));
        } else {
            $data['amenities'] = [];
        }
        
        // Process boolean fields - ensure they are properly set
        $booleanFields = ['is_furnished', 'has_parking', 'has_elevator', 'has_generator', 'has_security', 'has_swimming_pool', 'has_gym'];
        foreach ($booleanFields as $field) {
            $data[$field] = isset($data[$field]) && $data[$field] == '1';
        }

        try {
            $property = Property::create($data);
            
            return redirect()->route('properties.show', $property)
                ->with('success', 'Property listed successfully! It will be reviewed by our team.');
        } catch (\Exception $e) {
            \Log::error('Property creation failed: ' . $e->getMessage());
            \Log::error('Data being saved: ' . json_encode($data));
            
            return back()->with('error', 'Failed to create property: ' . $e->getMessage())
                        ->withInput();
        }
    }

    /**
     * Display the specified property
     */
    public function show(Property $property)
    {
        // Increment view count
        $property->increment('views_count');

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

        return view('properties.show', compact('property', 'isFavorited', 'similarProperties'));
    }

    /**
     * Show the form for editing the specified property
     */
    public function edit(Property $property)
    {
        $this->authorize('update', $property);
        
        // Convert amenities array back to string for form display
        if (is_array($property->amenities)) {
            $property->amenities = implode("\n", $property->amenities);
        }
        
        return view('properties.edit', compact('property'));
    }

    /**
     * Update the specified property
     */
    public function update(Request $request, Property $property)
    {
        $this->authorize('update', $property);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'rent_amount' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'area' => 'required|string|max:255',
            'property_type' => 'required|in:apartment,house,flat,duplex,villa',
            'bedrooms' => 'required|integer|min:1',
            'bathrooms' => 'required|integer|min:1',
            'balconies' => 'integer|min:0',
            'floor_number' => 'nullable|string',
            'total_floors' => 'nullable|string',
            'size_sqft' => 'nullable|numeric|min:0',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'amenities' => 'nullable|string',
        ]);

        $data = $request->all();

        // Handle images - merge existing and new images
        $images = [];
        
        // Keep existing images that weren't removed
        if ($request->has('existing_images')) {
            $images = array_merge($images, $request->existing_images);
        }
        
        // Add new uploaded images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('properties', $filename, 'public');
                $images[] = $path;
            }
        }
        
        $data['images'] = $images;

        // Process amenities - convert string to array
        if (!empty($data['amenities'])) {
            $data['amenities'] = array_filter(array_map('trim', explode("\n", $data['amenities'])));
        } else {
            $data['amenities'] = [];
        }

        $property->update($data);

        return redirect()->route('properties.show', $property)
            ->with('success', 'Property updated successfully!');
    }

    /**
     * Delete a specific image from a property
     */
    public function deleteImage(Property $property, $imageIndex)
    {
        $this->authorize('update', $property);
        
        $images = $property->images;
        if (isset($images[$imageIndex])) {
            // Remove the image from storage
            $imagePath = $images[$imageIndex];
            if (Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            
            // Remove from array
            unset($images[$imageIndex]);
            $images = array_values($images); // Re-index array
            
            // Update property
            $property->update(['images' => $images]);
            
            return response()->json(['success' => true, 'message' => 'Image deleted successfully']);
        }
        
        return response()->json(['success' => false, 'message' => 'Image not found'], 404);
    }

    /**
     * Remove the specified property
     */
    public function destroy(Property $property)
    {
        $this->authorize('delete', $property);

        // Delete images
        if ($property->images) {
            foreach ($property->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $property->delete();

        return redirect()->route('dashboard.properties')
            ->with('success', 'Property deleted successfully!');
    }

    /**
     * Toggle favorite status
     */
    public function toggleFavorite(Property $property)
    {
        $user = Auth::user();
        
        if (!$user->isTenant()) {
            return response()->json(['error' => 'Only tenants can favorite properties'], 403);
        }

        // Check favorite limit for free users
        if (!$user->isPro()) {
            $favoriteCount = $user->favorites()->count();
            if ($favoriteCount >= 5) {
                return response()->json(['error' => 'You have reached the maximum limit of 5 favorites for free users. Upgrade to Pro for unlimited favorites.'], 403);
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

        $message = $isFavorited ? 'Property added to favorites!' : 'Property removed from favorites!';
        return response()->json([
            'isFavorited' => $isFavorited,
            'message' => $message
        ]);
    }

    /**
     * Send message to property owner
     */
    public function sendMessage(Request $request, Property $property)
    {
        $user = Auth::user();
        
        if (!$user->isTenant()) {
            return back()->withErrors(['error' => 'Only tenants can send messages']);
        }

        // Check message limit for free users
        if (!$user->isPro()) {
            $messageCount = $user->sentMessages()
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();
            
            if ($messageCount >= 3) {
                return back()->withErrors(['error' => 'You have reached the maximum limit of 3 messages per month for free users. Upgrade to Pro for unlimited messages.']);
            }
        }

        // Validate message content with content filtering
        $validationRules = array_merge([
            'tenant_phone' => 'nullable|string|max:20',
            'tenant_email' => 'nullable|email|max:255',
        ], ContentFilterService::getValidationRules());
        
        $request->validate($validationRules);

        // Generate conversation ID
        $conversationId = Message::generateConversationId($user->id, $property->owner_id, $property->id);

        $message = Message::create([
            'conversation_id' => $conversationId,
            'sender_id' => $user->id,
            'receiver_id' => $property->owner_id,
            'sender_type' => 'tenant',
            'is_reply' => false,
            'tenant_id' => $user->id, // Keep for backward compatibility
            'owner_id' => $property->owner_id, // Keep for backward compatibility
            'property_id' => $property->id,
            'message' => $request->message,
            'tenant_phone' => $request->tenant_phone,
            'tenant_email' => $request->tenant_email,
        ]);

        // Send notification to the property owner
        $owner = User::find($property->owner_id);
        if ($owner) {
            $owner->notify(new NewMessageNotification($message));
        }

        // Increment inquiries count
        $property->increment('inquiries_count');

        return back()->with('success', 'Message sent successfully! The owner will be notified.');
    }

    /**
     * Admin index - show all properties for management
     */
    public function adminIndex()
    {
        $this->authorize('admin', Property::class);
        
        $properties = Property::with('owner')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        $stats = [
            'total' => Property::count(),
            'pending' => Property::where('status', 'pending')->count(),
            'approved' => Property::where('status', 'approved')->count(),
            'rejected' => Property::where('status', 'rejected')->count(),
        ];
        
        return view('admin.properties.index', compact('properties', 'stats'));
    }

    /**
     * Approve a pending property (Admin only)
     */
    public function approve(Property $property)
    {
        $this->authorize('admin', Property::class);
        
        $property->update([
            'status' => 'approved',
            'is_available' => true
        ]);

        return back()->with('success', 'Property approved successfully!');
    }

    /**
     * Reject a pending property (Admin only)
     */
    public function reject(Property $property)
    {
        $this->authorize('admin', Property::class);
        
        $property->update([
            'status' => 'rejected',
            'is_available' => false
        ]);

        return back()->with('success', 'Property rejected successfully!');
    }

    /**
     * Search properties with advanced filters
     */
    public function search(Request $request)
    {
        $query = Property::where('status', 'approved')
            ->where('is_available', true);

        // Get user and check if they're Pro
        $user = Auth::user();
        $isPro = $user && $user->isPro();

        // Basic search parameters (available to all users)
        if ($request->filled('location')) {
            $query->where(function($q) use ($request) {
                $q->where('location', 'like', '%' . $request->location . '%')
                  ->orWhere('area', 'like', '%' . $request->location . '%')
                  ->orWhere('address', 'like', '%' . $request->location . '%');
            });
        }

        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        // Only allow basic max_rent for free users (preset values)
        if ($request->filled('max_rent')) {
            $query->where('rent_amount', '<=', $request->max_rent);
        }

        // Advanced search parameters (Pro users only)
        if ($isPro) {
            if ($request->filled('bedrooms')) {
                $query->where('bedrooms', $request->bedrooms);
            }

            if ($request->filled('bathrooms')) {
                $query->where('bathrooms', $request->bathrooms);
            }

            if ($request->filled('is_furnished')) {
                $query->where('is_furnished', $request->is_furnished);
            }

            if ($request->filled('has_parking')) {
                $query->where('has_parking', $request->has_parking);
            }

            // Advanced price range (Pro only)
            if ($request->filled('min_rent')) {
                $query->where('rent_amount', '>=', $request->min_rent);
            }

            if ($request->filled('max_rent_advanced')) {
                $query->where('rent_amount', '<=', $request->max_rent_advanced);
            }

            if ($request->filled('min_size')) {
                $query->where('size_sqft', '>=', $request->min_size);
            }

            if ($request->filled('max_size')) {
                $query->where('size_sqft', '<=', $request->max_size);
            }

            if ($request->filled('amenities')) {
                $amenities = $request->amenities;
                $query->where(function($q) use ($amenities) {
                    foreach ($amenities as $amenity) {
                        $q->orWhereJsonContains('amenities', $amenity);
                    }
                });
            }
        } else {
            // For free users, ignore any advanced search parameters they might try to send
            // This prevents manipulation of the form to access Pro features
            $request->replace($request->only(['location', 'property_type', 'max_rent']));
        }

        // Order by featured first, then by created date
        $properties = $query->orderBy('is_featured', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        // Get search filters for display (only show what user is allowed to use)
        $allowedFilters = ['location', 'property_type', 'max_rent'];
        if ($isPro) {
            $allowedFilters = array_merge($allowedFilters, [
                'bedrooms', 'bathrooms', 'is_furnished', 'has_parking',
                'min_rent', 'max_rent_advanced', 'min_size', 'max_size', 'amenities'
            ]);
        }
        
        $filters = $request->only($allowedFilters);

        // Debug information
        \Log::info('Search Results', [
            'total_properties' => $properties->total(),
            'current_page' => $properties->currentPage(),
            'filters' => $filters,
            'is_pro' => $isPro
        ]);

        return view('properties.search', compact('properties', 'filters'));
    }
}