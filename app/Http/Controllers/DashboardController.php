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

            $recentMessages = Message::where(function($query) use ($user) {
                $query->where('sender_id', $user->id)
                      ->orWhere('receiver_id', $user->id);
            })
            ->with(['property', 'sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

            return view('dashboard.index', compact('stats', 'properties', 'recentMessages'));
        } else {
            $favorites = $user->favorites()
                ->with('property.owner')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            $sentMessages = Message::where('sender_id', $user->id)
                ->with(['property', 'sender', 'receiver'])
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
        
        // Get all conversations for this user using new structure
        $messages = Message::where(function($query) use ($user) {
            $query->where('sender_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
        })
        ->with(['property', 'sender', 'receiver'])
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy('property_id');

        // Transform the grouped messages into conversation format
        $conversations = [];
        foreach ($messages as $propertyId => $propertyMessages) {
            $latestMessage = $propertyMessages->first();
            
            // Skip if no latest message or property
            if (!$latestMessage || !$latestMessage->property) {
                continue;
            }
            
            $property = $latestMessage->property;
            
            // Get the other user (not the current user)
            $otherUser = null;
            if ($latestMessage->sender_id === $user->id) {
                // Current user sent this message, so other user is the receiver
                $otherUser = $latestMessage->receiver;
            } else {
                // Current user received this message, so other user is the sender
                $otherUser = $latestMessage->sender;
            }
            
            // Skip if we can't determine the other user
            if (!$otherUser) {
                continue;
            }
            
            $unreadCount = $propertyMessages->where('is_read', false)
                ->where('receiver_id', $user->id)
                ->count();
            
            $conversations[$propertyId] = [
                'property' => $property,
                'tenant' => $otherUser->isTenant() ? $otherUser : null,
                'owner' => $otherUser->isOwner() ? $otherUser : null,
                'latest_message' => $latestMessage,
                'total_messages' => $propertyMessages->count(),
                'unread_count' => $unreadCount,
                'conversation_id' => $propertyId, // Use property ID for simplicity
            ];
        }

        return view('dashboard.messages', ['messages' => $conversations]);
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