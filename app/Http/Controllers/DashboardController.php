<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Message;
use App\Models\Favorite;
use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $stats = [
                'total_properties' => Property::count(),
                'pending_properties' => Property::where('status', 'pending')->count(),
                'approved_properties' => Property::where('status', 'approved')->count(),
                'total_users' => \App\Models\User::count(),
                'total_owners' => \App\Models\User::where('role', 'owner')->count(),
                'total_tenants' => \App\Models\User::where('role', 'tenant')->count(),
                'total_messages' => Message::count(),
                'total_favorites' => Favorite::count(),
                'total_ads' => Ad::count(),
                'active_ads' => Ad::where('is_active', true)->count(),
                'total_ad_views' => Ad::sum('view_count'),
                'total_ad_clicks' => Ad::sum('click_count'),
            ];

            $recentProperties = Property::with('owner')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            $recentMessages = Message::with(['tenant', 'owner', 'property'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            $recentAds = Ad::orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            return view('dashboard.index', compact('stats', 'recentProperties', 'recentMessages', 'recentAds'));
        } elseif ($user->isOwner()) {
            $stats = [
                'total_properties' => $user->properties()->count(),
                'active_properties' => $user->properties()->where('status', 'approved')->count(),
                'pending_properties' => $user->properties()->where('status', 'pending')->count(),
                'total_views' => $user->properties()->sum('views_count'),
                'total_inquiries' => $user->properties()->sum('inquiries_count'),
            ];

            $properties = $user->properties()
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            $recentMessages = Message::where('owner_id', $user->id)
                ->with(['tenant', 'property'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            return view('dashboard.index', compact('stats', 'properties', 'recentMessages'));
        } else {
            $favorites = $user->favorites()
                ->with('property.owner')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            $sentMessages = $user->sentMessages()
                ->with(['owner', 'property'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            return view('dashboard.index', compact('favorites', 'sentMessages'));
        }
    }


    /**
     * Show user's properties
     */
    public function properties()
    {
        $this->authorize('viewAny', Property::class);
        
        $properties = Auth::user()->properties()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('dashboard.properties', compact('properties'));
    }

    /**
     * Show user's favorites
     */
    public function favorites()
    {
        $favorites = Auth::user()->favorites()
            ->with('property.owner')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('dashboard.favorites', compact('favorites'));
    }

    /**
     * Show user's messages
     */
    public function messages()
    {
        $user = Auth::user();
        
        if ($user->isOwner()) {
            $messages = Message::where('owner_id', $user->id)
                ->with(['tenant', 'property'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        } else {
            $messages = $user->sentMessages()
                ->with(['owner', 'property'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        }

        return view('dashboard.messages', compact('messages'));
    }

    /**
     * Mark message as read
     */
    public function markMessageAsRead(Message $message)
    {
        $this->authorize('update', $message);
        
        $message->markAsRead();
        
        return response()->json([
            'success' => true,
            'message' => 'Message marked as read successfully!'
        ]);
    }

    /**
     * Show user's payments
     */
    public function payments()
    {
        $payments = Auth::user()->payments()
            ->with(['subscription', 'property'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('dashboard.payments', compact('payments'));
    }

    /**
     * Show user's subscriptions
     */
    public function subscriptions()
    {
        $subscriptions = Auth::user()->subscriptions()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('dashboard.subscriptions', compact('subscriptions'));
    }

    /**
     * Show ads management (Admin only)
     */
    public function ads()
    {
        $this->authorize('viewAny', Ad::class);
        
        $ads = Ad::orderBy('display_order')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('dashboard.ads', compact('ads'));
    }

    /**
     * Create new ad (Admin only)
     */
    public function createAd()
    {
        $this->authorize('create', Ad::class);
        
        return view('dashboard.ads.create');
    }

    /**
     * Store new ad (Admin only)
     */
    public function storeAd(Request $request)
    {
        $this->authorize('create', Ad::class);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'image_url' => 'nullable|url',
            'link_url' => 'nullable|url',
            'placement' => 'required|in:banner,sidebar,in-content,footer',
            'size' => 'required|in:small,medium,large',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        $data['display_order'] = $data['display_order'] ?? 0;

        Ad::create($data);

        return redirect()->route('dashboard.ads')
            ->with('success', 'Ad created successfully!');
    }

    /**
     * Edit ad (Admin only)
     */
    public function editAd(Ad $ad)
    {
        $this->authorize('update', $ad);
        
        return view('dashboard.ads.edit', compact('ad'));
    }

    /**
     * Update ad (Admin only)
     */
    public function updateAd(Request $request, Ad $ad)
    {
        $this->authorize('update', $ad);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'image_url' => 'nullable|url',
            'link_url' => 'nullable|url',
            'placement' => 'required|in:banner,sidebar,in-content,footer',
            'size' => 'required|in:small,medium,large',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        $data['display_order'] = $data['display_order'] ?? 0;

        $ad->update($data);

        return redirect()->route('dashboard.ads')
            ->with('success', 'Ad updated successfully!');
    }

    /**
     * Delete ad (Admin only)
     */
    public function deleteAd(Ad $ad)
    {
        $this->authorize('delete', $ad);
        
        $ad->delete();

        return redirect()->route('dashboard.ads')
            ->with('success', 'Ad deleted successfully!');
    }
}