<x-app-layout>
    <x-slot name="title">Admin - Payment Details</x-slot>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8">
        <!-- Header -->
        <div class="mb-6 sm:mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Payment Details</h1>
                    <p class="text-gray-600 mt-1 sm:mt-2 text-sm sm:text-base">Payment #{{ $payment->id }}</p>
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('admin.payments.index') }}" class="bg-gray-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-md hover:bg-gray-700 transition duration-200 text-center text-sm sm:text-base">
                        Back to Payments
                    </a>
                    @if($payment->status === 'pending')
                        <form method="POST" action="{{ route('admin.payments.approve', $payment) }}" class="inline" onsubmit="return confirm('Approve this payment and upgrade user to Pro plan?')">
                            @csrf
                            <button type="submit" class="w-full sm:w-auto bg-green-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-md hover:bg-green-700 transition duration-200 text-sm sm:text-base">
                                Approve Payment
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
            <!-- Payment Information -->
            <div class="lg:col-span-2 space-y-4 sm:space-y-6">
                <!-- Payment Status Card -->
                <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 space-y-2 sm:space-y-0">
                        <h2 class="text-lg sm:text-xl font-semibold text-gray-900">Payment Status</h2>
                        @if($payment->status === 'completed')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Completed
                            </span>
                        @elseif($payment->status === 'pending')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                </svg>
                                Pending
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                </svg>
                                Failed
                            </span>
                        @endif
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Payment ID</label>
                            <p class="text-lg font-semibold text-gray-900">#{{ $payment->id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Transaction ID</label>
                            <p class="text-sm text-gray-900 font-mono">{{ $payment->transaction_id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Amount</label>
                            <p class="text-2xl font-bold text-gray-900">৳{{ number_format($payment->amount, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                {{ ucfirst($payment->payment_method) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Type</label>
                            <p class="text-sm text-gray-900">{{ ucfirst($payment->payment_type) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Created Date</label>
                            <p class="text-sm text-gray-900">{{ $payment->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Manual Transaction Details (for bKash/Nagad) -->
                @if($payment->payment_method === 'bkash' || $payment->payment_method === 'nagad')
                <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
                    <h2 class="text-lg sm:text-xl font-semibold text-gray-900 mb-4">Manual Transaction Details</h2>
                    
                    @if($payment->gateway_response && isset($payment->gateway_response['manual_transaction_id']))
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Manual Transaction ID</label>
                                <p class="text-lg font-semibold text-gray-900 font-mono">{{ $payment->gateway_response['manual_transaction_id'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                <p class="text-lg font-semibold text-gray-900">{{ $payment->gateway_response['phone_number'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Submitted At</label>
                                <p class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($payment->gateway_response['submitted_at'])->format('M d, Y h:i A') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                    {{ $payment->payment_method === 'bkash' ? 'bg-pink-100 text-pink-800' : 'bg-green-100 text-green-800' }}">
                                    {{ ucfirst($payment->payment_method) }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Verification Instructions -->
                        <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <h4 class="text-sm font-semibold text-yellow-800 mb-2">Verification Instructions:</h4>
                            <ol class="text-sm text-yellow-700 space-y-1 list-decimal list-inside">
                                <li>Check the transaction ID: <strong>{{ $payment->gateway_response['manual_transaction_id'] }}</strong></li>
                                <li>Verify the phone number: <strong>{{ $payment->gateway_response['phone_number'] }}</strong></li>
                                <li>Confirm the amount: <strong>৳{{ number_format($payment->amount, 2) }}</strong></li>
                                <li>Cross-check with {{ ucfirst($payment->payment_method) }} records if needed</li>
                                <li>Click "Approve Payment" if verification is successful</li>
                            </ol>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-gray-500">No manual transaction details available.</p>
                        </div>
                    @endif
                </div>
                @endif

                <!-- User Information -->
                <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
                    <h2 class="text-lg sm:text-xl font-semibold text-gray-900 mb-4">User Information</h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $payment->user->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <p class="text-sm text-gray-900">{{ $payment->user->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <p class="text-sm text-gray-900">{{ $payment->user->phone ?? 'Not provided' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                {{ ucfirst($payment->user->role) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Current Subscription</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $payment->user->subscription_status === 'pro' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($payment->user->subscription_status) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Member Since</label>
                            <p class="text-sm text-gray-900">{{ $payment->user->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Subscription Information -->
                @if($payment->subscription)
                <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
                    <h2 class="text-lg sm:text-xl font-semibold text-gray-900 mb-4">Subscription Information</h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Plan Name</label>
                            <p class="text-lg font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $payment->subscription->plan_name)) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Subscription Status</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $payment->subscription->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($payment->subscription->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($payment->subscription->status) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Starts At</label>
                            <p class="text-sm text-gray-900">{{ $payment->subscription->starts_at ? $payment->subscription->starts_at->format('M d, Y') : 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Expires At</label>
                            <p class="text-sm text-gray-900">{{ $payment->subscription->expires_at ? $payment->subscription->expires_at->format('M d, Y') : 'N/A' }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Notes Section -->
                <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
                    <h2 class="text-lg sm:text-xl font-semibold text-gray-900 mb-4">Payment Notes</h2>
                    
                    <form method="POST" action="{{ route('admin.payments.update-notes', $payment) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <textarea name="notes" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Add notes about this payment...">{{ $payment->notes }}</textarea>
                        </div>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                            Update Notes
                        </button>
                    </form>
                </div>
            </div>

            <!-- Sidebar Actions -->
            <div class="space-y-4 sm:space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    
                    <div class="space-y-3">
                        @if($payment->status === 'pending')
                            <form method="POST" action="{{ route('admin.payments.approve', $payment) }}" onsubmit="return confirm('Approve this payment and upgrade user to Pro plan?')">
                                @csrf
                                <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition duration-200 flex items-center justify-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Approve Payment
                                </button>
                            </form>
                            
                            <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" onsubmit="return confirm('Reject this payment?')">
                                @csrf
                                <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition duration-200 flex items-center justify-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Reject Payment
                                </button>
                            </form>
                        @endif
                        
                        <a href="{{ route('admin.users.show', $payment->user) }}" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            View User Profile
                        </a>
                    </div>
                </div>

                <!-- Payment History -->
                <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-4">User's Payment History</h3>
                    
                    @php
                        $userPayments = $payment->user->payments()->latest()->take(5)->get();
                    @endphp
                    
                    @if($userPayments->count() > 0)
                        <div class="space-y-3">
                            @foreach($userPayments as $userPayment)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-md {{ $userPayment->id === $payment->id ? 'ring-2 ring-blue-500' : '' }}">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">৳{{ number_format($userPayment->amount, 2) }}</p>
                                        <p class="text-xs text-gray-500">{{ $userPayment->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                        {{ $userPayment->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                           ($userPayment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($userPayment->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500">No payment history found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
