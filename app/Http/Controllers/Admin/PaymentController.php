<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Display all payments for admin review
     */
    public function index()
    {
        $this->authorize('admin', Payment::class);
        
        $payments = Payment::with(['user', 'subscription'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        $stats = [
            'total' => Payment::count(),
            'pending' => Payment::where('status', 'pending')->count(),
            'completed' => Payment::where('status', 'completed')->count(),
            'failed' => Payment::where('status', 'failed')->count(),
        ];
        
        return view('admin.payments.index', compact('payments', 'stats'));
    }

    /**
     * Show payment details
     */
    public function show(Payment $payment)
    {
        $this->authorize('admin', Payment::class);
        
        $payment->load(['user', 'subscription']);
        
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Manually approve a payment and make user Pro
     */
    public function approve(Payment $payment)
    {
        $this->authorize('admin', Payment::class);
        
        if ($payment->status !== 'pending') {
            return back()->withErrors(['error' => 'Only pending payments can be approved']);
        }
        
        // Update payment status
        $payment->update([
            'status' => 'completed',
            'gateway_transaction_id' => 'manual_approval_' . time(),
            'notes' => 'Manually approved by admin: ' . Auth::user()->name,
        ]);
        
        // Make user Pro
        $user = $payment->user;
        $user->update([
            'subscription_status' => 'pro',
            'subscription_expires_at' => now()->addMonth(), // 1 month Pro status
        ]);
        
        // Update subscription status if exists
        if ($payment->subscription) {
            $payment->subscription->update([
                'status' => 'completed',
                'starts_at' => now(),
                'expires_at' => now()->addMonth(),
            ]);
        }
        
        return back()->with('success', 'Payment approved! User is now Pro for 1 month.');
    }

    /**
     * Reject a payment
     */
    public function reject(Payment $payment)
    {
        $this->authorize('admin', Payment::class);
        
        if ($payment->status !== 'pending') {
            return back()->withErrors(['error' => 'Only pending payments can be rejected']);
        }
        
        $payment->update([
            'status' => 'failed',
            'notes' => 'Rejected by admin: ' . Auth::user()->name,
        ]);
        
        if ($payment->subscription) {
            $payment->subscription->update(['status' => 'failed']);
        }
        
        return back()->with('success', 'Payment rejected successfully.');
    }

    /**
     * Update payment notes
     */
    public function updateNotes(Request $request, Payment $payment)
    {
        $this->authorize('admin', Payment::class);
        
        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);
        
        $payment->update([
            'notes' => $request->notes,
        ]);
        
        return back()->with('success', 'Payment notes updated successfully.');
    }

    /**
     * Get pending payments for quick review
     */
    public function pending()
    {
        $this->authorize('admin', Payment::class);
        
        $pendingPayments = Payment::with(['user', 'subscription'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.payments.pending', compact('pendingPayments'));
    }
}
