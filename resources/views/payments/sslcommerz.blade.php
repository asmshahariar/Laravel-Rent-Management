<x-app-layout>
    <x-slot name="title">Payment - SSLCommerz</x-slot>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Complete Your Payment</h1>
            <p class="text-gray-600 mt-2">Secure payment through SSLCommerz</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Payment Details -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Payment Details</h2>
                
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
                        <span class="text-gray-600">Payment Type:</span>
                        <span class="font-semibold">{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-sm font-semibold">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </div>
                </div>

                <div class="mt-8 p-4 bg-blue-50 rounded-lg">
                    <h3 class="font-semibold text-blue-900 mb-2">Payment Instructions</h3>
                    <ol class="text-sm text-blue-800 space-y-1">
                        <li>1. Click the "Pay Now" button below</li>
                        <li>2. You will be redirected to SSLCommerz payment page</li>
                        <li>3. Complete your payment using your preferred method</li>
                        <li>4. You will be redirected back to our site</li>
                        <li>5. Your subscription will be activated automatically</li>
                    </ol>
                </div>
            </div>

            <!-- Payment Form -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">SSLCommerz Payment</h2>
                
                <form action="{{ route('subscriptions.callback') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="transaction_id" value="{{ $payment->transaction_id }}">
                    
                    <!-- Payment Method Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Select Payment Method</label>
                        <div class="space-y-3">
                            <label class="flex items-center p-3 border border-gray-300 rounded-md cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="card" class="mr-3" checked>
                                <div class="flex items-center">
                                    <svg class="w-8 h-8 mr-3" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M13.976 9.15c-2.172-.806-3.356-1.426-3.356-2.409 0-.831.683-1.305 1.901-1.305 2.227 0 4.515.858 6.09 1.631l.89-5.494C18.252.274 15.697 0 12.165 0 9.667 0 7.589.654 6.104 1.872 4.56 3.147 3.757 4.992 3.757 7.218c0 4.039 2.467 5.76 6.476 7.219 2.585.92 3.445 1.574 3.445 2.583 0 .98-.84 1.573-2.354 1.573-1.875 0-4.965-.921-6.99-2.109l-.9 5.555C5.175 22.99 8.385 24 11.714 24c2.641 0 4.843-.624 6.328-1.813 1.664-1.305 2.525-3.236 2.525-5.732 0-4.128-2.524-5.851-6.591-7.305z"/>
                                    </svg>
                                    <span>Credit/Debit Card</span>
                                </div>
                            </label>
                            
                            <label class="flex items-center p-3 border border-gray-300 rounded-md cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="mobile_banking" class="mr-3">
                                <div class="flex items-center">
                                    <svg class="w-8 h-8 mr-3" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                    </svg>
                                    <span>Mobile Banking</span>
                                </div>
                            </label>
                            
                            <label class="flex items-center p-3 border border-gray-300 rounded-md cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="bank_transfer" class="mr-3">
                                <div class="flex items-center">
                                    <svg class="w-8 h-8 mr-3" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                    </svg>
                                    <span>Bank Transfer</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="border-t pt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subscription Plan</span>
                                <span class="font-semibold">৳{{ number_format($payment->amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Processing Fee</span>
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
                        Pay Now - ৳{{ number_format($payment->amount, 2) }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Security Notice -->
        <div class="mt-8 bg-green-50 border border-green-200 rounded-lg p-6">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                <div>
                    <h3 class="text-lg font-semibold text-green-800">Secure Payment</h3>
                    <p class="text-green-700">SSLCommerz is a trusted payment gateway in Bangladesh. Your payment information is encrypted and secure.</p>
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
                    <h4 class="font-semibold mb-2">SSLCommerz Support</h4>
                    <p>For SSLCommerz related issues, contact their support at support@sslcommerz.com</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
