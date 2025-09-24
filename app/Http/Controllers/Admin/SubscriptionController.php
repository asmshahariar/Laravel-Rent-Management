<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    /**
     * Display all subscriptions for admin review
     */
    public function index()
    {
        $this->authorize('admin', Subscription::class);
        
        $subscriptions = Subscription::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        $stats = [
            'total' => Subscription::count(),
            'pending' => Subscription::where('status', 'pending')->count(),
            'completed' => Subscription::where('status', 'completed')->count(),
            'failed' => Subscription::where('status', 'failed')->count(),
            'cancelled' => Subscription::where('status', 'cancelled')->count(),
        ];
        
        return view('admin.subscriptions.index', compact('subscriptions', 'stats'));
    }

    /**
     * Show subscription details
     */
    public function show(Subscription $subscription)
    {
        $this->authorize('admin', Subscription::class);
        
        $subscription->load(['user', 'payments']);
        
        return view('admin.subscriptions.show', compact('subscription'));
    }

    /**
     * Manually approve a subscription
     */
    public function approve(Subscription $subscription)
    {
        $this->authorize('admin', Subscription::class);
        
        if ($subscription->status !== 'pending') {
            return back()->withErrors(['error' => 'Only pending subscriptions can be approved']);
        }
        
        // Update subscription status
        $subscription->update([
            'status' => 'completed',
            'starts_at' => now(),
            'expires_at' => now()->addYear(), // 1 year subscription
        ]);
        
        // Update user subscription status
        $user = $subscription->user;
        $user->update([
            'subscription_status' => 'pro',
            'subscription_expires_at' => $subscription->expires_at,
        ]);
        
        // Update related payments
        $subscription->payments()->update([
            'status' => 'completed',
            'notes' => 'Manually approved by admin: ' . Auth::user()->name,
        ]);
        
        return back()->with('success', 'Subscription approved successfully! User has been upgraded to Pro plan.');
    }

    /**
     * Reject a subscription
     */
    public function reject(Subscription $subscription)
    {
        $this->authorize('admin', Subscription::class);
        
        if ($subscription->status !== 'pending') {
            return back()->withErrors(['error' => 'Only pending subscriptions can be rejected']);
        }
        
        $subscription->update([
            'status' => 'failed',
        ]);
        
        // Update related payments
        $subscription->payments()->update([
            'status' => 'failed',
            'notes' => 'Rejected by admin: ' . Auth::user()->name,
        ]);
        
        return back()->with('success', 'Subscription rejected successfully.');
    }

    /**
     * Cancel a subscription
     */
    public function cancel(Subscription $subscription)
    {
        $this->authorize('admin', Subscription::class);
        
        if ($subscription->status === 'cancelled') {
            return back()->withErrors(['error' => 'Subscription is already cancelled']);
        }
        
        $subscription->update([
            'status' => 'cancelled',
        ]);
        
        // Update user subscription status
        $user = $subscription->user;
        $user->update([
            'subscription_status' => 'free',
            'subscription_expires_at' => null,
        ]);
        
        return back()->with('success', 'Subscription cancelled successfully.');
    }

    /**
     * Get pending subscriptions for quick review
     */
    public function pending()
    {
        $this->authorize('admin', Subscription::class);
        
        $pendingSubscriptions = Subscription::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.subscriptions.pending', compact('pendingSubscriptions'));
    }
}
