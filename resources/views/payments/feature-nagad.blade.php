<x-app-layout>
    <x-slot name="title">Feature Property - Nagad</x-slot>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Feature Your Property</h1>
            <p class="text-gray-600 mt-2">Make your property stand out with featured listing</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Payment Details -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Feature Listing Details</h2>
                
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Transaction ID:</span>
                        <span class="font-semibold">{{ $payment->transaction_id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Amount:</span>
                        <span class="font-semibold text-lg">৳{{ number_format($payment->amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Duration:</span>
                        <span class="font-semibold">7 Days</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-sm font-semibold">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </div>
                </div>

                <div class="mt-8 p-4 bg-green-50 rounded-lg">
                    <h3 class="font-semibold text-green-900 mb-2">Featured Listing Benefits</h3>
                    <ul class="text-sm text-green-800 space-y-1">
                        <li>• Featured badge on your property</li>
                        <li>• Priority placement in search results</li>
                        <li>• Higher visibility to potential tenants</li>
                        <li>• 7 days of featured status</li>
                        <li>• Increased inquiries and views</li>
                    </ul>
                </div>
            </div>

            <!-- Payment Form -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Nagad Payment</h2>
                
                <form action="{{ route('payments.callback') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="transaction_id" value="{{ $payment->transaction_id }}">
                    
                    <!-- Nagad Number -->
                    <div>
                        <label for="nagad_number" class="block text-sm font-medium text-gray-700 mb-2">Nagad Mobile Number</label>
                        <input type="tel" id="nagad_number" name="nagad_number" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                               placeholder="01XXXXXXXXX" required>
                        <p class="text-sm text-gray-500 mt-1">Enter your Nagad registered mobile number</p>
                    </div>

                    <!-- Order Summary -->
                    <div class="border-t pt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Featured Listing (7 days)</span>
                                <span class="font-semibold">৳{{ number_format($payment->amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Nagad Fee</span>
                                <span class="font-semibold">৳0</span>
                            </div>
                            <div class="border-t pt-2">
                                <div class="flex justify-between">
                                    <span class="text-lg font-semibold text-gray-900">Total</span>
                                    <span class="text-lg font-semibold text-gray-900">৳{{ number_format($payment->amount, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-md hover:bg-green-700 transition duration-200 font-semibold">
                        Pay with Nagad - ৳{{ number_format($payment->amount, 2) }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Nagad Information -->
        <div class="mt-8 bg-green-50 border border-green-200 rounded-lg p-6">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                <div>
                    <h3 class="text-lg font-semibold text-green-800">About Nagad</h3>
                    <p class="text-green-700">Nagad is Bangladesh's leading mobile financial service provider. Your payment is secure and processed instantly.</p>
                </div>
            </div>
        </div>

        <!-- Help Section -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-blue-900 mb-4">Need Help?</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-800">
                <div>
                    <h4 class="font-semibold mb-2">Payment Issues</h4>
                    <p>If you encounter any payment issues, please contact our support team at support@renthub.com</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-2">Nagad Support</h4>
                    <p>For Nagad related issues, contact their support at 16167 or visit nagad.com.bd</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
