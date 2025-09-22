<x-app-layout>
    <x-slot name="title">Payment History</x-slot>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Payment History</h1>
                    <p class="text-gray-600 mt-2">View all your payment transactions</p>
                </div>
                <a href="{{ route('subscriptions.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition duration-200">
                    Subscribe Now
                </a>
            </div>
        </div>

        @if($payments->count() > 0)
        <div class="space-y-6">
            @foreach($payments as $payment)
            <div class="bg-white rounded-lg shadow-md p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</h2>
                        <p class="text-gray-600">Payment Details</p>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold text-gray-900">৳{{ number_format($payment->amount, 2) }}</div>
                        <div class="text-gray-600">{{ $payment->created_at->format('M d, Y') }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Status</h3>
                        <p class="mt-1 text-lg font-semibold">
                            <span class="px-2 py-1 rounded text-sm font-semibold 
                                {{ $payment->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($payment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                   ($payment->status === 'failed' ? 'bg-red-100 text-red-800' : 
                                   ($payment->status === 'cancelled' ? 'bg-gray-100 text-gray-800' : 'bg-blue-100 text-blue-800'))) }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Payment Method</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ ucfirst($payment->payment_method) }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Transaction ID</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $payment->transaction_id }}</p>
                    </div>
                </div>

                @if($payment->property)
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Related Property</h3>
                    <div class="flex items-center">
                        <div class="flex-1">
                            <h4 class="text-lg font-semibold text-gray-900">{{ $payment->property->title }}</h4>
                            <p class="text-gray-600">{{ $payment->property->location }}</p>
                        </div>
                        <a href="{{ route('properties.show', $payment->property) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                            View Property
                        </a>
                    </div>
                </div>
                @endif

                @if($payment->notes)
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Notes</h3>
                    <p class="text-gray-900">{{ $payment->notes }}</p>
                </div>
                @endif

                @if($payment->status === 'completed')
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-green-800">Payment Successful</h4>
                            <p class="text-sm text-green-700">
                                Your payment has been processed successfully.
                            </p>
                        </div>
                    </div>
                </div>
                @elseif($payment->status === 'pending')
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
                @elseif($payment->status === 'failed')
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
                @elseif($payment->status === 'cancelled')
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-gray-800">Payment Cancelled</h4>
                            <p class="text-sm text-gray-700">
                                This payment was cancelled.
                            </p>
                        </div>
                    </div>
                </div>
                @elseif($payment->status === 'refunded')
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-blue-800">Payment Refunded</h4>
                            <p class="text-sm text-blue-700">
                                This payment has been refunded.
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('payments.show', $payment) }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                        View Details
                    </a>
                    @if($payment->status === 'failed')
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
            {{ $payments->links() }}
        </div>
        @else
        <!-- No Payments -->
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No payments found</h3>
            <p class="mt-1 text-sm text-gray-500">You haven't made any payments yet.</p>
            <div class="mt-6">
                <a href="{{ route('subscriptions.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                    View Subscription Plans
                </a>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
