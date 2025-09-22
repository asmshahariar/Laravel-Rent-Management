<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /**
     * Feature a property listing
     */
    public function featureProperty(Request $request, Property $property)
    {
        $this->authorize('update', $property);

        $user = Auth::user();
        
        // Check if property is already featured
        if ($property->isFeatured()) {
            return back()->withErrors(['error' => 'This property is already featured']);
        }

        $featurePrice = 500; // ৳500 for 7 days featured listing
        
        // Create payment record
        $payment = Payment::create([
            'user_id' => $user->id,
            'property_id' => $property->id,
            'payment_type' => 'feature_listing',
            'amount' => $featurePrice,
            'payment_method' => $request->payment_method ?? 'sslcommerz',
            'transaction_id' => Str::uuid(),
            'status' => 'pending',
        ]);

        // Redirect to payment gateway
        return $this->processFeaturePayment($payment, $request->payment_method ?? 'sslcommerz');
    }

    /**
     * Process feature payment
     */
    private function processFeaturePayment(Payment $payment, string $method)
    {
        switch ($method) {
            case 'stripe':
                return $this->processStripeFeaturePayment($payment);
            case 'sslcommerz':
                return $this->processSSLCommerzFeaturePayment($payment);
            case 'bkash':
                return $this->processBkashFeaturePayment($payment);
            case 'nagad':
                return $this->processNagadFeaturePayment($payment);
            default:
                return redirect()->back()->withErrors(['error' => 'Invalid payment method']);
        }
    }

    /**
     * Process Stripe feature payment
     */
    private function processStripeFeaturePayment(Payment $payment)
    {
        // This would integrate with Stripe
        // For now, we'll simulate a successful payment
        $payment->update([
            'status' => 'completed',
            'gateway_transaction_id' => 'stripe_' . Str::random(10),
        ]);

        // Feature the property for 7 days
        $payment->property->update([
            'is_featured' => true,
            'featured_until' => now()->addDays(7),
        ]);

        return redirect()->route('properties.show', $payment->property)
            ->with('success', 'Property featured successfully!');
    }

    /**
     * Process SSLCommerz feature payment
     */
    private function processSSLCommerzFeaturePayment(Payment $payment)
    {
        // This would integrate with SSLCommerz
        // For now, redirect to a payment form
        return view('payments.feature-sslcommerz', compact('payment'));
    }

    /**
     * Process bKash feature payment
     */
    private function processBkashFeaturePayment(Payment $payment)
    {
        // This would integrate with bKash
        // For now, redirect to a payment form
        return view('payments.feature-bkash', compact('payment'));
    }

    /**
     * Process Nagad feature payment
     */
    private function processNagadFeaturePayment(Payment $payment)
    {
        // This would integrate with Nagad
        // For now, redirect to a payment form
        return view('payments.feature-nagad', compact('payment'));
    }

    /**
     * Handle feature payment callback
     */
    public function featurePaymentCallback(Request $request)
    {
        $transactionId = $request->get('transaction_id');
        $status = $request->get('status');
        
        $payment = Payment::where('transaction_id', $transactionId)->first();
        
        if (!$payment) {
            return redirect()->route('dashboard.properties')
                ->withErrors(['error' => 'Payment not found']);
        }

        if ($status === 'success') {
            $payment->update([
                'status' => 'completed',
                'gateway_transaction_id' => $request->get('gateway_transaction_id'),
                'gateway_response' => $request->all(),
            ]);

            // Feature the property for 7 days
            $payment->property->update([
                'is_featured' => true,
                'featured_until' => now()->addDays(7),
            ]);

            return redirect()->route('properties.show', $payment->property)
                ->with('success', 'Payment successful! Property featured for 7 days.');
        } else {
            $payment->update([
                'status' => 'failed',
                'gateway_response' => $request->all(),
            ]);

            return redirect()->route('properties.show', $payment->property)
                ->withErrors(['error' => 'Payment failed. Please try again.']);
        }
    }

    /**
     * Show payment history
     */
    public function history()
    {
        $payments = Auth::user()->payments()
            ->with(['subscription', 'property'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('payments.history', compact('payments'));
    }

    /**
     * Show payment details
     */
    public function show(Payment $payment)
    {
        $this->authorize('view', $payment);
        
        return view('payments.show', compact('payment'));
    }

    /**
     * Process manual payment verification (for local gateways)
     */
    public function verifyPayment(Request $request, Payment $payment)
    {
        $this->authorize('update', $payment);

        $request->validate([
            'gateway_transaction_id' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $payment->update([
            'status' => 'completed',
            'gateway_transaction_id' => $request->gateway_transaction_id,
            'notes' => $request->notes,
        ]);

        // Handle based on payment type
        if ($payment->payment_type === 'subscription') {
            $payment->subscription->update(['status' => 'completed']);
            
            // Update user subscription status
            $user = $payment->user;
            $user->update([
                'subscription_status' => 'pro',
                'subscription_expires_at' => $payment->subscription->expires_at,
            ]);
        } elseif ($payment->payment_type === 'feature_listing') {
            // Feature the property for 7 days
            $payment->property->update([
                'is_featured' => true,
                'featured_until' => now()->addDays(7),
            ]);
        }

        return redirect()->route('payments.show', $payment)
            ->with('success', 'Payment verified successfully!');
    }
}