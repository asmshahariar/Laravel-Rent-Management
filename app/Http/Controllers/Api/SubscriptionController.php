<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    /**
     * Get subscription plans
     */
    public function plans()
    {
        $plans = [
            'tenant_pro' => [
                'name' => 'Tenant Pro',
                'price' => 299,
                'duration' => 'monthly',
                'features' => [
                    'Unlimited favorites',
                    'Unlimited messages to owners',
                    'Advanced search filters',
                    'Early access to new listings',
                    'No ads',
                    'Priority customer support'
                ]
            ],
            'owner_pro' => [
                'name' => 'Owner Pro',
                'price' => 999,
                'duration' => 'monthly',
                'features' => [
                    'Unlimited property listings',
                    'Featured property badge',
                    'Priority placement in search',
                    'Advanced analytics',
                    'Direct contact with tenants',
                    'Priority customer support'
                ]
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $plans
        ]);
    }

    /**
     * Get user's current subscription
     */
    public function current()
    {
        $user = Auth::user();
        
        $currentSubscription = $user->subscriptions()
            ->where('status', 'completed')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'subscription' => $currentSubscription,
                'is_pro' => $user->isPro(),
                'subscription_status' => $user->subscription_status,
                'subscription_expires_at' => $user->subscription_expires_at,
            ]
        ]);
    }

    /**
     * Get user's subscription history
     */
    public function history()
    {
        $subscriptions = Auth::user()->subscriptions()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $subscriptions
        ]);
    }

    /**
     * Subscribe to a plan
     */
public function subscribe(Request $request)
    {
        $request->validate([
            'plan' => 'required|in:tenant_pro,owner_pro',
            'payment_method' => 'required|in:stripe,sslcommerz,bkash,nagad',
        ]);

        $user = Auth::user();
        $plan = $request->plan;
        $paymentMethod = $request->payment_method;
        
        // Check if user already has an active Pro subscription
        if ($user->isPro()) {
            return response()->json([
                'success' => false,
                'message' => 'You already have an active Pro subscription. You can renew after it expires on ' . $user->subscription_expires_at->format('M d, Y')
            ], 400);
        }

        // Check if user is trying to buy the wrong plan for their role
        if (($user->isTenant() && $plan !== 'tenant_pro') || ($user->isOwner() && $plan !== 'owner_pro')) {
            return response()->json([
                'success' => false,
                'message' => 'This plan is not available for your account type'
            ], 400);
        }

        $planDetails = $this->getPlanDetails($plan);
        
        // Create subscription record
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_name' => $plan,
            'amount' => $planDetails['price'],
            'payment_method' => $paymentMethod,
            'transaction_id' => Str::uuid(),
            'status' => 'pending',
            'starts_at' => now(),
            'expires_at' => now()->addMonth(),
        ]);

        // Create payment record
        $payment = Payment::create([
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'payment_type' => 'subscription',
            'amount' => $planDetails['price'],
            'payment_method' => $paymentMethod,
            'transaction_id' => $subscription->transaction_id,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Subscription created successfully',
            'data' => [
                'subscription' => $subscription,
                'payment' => $payment,
                'payment_url' => $this->getPaymentUrl($payment, $paymentMethod)
            ]
        ]);
    }

    /**
     * Cancel subscription
     */
    public function cancel()
    {
        $user = Auth::user();
        
        $activeSubscription = $user->subscriptions()
            ->where('status', 'completed')
            ->where('expires_at', '>', now())
            ->first();

        if (!$activeSubscription) {
            return response()->json([
                'success' => false,
                'message' => 'No active subscription found'
            ], 400);
        }

        // Update subscription status
        $activeSubscription->update(['status' => 'cancelled']);
        
        // Update user subscription status
        $user->update([
            'subscription_status' => 'expired',
            'subscription_expires_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Subscription cancelled successfully'
        ]);
    }

    /**
     * Get payment history
     */
    public function payments()
    {
        $payments = Auth::user()->payments()
            ->with(['subscription', 'property'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }

    /**
     * Get plan details
     */
    private function getPlanDetails(string $plan): array
    {
        $plans = [
            'tenant_pro' => [
                'name' => 'Tenant Pro',
                'price' => 299,
                'duration' => 'monthly',
            ],
            'owner_pro' => [
                'name' => 'Owner Pro',
                'price' => 999,
                'duration' => 'monthly',
            ]
        ];

        return $plans[$plan] ?? [];
    }

    /**
     * Get payment URL based on method
     */
    private function getPaymentUrl(Payment $payment, string $method): string
    {
        // This would return the actual payment gateway URL
        // For now, return a placeholder
        return url("/api/payments/{$payment->id}/process/{$method}");
    }
}