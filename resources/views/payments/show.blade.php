<x-app-layout>
    <x-slot name="title">Payment Details</x-slot>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Payment Details</h1>
            @if($payment->gateway_transaction_id && !str_starts_with($payment->gateway_transaction_id, 'manual_approval_'))
                <p class="text-gray-600 mt-2">Your Transaction ID: <span class="font-semibold text-blue-600">{{ $payment->gateway_transaction_id }}</span></p>
            @else
                <p class="text-gray-600 mt-2">Transaction ID: {{ $payment->transaction_id }}</p>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Payment Information -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Payment Information</h2>
                
                <div class="space-y-4">
                    @if($payment->gateway_transaction_id && !str_starts_with($payment->gateway_transaction_id, 'manual_approval_'))
                    <div class="flex justify-between">
                        <span class="text-gray-600">Your Transaction ID:</span>
                        <span class="font-semibold text-blue-600">{{ $payment->gateway_transaction_id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">System Transaction ID:</span>
                        <span class="font-semibold text-gray-500">{{ $payment->transaction_id }}</span>
                    </div>
                    @else
                    <div class="flex justify-between">
                        <span class="text-gray-600">Transaction ID:</span>
                        <span class="font-semibold">{{ $payment->transaction_id }}</span>
                    </div>
                    
                    @if($payment->gateway_transaction_id)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Gateway Transaction ID:</span>
                        <span class="font-semibold">{{ $payment->gateway_transaction_id }}</span>
                    </div>
                    @endif
                    @endif
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Amount:</span>
                        <span class="font-semibold text-lg">৳{{ number_format($payment->amount, 2) }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Payment Type:</span>
                        <span class="font-semibold">{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Payment Method:</span>
                        <span class="font-semibold">{{ ucfirst($payment->payment_method) }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="px-2 py-1 rounded text-sm font-semibold 
                            {{ $payment->status === 'completed' ? 'bg-green-100 text-green-800' : 
                               ($payment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                               ($payment->status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Date:</span>
                        <span class="font-semibold">{{ $payment->created_at->format('M d, Y H:i A') }}</span>
                    </div>
                    
                    @if($payment->notes)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Notes:</span>
                        <span class="font-semibold">{{ $payment->notes }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Related Information -->
            <div class="space-y-8">
                <!-- Subscription Information -->
                @if($payment->subscription)
                <div class="bg-white rounded-lg shadow-md p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Subscription Details</h2>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Plan:</span>
                            <span class="font-semibold">{{ ucfirst(str_replace('_', ' ', $payment->subscription->plan_name)) }}</span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-gray-600">Start Date:</span>
                            <span class="font-semibold">{{ $payment->subscription->starts_at->format('M d, Y') }}</span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-gray-600">Expires:</span>
                            <span class="font-semibold">{{ $payment->subscription->expires_at->format('M d, Y') }}</span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            <span class="px-2 py-1 rounded text-sm font-semibold 
                                {{ $payment->subscription->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($payment->subscription->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ ucfirst($payment->subscription->status) }}
                            </span>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Property Information -->
                @if($payment->property)
                <div class="bg-white rounded-lg shadow-md p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Property Details</h2>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Property:</span>
                            <span class="font-semibold">{{ $payment->property->title }}</span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-gray-600">Location:</span>
                            <span class="font-semibold">{{ $payment->property->location }}</span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-gray-600">Rent:</span>
                            <span class="font-semibold">{{ $payment->property->formatted_rent }}</span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-gray-600">Featured Until:</span>
                            <span class="font-semibold">{{ $payment->property->featured_until ? $payment->property->featured_until->format('M d, Y') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow-md p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Actions</h2>
                    
                    <div class="space-y-4">
                        @if($payment->status === 'pending')
                        <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <h3 class="font-semibold text-yellow-800 mb-2">Payment Pending</h3>
                            <p class="text-yellow-700 text-sm mb-4">Your payment is still being processed. Please wait for confirmation.</p>
                            <a href="#" class="text-yellow-800 hover:text-yellow-900 text-sm font-medium">Contact Support</a>
                        </div>
                        @elseif($payment->status === 'completed')
                        <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                            <h3 class="font-semibold text-green-800 mb-2">Payment Completed</h3>
                            <p class="text-green-700 text-sm mb-4">Your payment has been successfully processed.</p>
                            @if($payment->payment_type === 'subscription')
                                <a href="{{ route('dashboard.index') }}" class="text-green-800 hover:text-green-900 text-sm font-medium">Go to Dashboard</a>
                            @elseif($payment->payment_type === 'feature_listing')
                                <a href="{{ route('properties.show', $payment->property) }}" class="text-green-800 hover:text-green-900 text-sm font-medium">View Property</a>
                            @endif
                        </div>
                        @elseif($payment->status === 'failed')
                        <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                            <h3 class="font-semibold text-red-800 mb-2">Payment Failed</h3>
                            <p class="text-red-700 text-sm mb-4">Your payment could not be processed. Please try again.</p>
                            <a href="#" class="text-red-800 hover:text-red-900 text-sm font-medium">Retry Payment</a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Gateway Response -->
        @if($payment->gateway_response)
        <div class="mt-8 bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Gateway Response</h2>
            <div class="bg-gray-50 rounded-lg p-4">
                <pre class="text-sm text-gray-700 overflow-x-auto">{{ json_encode($payment->gateway_response, JSON_PRETTY_PRINT) }}</pre>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
