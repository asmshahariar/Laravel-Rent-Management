<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Message;
use App\Models\Favorite;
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
            ];

            $recentProperties = Property::with('owner')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            $recentMessages = Message::with(['tenant', 'owner', 'property'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            return view('dashboard.index', compact('stats', 'recentProperties', 'recentMessages'));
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
        
        return response()->json(['success' => true]);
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
}