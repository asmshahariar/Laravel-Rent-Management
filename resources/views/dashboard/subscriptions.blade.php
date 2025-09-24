<x-app-layout>
    <x-slot name="title">My Subscriptions</x-slot>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">My Subscriptions</h1>
                    <p class="text-gray-600 mt-2">Manage your subscription plans</p>
                </div>
                <a href="{{ route('subscriptions.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition duration-200">
                    View Plans
                </a>
            </div>
        </div>

        @if($subscriptions->count() > 0)
        <div class="space-y-6">
            @foreach($subscriptions as $subscription)
            <div class="bg-white rounded-lg shadow-md p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ ucfirst(str_replace('_', ' ', $subscription->plan_name)) }}</h2>
                        <p class="text-gray-600">Subscription Details</p>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold text-gray-900">৳{{ number_format($subscription->amount, 2) }}</div>
                        <div class="text-gray-600">per month</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Status</h3>
                        <p class="mt-1 text-lg font-semibold">
                            <span class="px-2 py-1 rounded text-sm font-semibold 
                                {{ $subscription->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($subscription->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                   ($subscription->status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                                {{ ucfirst($subscription->status) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Start Date</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $subscription->starts_at->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Expires</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $subscription->expires_at->format('M d, Y') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Payment Method</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ ucfirst($subscription->payment_method) }}</p>
                    </div>
                    <div>
                        @php
                            $payment = $subscription->payments()->latest()->first();
                            $manualTransactionId = $payment && $payment->gateway_transaction_id && !str_starts_with($payment->gateway_transaction_id, 'manual_approval_') ? $payment->gateway_transaction_id : null;
                        @endphp
                        
                        @if($manualTransactionId)
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Your Transaction ID</h3>
                            <p class="mt-1 text-lg font-semibold text-blue-600">{{ $manualTransactionId }}</p>
                            <p class="text-xs text-gray-500 mt-1">System ID: {{ $subscription->transaction_id }}</p>
                        @else
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Transaction ID</h3>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $subscription->transaction_id }}</p>
                        @endif
                    </div>
                </div>

                @if($subscription->status === 'completed')
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-green-800">Active Subscription</h4>
                            <p class="text-sm text-green-700">
                                Your subscription is active and will expire on {{ $subscription->expires_at->format('M d, Y') }}.
                            </p>
                        </div>
                    </div>
                </div>
                @elseif($subscription->status === 'pending')
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-yellow-800">Payment Pending</h4>
                            <p class="text-sm text-yellow-700">
                                Your payment is being processed. Please wait for confirmation.
                            </p>
                        </div>
                    </div>
                </div>
                @elseif($subscription->status === 'failed')
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-red-800">Payment Failed</h4>
                            <p class="text-sm text-red-700">
                                Your payment could not be processed. Please try again.
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                <div class="flex justify-end space-x-4">
                    @if($subscription->status === 'completed')
                        <form action="{{ route('subscriptions.cancel') }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel your subscription?')">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition duration-200">
                                Cancel Subscription
                            </button>
                        </form>
                    @elseif($subscription->status === 'failed')
                        <a href="{{ route('subscriptions.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                            Try Again
                        </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $subscriptions->links() }}
        </div>
        @else
        <!-- No Subscriptions -->
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No subscriptions found</h3>
            <p class="mt-1 text-sm text-gray-500">You haven't subscribed to any plans yet.</p>
            <div class="mt-6">
                <a href="{{ route('subscriptions.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                    View Subscription Plans
                </a>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
