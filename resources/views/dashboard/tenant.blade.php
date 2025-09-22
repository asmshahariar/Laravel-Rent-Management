<div class="space-y-8">
    <!-- Subscription Status -->
    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Subscription Status</h2>
                <p class="text-gray-600">Your current subscription plan</p>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-gray-900">{{ ucfirst(Auth::user()->subscription_status) }}</div>
                <div class="text-gray-600">Plan</div>
            </div>
        </div>

        @if(Auth::user()->isPro())
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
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
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h4 class="text-sm font-medium text-yellow-800">Free Plan</h4>
                        <p class="text-sm text-yellow-700">
                            You're currently on the free plan. Upgrade to Pro for unlimited features.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Usage Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Favorites Usage -->
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="text-sm font-medium text-gray-900">Favorites</h4>
                    @if(Auth::user()->isPro())
                        <span class="text-xs text-green-600 font-medium">Unlimited</span>
                    @else
                        <span class="text-xs text-gray-600">{{ Auth::user()->favorites()->count() }}/5</span>
                    @endif
                </div>
                @if(Auth::user()->isFree())
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ (Auth::user()->favorites()->count() / 5) * 100 }}%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">{{ Auth::user()->remaining_favorite_slots }} slots remaining</p>
                @endif
            </div>

            <!-- Messages Usage -->
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="text-sm font-medium text-gray-900">Messages This Month</h4>
                    @if(Auth::user()->isPro())
                        <span class="text-xs text-green-600 font-medium">Unlimited</span>
                    @else
                        <span class="text-xs text-gray-600">{{ Auth::user()->sentMessages()->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count() }}/3</span>
                    @endif
                </div>
                @if(Auth::user()->isFree())
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ (Auth::user()->sentMessages()->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count() / 3) * 100 }}%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">{{ Auth::user()->remaining_message_slots }} messages remaining</p>
                @endif
            </div>

            <!-- Pro Benefits -->
            <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg p-4 border border-blue-200">
                <h4 class="text-sm font-medium text-gray-900 mb-2">Pro Benefits</h4>
                <ul class="text-xs text-gray-600 space-y-1">
                    <li>• Unlimited favorites</li>
                    <li>• Unlimited messages</li>
                    <li>• Advanced search filters</li>
                    <li>• Early access to listings</li>
                    <li>• Ad-free experience</li>
                </ul>
                @if(Auth::user()->isFree())
                    <a href="{{ route('subscriptions.index') }}" class="inline-block mt-2 text-xs bg-blue-600 text-white px-3 py-1 rounded-md hover:bg-blue-700 transition duration-200">
                        Upgrade to Pro
                    </a>
                @endif
            </div>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('subscriptions.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                Manage Subscription
            </a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Favorites</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ Auth::user()->favorites()->count() }}</p>
                    <p class="text-sm text-gray-600">Saved properties</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Messages</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ Auth::user()->sentMessages()->count() }}</p>
                    <p class="text-sm text-gray-600">Sent messages</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Payments</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ Auth::user()->payments()->count() }}</p>
                    <p class="text-sm text-gray-600">Total payments</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Recent Activity</h2>
                <p class="text-gray-600">Your latest actions</p>
            </div>
            <a href="{{ route('dashboard.favorites') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                View All
            </a>
        </div>

        <div class="space-y-4">
            @forelse(Auth::user()->favorites()->with('property')->latest()->take(3)->get() as $favorite)
                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-medium text-gray-900">{{ $favorite->property->title }}</h4>
                        <p class="text-sm text-gray-600">{{ $favorite->property->location }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-900">৳{{ number_format($favorite->property->rent_amount, 2) }}</p>
                        <p class="text-sm text-gray-600">per month</p>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No recent activity</h3>
                    <p class="mt-1 text-sm text-gray-500">Start by browsing and saving properties.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <h3 class="text-lg font-medium text-gray-900 mb-6">Quick Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('properties.index') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-6 w-6 text-blue-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900">Browse Properties</p>
                    <p class="text-sm text-gray-500">Find your perfect home</p>
                </div>
            </a>

            <a href="{{ route('dashboard.favorites') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-6 w-6 text-red-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900">My Favorites</p>
                    <p class="text-sm text-gray-500">View saved properties</p>
                </div>
            </a>

            <a href="{{ route('subscriptions.index') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-6 w-6 text-green-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900">Upgrade Plan</p>
                    <p class="text-sm text-gray-500">Get Pro features</p>
                </div>
            </a>

            <a href="{{ route('dashboard.payments') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-6 w-6 text-purple-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900">Payment History</p>
                    <p class="text-sm text-gray-500">View transactions</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Messages -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Recent Messages</h2>
                <p class="text-gray-600">Messages you've sent to property owners</p>
            </div>
            <a href="{{ route('dashboard.messages') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                View All
            </a>
        </div>

        <div class="space-y-4">
            @forelse(Auth::user()->sentMessages()->with(['property', 'owner'])->latest()->take(5)->get() as $message)
                <div class="border-l-4 border-blue-500 pl-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $message->property->title }}</p>
                            <p class="text-sm text-gray-600 truncate">{{ Str::limit($message->message, 50) }}</p>
                            <p class="text-xs text-gray-500">To: {{ $message->owner->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</p>
                            <a href="{{ route('properties.show', $message->property) }}" class="text-blue-600 hover:text-blue-800 text-sm">View Property</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No messages sent</h3>
                    <p class="mt-1 text-sm text-gray-500">Start by contacting property owners about properties you're interested in.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Subscription Benefits -->
    @if(!Auth::user()->isPro())
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-md p-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-2xl font-bold mb-2">Upgrade to Pro</h3>
                <p class="text-blue-100 mb-4">Get unlimited access to all features</p>
                <ul class="space-y-2 text-blue-100">
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-green-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Unlimited favorites
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-green-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Unlimited messages to owners
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-green-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Advanced search filters
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-green-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Early access to new listings
                    </li>
                </ul>
            </div>
            <div class="text-right">
                <div class="text-3xl font-bold mb-2">৳500</div>
                <div class="text-blue-100 mb-4">per month</div>
                <a href="{{ route('subscriptions.index') }}" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-200">
                    Upgrade Now
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- Dashboard Ad -->
    <x-ads placement="sidebar" size="medium" />
</div>
