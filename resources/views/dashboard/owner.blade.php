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
                            You're currently on the free plan. Upgrade to Pro for unlimited listings and featured properties.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Property Usage Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Active Properties -->
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="text-sm font-medium text-gray-900">Active Properties</h4>
                    @if(Auth::user()->isPro())
                        <span class="text-xs text-green-600 font-medium">Unlimited</span>
                    @else
                        <span class="text-xs text-gray-600">{{ Auth::user()->properties()->where('status', 'approved')->where('is_available', true)->count() }}/2</span>
                    @endif
                </div>
                @if(Auth::user()->isFree())
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ (Auth::user()->properties()->where('status', 'approved')->where('is_available', true)->count() / 2) * 100 }}%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">{{ Auth::user()->remaining_property_slots }} slots remaining</p>
                @endif
            </div>

            <!-- Total Properties -->
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="text-sm font-medium text-gray-900">Total Properties</h4>
                    <span class="text-xs text-gray-600">{{ Auth::user()->properties()->count() }}</span>
                </div>
                <div class="text-xs text-gray-500">
                    <p>Pending: {{ Auth::user()->properties()->where('status', 'pending')->count() }}</p>
                    <p>Approved: {{ Auth::user()->properties()->where('status', 'approved')->count() }}</p>
                </div>
            </div>

            <!-- Pro Benefits -->
            <div class="bg-gradient-to-r from-green-50 to-blue-50 rounded-lg p-4 border border-green-200">
                <h4 class="text-sm font-medium text-gray-900 mb-2">Pro Benefits</h4>
                <ul class="text-xs text-gray-600 space-y-1">
                    <li>• Unlimited property listings</li>
                    <li>• Featured property badge</li>
                    <li>• Priority placement in search</li>
                    <li>• Advanced analytics</li>
                    <li>• Direct contact with tenants</li>
                </ul>
                @if(Auth::user()->isFree())
                    <a href="{{ route('subscriptions.index') }}" class="inline-block mt-2 text-xs bg-green-600 text-white px-3 py-1 rounded-md hover:bg-green-700 transition duration-200">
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
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Properties</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ Auth::user()->properties()->count() }}</p>
                    <p class="text-sm text-gray-600">Total listings</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Approved</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ Auth::user()->properties()->where('status', 'approved')->count() }}</p>
                    <p class="text-sm text-gray-600">Active listings</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Views</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ Auth::user()->properties()->sum('views_count') }}</p>
                    <p class="text-sm text-gray-600">Total views</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Inquiries</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ Auth::user()->properties()->sum('inquiries_count') }}</p>
                    <p class="text-sm text-gray-600">Total inquiries</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Properties -->
    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Recent Properties</h2>
                <p class="text-gray-600">Your latest property listings</p>
            </div>
            <a href="{{ route('dashboard.properties') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                View All
            </a>
        </div>

        <div class="space-y-4">
            @forelse(Auth::user()->properties()->latest()->take(3)->get() as $property)
                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-medium text-gray-900">{{ $property->title }}</h4>
                        <p class="text-sm text-gray-600">{{ $property->location }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-900">৳{{ number_format($property->rent_amount, 2) }}</p>
                        <p class="text-sm text-gray-600">per month</p>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No properties found</h3>
                    <p class="mt-1 text-sm text-gray-500">Start by adding your first property listing.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <h3 class="text-lg font-medium text-gray-900 mb-6">Quick Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('properties.create') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-6 w-6 text-blue-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900">Add Property</p>
                    <p class="text-sm text-gray-500">List a new property</p>
                </div>
            </a>

            <a href="{{ route('dashboard.properties') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-6 w-6 text-green-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900">Manage Properties</p>
                    <p class="text-sm text-gray-500">View all listings</p>
                </div>
            </a>

            <a href="{{ route('dashboard.messages') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-6 w-6 text-purple-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900">Messages</p>
                    <p class="text-sm text-gray-500">View inquiries</p>
                </div>
            </a>

            <a href="{{ route('subscriptions.index') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-6 w-6 text-yellow-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900">Upgrade Plan</p>
                    <p class="text-sm text-gray-500">Get Pro features</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Property Performance -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <h3 class="text-lg font-medium text-gray-900 mb-6">Property Performance</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <div class="text-2xl font-bold text-blue-600">{{ Auth::user()->properties()->sum('views_count') }}</div>
                <div class="text-sm text-gray-600">Total Views</div>
            </div>
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <div class="text-2xl font-bold text-green-600">{{ Auth::user()->properties()->sum('inquiries_count') }}</div>
                <div class="text-sm text-gray-600">Total Inquiries</div>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-lg">
                <div class="text-2xl font-bold text-purple-600">{{ Auth::user()->properties()->where('status', 'rented')->count() }}</div>
                <div class="text-sm text-gray-600">Rented Properties</div>
            </div>
        </div>
    </div>

    <!-- Recent Messages -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Recent Inquiries</h2>
                <p class="text-gray-600">Messages from potential tenants</p>
            </div>
            <a href="{{ route('dashboard.messages') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                View All
            </a>
        </div>

        <div class="space-y-4">
            @forelse(Auth::user()->receivedMessages()->with(['tenant', 'property'])->latest()->take(5)->get() as $message)
                <div class="border-l-4 border-green-500 pl-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $message->property->title }}</p>
                            <p class="text-sm text-gray-600 truncate">{{ Str::limit($message->message, 50) }}</p>
                            <p class="text-xs text-gray-500">From: {{ $message->tenant->name }} ({{ $message->tenant->phone }})</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</p>
                            @if(!$message->is_read)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    New
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No inquiries yet</h3>
                    <p class="mt-1 text-sm text-gray-500">You'll receive messages from interested tenants here.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Subscription Benefits -->
    @if(!Auth::user()->isPro())
    <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-lg shadow-md p-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-2xl font-bold mb-2">Upgrade to Owner Pro</h3>
                <p class="text-green-100 mb-4">Get unlimited listings and premium features</p>
                <ul class="space-y-2 text-green-100">
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-green-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Unlimited property listings
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-green-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Featured property badges
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-green-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Priority placement in search
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-green-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Advanced analytics dashboard
                    </li>
                </ul>
            </div>
            <div class="text-right">
                <div class="text-3xl font-bold mb-2">৳1000</div>
                <div class="text-green-100 mb-4">per month</div>
                <a href="{{ route('subscriptions.index') }}" class="bg-white text-green-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-200">
                    Upgrade Now
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- Sidebar Ad -->
    <x-ads placement="sidebar" size="medium" />
</div>