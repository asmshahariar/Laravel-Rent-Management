<x-app-layout>
    <x-slot name="title">Admin - Pending Payments</x-slot>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8">
        <!-- Header -->
        <div class="mb-6 sm:mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Pending Payments</h1>
                    <p class="text-gray-600 mt-1 sm:mt-2 text-sm sm:text-base">Review and approve pending payments</p>
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('admin.payments.index') }}" class="bg-gray-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-md hover:bg-gray-700 transition duration-200 text-center text-sm sm:text-base">
                        All Payments
                    </a>
                    <a href="{{ route('dashboard.index') }}" class="bg-blue-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-md hover:bg-blue-700 transition duration-200 text-center text-sm sm:text-base">
                        Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Pending Payments -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-200">
                <h2 class="text-lg sm:text-xl font-semibold text-gray-900">Payments Awaiting Approval</h2>
                <p class="text-sm text-gray-600 mt-1">{{ $pendingPayments->total() }} payments pending review</p>
            </div>
            
            @if($pendingPayments->count() > 0)
                <!-- Debug Info (remove in production) -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                    <p class="text-sm text-blue-800">
                        <strong>Debug:</strong> Found {{ $pendingPayments->count() }} pending payments. 
                        Total: {{ $pendingPayments->total() }}. 
                        Current page: {{ $pendingPayments->currentPage() }}.
                    </p>
                </div>
                
                <!-- Mobile Card View -->
                <div class="block md:hidden">
                    @foreach($pendingPayments as $payment)
                        <div class="p-4 border-b border-gray-200 last:border-b-0">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Payment #{{ $payment->id }}</div>
                                    <div class="text-xs text-gray-500">{{ Str::limit($payment->transaction_id, 15) }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-medium text-gray-900">৳{{ number_format($payment->amount, 2) }}</div>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ ucfirst($payment->payment_method) }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="space-y-2 mb-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">User:</span>
                                    <span class="font-medium text-gray-900">{{ $payment->user->name }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Email:</span>
                                    <span class="text-gray-900 text-xs">{{ Str::limit($payment->user->email, 20) }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Date:</span>
                                    <span class="text-gray-900">{{ $payment->created_at->format('M d, Y') }}</span>
                                </div>
                                @if($payment->gateway_transaction_id && !str_starts_with($payment->gateway_transaction_id, 'manual_approval_'))
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Transaction ID:</span>
                                    <span class="text-blue-600 font-medium text-xs">{{ Str::limit($payment->gateway_transaction_id, 15) }}</span>
                                </div>
                                @endif
                            </div>
                            
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.payments.show', $payment) }}" class="flex-1 bg-blue-600 text-white px-3 py-2 rounded-md text-center text-sm hover:bg-blue-700 transition duration-200">
                                    View
                                </a>
                                <form method="POST" action="{{ route('admin.payments.approve', $payment) }}" class="flex-1" onsubmit="return confirm('Approve this payment and upgrade user to Pro plan?')">
                                    @csrf
                                    <button type="submit" class="w-full bg-green-600 text-white px-3 py-2 rounded-md text-sm hover:bg-green-700 transition duration-200">
                                        Approve
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="flex-1" onsubmit="return confirm('Reject this payment?')">
                                    @csrf
                                    <button type="submit" class="w-full bg-red-600 text-white px-3 py-2 rounded-md text-sm hover:bg-red-700 transition duration-200">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Desktop Table View -->
                <div class="hidden md:block overflow-x-auto">
                    <!-- Debug: Desktop table should be visible on md+ screens -->
                    <div class="bg-green-50 border border-green-200 rounded-lg p-2 mb-4">
                        <p class="text-xs text-green-800">Debug: Desktop table view active</p>
                    </div>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Details</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User Information</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount & Method</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($pendingPayments as $payment)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">Payment #{{ $payment->id }}</div>
                                        <div class="text-sm text-gray-500">Transaction: {{ Str::limit($payment->transaction_id, 25) }}</div>
                                        @if($payment->gateway_transaction_id && !str_starts_with($payment->gateway_transaction_id, 'manual_approval_'))
                                            <div class="text-xs text-blue-600 font-medium">Manual ID: {{ Str::limit($payment->gateway_transaction_id, 20) }}</div>
                                        @endif
                                        <div class="text-xs text-gray-400 mt-1">{{ ucfirst($payment->payment_type) }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $payment->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $payment->user->email }}</div>
                                        <div class="text-xs text-gray-400">{{ $payment->user->phone ?? 'No phone' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-lg font-semibold text-gray-900">৳{{ number_format($payment->amount, 2) }}</div>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-1">
                                            {{ ucfirst($payment->payment_method) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">{{ $payment->created_at->format('M d, Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $payment->created_at->format('h:i A') }}</div>
                                        <div class="text-xs text-gray-400">{{ $payment->created_at->diffForHumans() }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col space-y-2">
                                            <a href="{{ route('admin.payments.show', $payment) }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                                View Details
                                            </a>
                                            <div class="flex space-x-2">
                                                <form method="POST" action="{{ route('admin.payments.approve', $payment) }}" class="inline" onsubmit="return confirm('Approve this payment and upgrade user to Pro plan?')">
                                                    @csrf
                                                    <button type="submit" class="text-green-600 hover:text-green-900 text-sm font-medium bg-green-50 hover:bg-green-100 px-3 py-1 rounded-md transition-colors">
                                                        ✓ Approve
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="inline" onsubmit="return confirm('Reject this payment?')">
                                                    @csrf
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium bg-red-50 hover:bg-red-100 px-3 py-1 rounded-md transition-colors">
                                                        ✗ Reject
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($pendingPayments->hasPages())
                    <div class="px-4 sm:px-6 py-3 sm:py-4 border-t border-gray-200">
                        {{ $pendingPayments->links() }}
                    </div>
                @endif
            @else
                <div class="px-4 sm:px-6 py-8 sm:py-12 text-center">
                    <svg class="mx-auto h-8 w-8 sm:h-12 sm:w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No pending payments</h3>
                    <p class="mt-1 text-sm text-gray-500">All payments have been reviewed.</p>
                </div>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="mt-6 sm:mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
                <div class="flex items-center">
                    <div class="p-2 sm:p-3 rounded-full bg-green-100 text-green-600">
                        <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="ml-3 sm:ml-4">
                        <h3 class="text-sm sm:text-lg font-medium text-gray-900">Approve Payment</h3>
                        <p class="text-xs sm:text-sm text-gray-500">Manually verify and approve payments</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
                <div class="flex items-center">
                    <div class="p-2 sm:p-3 rounded-full bg-blue-100 text-blue-600">
                        <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <div class="ml-3 sm:ml-4">
                        <h3 class="text-sm sm:text-lg font-medium text-gray-900">View Details</h3>
                        <p class="text-xs sm:text-sm text-gray-500">Check payment information and user details</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-4 sm:p-6 sm:col-span-2 lg:col-span-1">
                <div class="flex items-center">
                    <div class="p-2 sm:p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                    <div class="ml-3 sm:ml-4">
                        <h3 class="text-sm sm:text-lg font-medium text-gray-900">Add Notes</h3>
                        <p class="text-xs sm:text-sm text-gray-500">Add notes for payment verification</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
