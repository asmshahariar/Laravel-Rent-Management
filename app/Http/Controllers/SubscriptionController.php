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
        try {
            // Check if bKash credentials are configured
            if (empty(config('payments.bkash.app_key')) || empty(config('payments.bkash.app_secret'))) {
                \Log::info('bKash credentials not configured, falling back to manual payment');
                return view('payments.bkash', compact('payment'));
            }

            $bkashService = new \App\Services\BkashPaymentService();
            $paymentData = $bkashService->createPayment($payment->amount);
            
            if ($paymentData && isset($paymentData['paymentID'])) {
                // Store payment ID for later verification
                $payment->update([
                    'gateway_transaction_id' => $paymentData['paymentID'],
                    'gateway_response' => $paymentData,
                ]);
                
                // Redirect to bKash payment page
                return redirect($paymentData['bkashURL']);
            }
            
            throw new Exception('Failed to create bKash payment');
        } catch (Exception $e) {
            \Log::error('bKash payment error: ' . $e->getMessage());
            \Log::info('Falling back to manual bKash payment');
            // Fallback to manual payment if API fails
            return view('payments.bkash', compact('payment'));
        }
    }

    /**
     * Process Nagad payment
     */
    private function processNagadPayment(Payment $payment)
    {
        try {
            // Check if Nagad credentials are configured
            if (empty(config('payments.nagad.merchant_id')) || empty(config('payments.nagad.merchant_private_key'))) {
                \Log::info('Nagad credentials not configured, falling back to manual payment');
                return view('payments.nagad', compact('payment'));
            }

            $nagadService = new \App\Services\NagadPaymentService();
            $orderId = 'ORDER_' . $payment->id . '_' . time();
            $paymentData = $nagadService->createPayment($payment->amount, $orderId);
            
            if ($paymentData && isset($paymentData['data']['callBackUrl'])) {
                // Store order ID for later verification
                $payment->update([
                    'gateway_transaction_id' => $orderId,
                    'gateway_response' => $paymentData,
                ]);
                
                // Redirect to Nagad payment page
                return redirect($paymentData['data']['callBackUrl']);
            }
            
            throw new Exception('Failed to create Nagad payment');
        } catch (Exception $e) {
            \Log::error('Nagad payment error: ' . $e->getMessage());
            \Log::info('Falling back to manual Nagad payment');
            // Fallback to manual payment if API fails
            return view('payments.nagad', compact('payment'));
        }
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
                'price' => 100,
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
     * Handle bKash payment callback
     */
    public function bkashCallback(Request $request)
    {
        try {
            $paymentID = $request->get('paymentID');
            $status = $request->get('status');
            
            if (!$paymentID) {
                return redirect()->route('subscriptions.index')
                    ->withErrors(['error' => 'Invalid payment callback']);
            }

            $payment = Payment::where('gateway_transaction_id', $paymentID)->first();
            
            if (!$payment) {
                return redirect()->route('subscriptions.index')
                    ->withErrors(['error' => 'Payment not found']);
            }

            if ($status === 'success') {
                $bkashService = new \App\Services\BkashPaymentService();
                $paymentResult = $bkashService->executePayment($paymentID);
                
                if ($paymentResult && $paymentResult['statusCode'] === '0000') {
                    // Payment successful
                    $payment->update([
                        'status' => 'completed',
                        'gateway_response' => array_merge($payment->gateway_response ?? [], $paymentResult),
                    ]);

                    $payment->subscription->update(['status' => 'completed']);
                    
                    // Update user subscription status
                    $user = $payment->user;
                    $user->update([
                        'subscription_status' => 'pro',
                        'subscription_expires_at' => $payment->subscription->expires_at,
                    ]);

                    return redirect()->route('dashboard.index')
                        ->with('success', 'Payment completed successfully! Your subscription has been activated.');
                }
            }

            // Payment failed
            $payment->update(['status' => 'failed']);
            
            return redirect()->route('subscriptions.index')
                ->withErrors(['error' => 'Payment failed. Please try again.']);
                
        } catch (Exception $e) {
            \Log::error('bKash callback error: ' . $e->getMessage());
            return redirect()->route('subscriptions.index')
                ->withErrors(['error' => 'Payment processing error. Please contact support.']);
        }
    }

    /**
     * Handle Nagad payment callback
     */
    public function nagadCallback(Request $request)
    {
        try {
            $paymentRefId = $request->get('paymentRefId');
            $orderId = $request->get('orderId');
            $status = $request->get('status');
            
            if (!$paymentRefId || !$orderId) {
                return redirect()->route('subscriptions.index')
                    ->withErrors(['error' => 'Invalid payment callback']);
            }

            $payment = Payment::where('gateway_transaction_id', $orderId)->first();
            
            if (!$payment) {
                return redirect()->route('subscriptions.index')
                    ->withErrors(['error' => 'Payment not found']);
            }

            if ($status === 'Success') {
                $nagadService = new \App\Services\NagadPaymentService();
                $paymentResult = $nagadService->completePayment($paymentRefId, $orderId);
                
                if ($paymentResult && $paymentResult['status'] === 'Success') {
                    // Payment successful
                    $payment->update([
                        'status' => 'completed',
                        'gateway_response' => array_merge($payment->gateway_response ?? [], $paymentResult),
                    ]);

                    $payment->subscription->update(['status' => 'completed']);
                    
                    // Update user subscription status
                    $user = $payment->user;
                    $user->update([
                        'subscription_status' => 'pro',
                        'subscription_expires_at' => $payment->subscription->expires_at,
                    ]);

                    return redirect()->route('dashboard.index')
                        ->with('success', 'Payment completed successfully! Your subscription has been activated.');
                }
            }

            // Payment failed
            $payment->update(['status' => 'failed']);
            
            return redirect()->route('subscriptions.index')
                ->withErrors(['error' => 'Payment failed. Please try again.']);
                
        } catch (Exception $e) {
            \Log::error('Nagad callback error: ' . $e->getMessage());
            return redirect()->route('subscriptions.index')
                ->withErrors(['error' => 'Payment processing error. Please contact support.']);
        }
    }
}