<x-app-layout>
    <x-slot name="title">Subscription Plans</x-slot>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Subscription Plans</h1>
                    <p class="text-gray-600 mt-2">Choose the plan that's right for you</p>
                </div>
                <a href="{{ route('dashboard.subscriptions') }}" class="bg-gray-600 text-white px-6 py-3 rounded-md hover:bg-gray-700 transition duration-200">
                    My Subscriptions
                </a>
            </div>
        </div>

        <!-- Current Subscription Status -->
        @auth
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Current Plan</h2>
                    <p class="text-gray-600">Your current subscription status</p>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900">{{ ucfirst(Auth::user()->subscription_status) }}</div>
                    <div class="text-gray-600">Plan</div>
                </div>
            </div>
            
            @if(Auth::user()->isPro())
                <div class="mt-4 bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-green-800">Pro Subscription Active</h4>
                            <p class="text-sm text-green-700">
                                Your Pro subscription is active and will expire on {{ Auth::user()->subscription_expires_at->format('M d, Y') }}.
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="mt-4 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-yellow-800">Free Plan</h4>
                            <p class="text-sm text-yellow-700">
                                You're currently on the free plan. Upgrade to Pro for enhanced features.
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        @endauth

        <!-- Banner Ad -->
        <x-ad-display placement="header" />

        <!-- Subscription Plans -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Tenant Pro Plan -->
            <div class="bg-white rounded-lg shadow-md p-8 relative">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Tenant Pro</h2>
                    <p class="text-gray-600">Perfect for tenants looking for premium features</p>
                </div>
                
                <div class="text-center mb-8">
                    <div class="text-4xl font-bold text-blue-600">৳100</div>
                    <div class="text-gray-600">per month</div>
                </div>

                <div class="space-y-4 mb-8">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Unlimited favorites</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Unlimited messages to owners</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Advanced search filters</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Early access to new listings</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Ad-free experience</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Priority customer support</span>
                    </div>
                </div>

                @auth
                    @if(Auth::user()->isTenant())
                        @if(Auth::user()->isPro())
                            <div class="w-full bg-green-100 text-green-800 py-3 px-6 rounded-md text-center block">
                                <div class="flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Pro Active
                                </div>
                                <div class="text-sm mt-1">
                                    Expires {{ Auth::user()->subscription_expires_at->format('M d, Y') }}
                                </div>
                            </div>
                        @else
                            <a href="{{ route('subscriptions.create') }}?plan=tenant_pro" class="w-full bg-blue-600 text-white py-3 px-6 rounded-md hover:bg-blue-700 transition duration-200 text-center block">
                                Upgrade to Pro
                            </a>
                        @endif
                    @else
                        <button disabled class="w-full bg-gray-400 text-white py-3 px-6 rounded-md cursor-not-allowed text-center block">
                            For Tenants Only
                        </button>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="w-full bg-blue-600 text-white py-3 px-6 rounded-md hover:bg-blue-700 transition duration-200 text-center block">
                        Sign Up to Subscribe
                    </a>
                @endauth
            </div>

            <!-- Owner Pro Plan -->
            <div class="bg-white rounded-lg shadow-md p-8 relative">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Owner Pro</h2>
                    <p class="text-gray-600">Perfect for property owners and agents</p>
                </div>
                
                <div class="text-center mb-8">
                    <div class="text-4xl font-bold text-green-600">৳500</div>
                    <div class="text-gray-600">per month</div>
                </div>

                <div class="space-y-4 mb-8">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Unlimited property listings</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Featured property badge</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Priority placement in search</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Advanced analytics dashboard</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Lead management tools</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Priority customer support</span>
                    </div>
                </div>

                @auth
                    @if(Auth::user()->isOwner())
                        @if(Auth::user()->isPro())
                            <div class="w-full bg-green-100 text-green-800 py-3 px-6 rounded-md text-center block">
                                <div class="flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Pro Active
                                </div>
                                <div class="text-sm mt-1">
                                    Expires {{ Auth::user()->subscription_expires_at->format('M d, Y') }}
                                </div>
                            </div>
                        @else
                            <a href="{{ route('subscriptions.create') }}?plan=owner_pro" class="w-full bg-green-600 text-white py-3 px-6 rounded-md hover:bg-green-700 transition duration-200 text-center block">
                                Upgrade to Pro
                            </a>
                        @endif
                    @else
                        <button disabled class="w-full bg-gray-400 text-white py-3 px-6 rounded-md cursor-not-allowed text-center block">
                            For Owners Only
                        </button>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="w-full bg-green-600 text-white py-3 px-6 rounded-md hover:bg-green-700 transition duration-200 text-center block">
                        Sign Up to Subscribe
                    </a>
                @endauth
            </div>
        </div>

        <!-- In-Content Ad -->
        <x-ad-display placement="in-content" />

        <!-- Payment Methods -->
        <div class="mt-12 bg-gray-50 rounded-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Payment Methods</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="bg-blue-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Stripe</h3>
                    <p class="text-gray-600">International cards</p>
                </div>
                <div class="text-center">
                    <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">SSLCommerz</h3>
                    <p class="text-gray-600">Local payment gateway</p>
                </div>
                <div class="text-center">
                    <div class="bg-pink-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">bKash</h3>
                    <p class="text-gray-600">Mobile financial service</p>
                </div>
                <div class="text-center">
                    <div class="bg-purple-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Nagad</h3>
                    <p class="text-gray-600">Digital wallet</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>