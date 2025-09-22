<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    /**
     * Show subscription plans
     */
    public function index()
    {
        $user = Auth::user();
        
        $plans = [
            'tenant_pro' => [
                'name' => 'Tenant Pro',
                'price' => 100,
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

        $currentSubscription = $user->subscriptions()
            ->where('status', 'completed')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        return view('subscriptions.index', compact('plans', 'currentSubscription'));
    }

    /**
     * Show subscription form
     */
public function create(Request $request)
    {
        $plan = $request->get('plan');
        $validPlans = ['tenant_pro', 'owner_pro'];
        
        if (!in_array($plan, $validPlans)) {
            return redirect()->route('subscriptions.index')
                ->withErrors(['error' => 'Invalid subscription plan']);
        }

        $user = Auth::user();
        
        // Check if user already has an active Pro subscription
        if ($user->isPro()) {
            return redirect()->route('subscriptions.index')
                ->withErrors(['error' => 'You already have an active Pro subscription. You can renew after it expires on ' . $user->subscription_expires_at->format('M d, Y')]);
        }

        // Check if user is trying to buy the wrong plan for their role
        if (($user->isTenant() && $plan !== 'tenant_pro') || ($user->isOwner() && $plan !== 'owner_pro')) {
            return redirect()->route('subscriptions.index')
                ->withErrors(['error' => 'This plan is not available for your account type']);
        }

        $planDetails = $this->getPlanDetails($plan);
        
        return view('subscriptions.create', compact('plan', 'planDetails'));
    }

    /**
     * Process subscription payment
     */
public function store(Request $request)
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
            return redirect()->route('subscriptions.index')
                ->withErrors(['error' => 'You already have an active Pro subscription. You can renew after it expires on ' . $user->subscription_expires_at->format('M d, Y')]);
        }

        // Check if user is trying to buy the wrong plan for their role
        if (($user->isTenant() && $plan !== 'tenant_pro') || ($user->isOwner() && $plan !== 'owner_pro')) {
            return redirect()->route('subscriptions.index')
                ->withErrors(['error' => 'This plan is not available for your account type']);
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

        // Redirect to payment gateway
        return $this->processPayment($payment, $paymentMethod);
    }

    /**
     * Process payment based on method
     */
    private function processPayment(Payment $payment, string $method)
    {
        switch ($method) {
            case 'stripe':
                return $this->processStripePayment($payment);
            case 'sslcommerz':
                return $this->processSSLCommerzPayment($payment);
            case 'bkash':
                return $this->processBkashPayment($payment);
            case 'nagad':
                return $this->processNagadPayment($payment);
            default:
                return redirect()->back()->withErrors(['error' => 'Invalid payment method']);
        }
    }

    /**
     * Process Stripe payment
     */
    private function processStripePayment(Payment $payment)
    {
        // This would integrate with Stripe
        // For now, we'll simulate a successful payment
        $payment->update([
            'status' => 'completed',
            'gateway_transaction_id' => 'stripe_' . Str::random(10),
        ]);

        $payment->subscription->update(['status' => 'completed']);
        
        // Update user subscription status
        $user = $payment->user;
        $user->update([
            'subscription_status' => 'pro',
            'subscription_expires_at' => $payment->subscription->expires_at,
        ]);

        return redirect()->route('dashboard.index')
            ->with('success', 'Subscription activated successfully!');
    }

    /**
     * Process SSLCommerz payment
     */
    private function processSSLCommerzPayment(Payment $payment)
    {
        // This would integrate with SSLCommerz
        // For now, redirect to a payment form
        return view('payments.sslcommerz', compact('payment'));
    }

    /**
     * Process bKash payment
     */
    private function processBkashPayment(Payment $payment)
    {
        // This would integrate with bKash
        // For now, redirect to a payment form
        return view('payments.bkash', compact('payment'));
    }

    /**
     * Process Nagad payment
     */
    private function processNagadPayment(Payment $payment)
    {
        // This would integrate with Nagad
        // For now, redirect to a payment form
        return view('payments.nagad', compact('payment'));
    }

    /**
     * Handle payment callback
     */
    public function paymentCallback(Request $request)
    {
        $transactionId = $request->get('transaction_id');
        $status = $request->get('status');
        
        $payment = Payment::where('transaction_id', $transactionId)->first();
        
        if (!$payment) {
            return redirect()->route('subscriptions.index')
                ->withErrors(['error' => 'Payment not found']);
        }

        // Handle manual payment submissions (bKash/Nagad)
        if ($request->has('manual_transaction_id')) {
            $manualTransactionId = $request->get('manual_transaction_id');
            $phoneNumber = $request->get('bkash_number') ?? $request->get('nagad_number');
            
            // Validate required fields
            if (empty($manualTransactionId) || empty($phoneNumber)) {
                return redirect()->back()
                    ->withErrors(['error' => 'Please provide both transaction ID and phone number.'])
                    ->withInput();
            }
            
            // Update payment with manual transaction details
            $payment->update([
                'status' => 'pending', // Keep as pending for admin review
                'gateway_transaction_id' => $manualTransactionId,
                'gateway_response' => [
                    'manual_transaction_id' => $manualTransactionId,
                    'phone_number' => $phoneNumber,
                    'payment_method' => $payment->payment_method,
                    'submitted_at' => now()->toISOString(),
                ],
                'notes' => "Manual payment submission - {$payment->payment_method} transaction ID: {$manualTransactionId}, Phone: {$phoneNumber}",
            ]);

            return redirect()->route('dashboard.index')
                ->with('success', 'Payment details submitted successfully! Your payment is pending admin verification. You will be notified once approved.');
        }

        // Handle automatic payment processing (Stripe, SSLCommerz)
        if ($status === 'success') {
            $payment->update([
                'status' => 'completed',
                'gateway_transaction_id' => $request->get('gateway_transaction_id'),
                'gateway_response' => $request->all(),
            ]);

            $payment->subscription->update(['status' => 'completed']);
            
            // Update user subscription status
            $user = $payment->user;
            $user->update([
                'subscription_status' => 'pro',
                'subscription_expires_at' => $payment->subscription->expires_at,
            ]);

            return redirect()->route('dashboard.index')
                ->with('success', 'Payment successful! Subscription activated.');
        } else {
            $payment->update([
                'status' => 'failed',
                'gateway_response' => $request->all(),
            ]);

            return redirect()->route('subscriptions.index')
                ->withErrors(['error' => 'Payment failed. Please try again.']);
        }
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
            return redirect()->route('subscriptions.index')
                ->withErrors(['error' => 'No active subscription found']);
        }

        // Update subscription status
        $activeSubscription->update(['status' => 'cancelled']);
        
        // Update user subscription status
        $user->update([
            'subscription_status' => 'expired',
            'subscription_expires_at' => now(),
        ]);

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription cancelled successfully');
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
}