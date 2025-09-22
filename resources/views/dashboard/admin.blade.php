<div class="space-y-8">
    <!-- Admin Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Users</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ \App\Models\User::count() }}</p>
                    <p class="text-sm text-gray-600">Total users</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Properties</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Property::count() }}</p>
                    <p class="text-sm text-gray-600">Total listings</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Pending</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Property::where('status', 'pending')->count() }}</p>
                    <p class="text-sm text-gray-600">Awaiting approval</p>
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
                    <h3 class="text-lg font-semibold text-gray-900">Revenue</h3>
                    <p class="text-2xl font-bold text-gray-900">৳{{ number_format(\App\Models\Payment::where('status', 'completed')->sum('amount'), 2) }}</p>
                    <p class="text-sm text-gray-600">Total revenue</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Ad Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m0 0V1a1 1 0 011-1h2a1 1 0 011 1v18a1 1 0 01-1 1H4a1 1 0 01-1-1V1a1 1 0 011-1h2a1 1 0 011 1v3m0 0h8m-8 0v16a1 1 0 001 1h6a1 1 0 001-1V4H7z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Total Ads</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Ad::count() }}</p>
                    <p class="text-sm text-gray-600">Advertisement count</p>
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
                    <h3 class="text-lg font-semibold text-gray-900">Active Ads</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Ad::where('is_active', true)->count() }}</p>
                    <p class="text-sm text-gray-600">Currently displaying</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Ad Views</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format(\App\Models\Ad::sum('view_count')) }}</p>
                    <p class="text-sm text-gray-600">Total impressions</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Ad Clicks</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format(\App\Models\Ad::sum('click_count')) }}</p>
                    <p class="text-sm text-gray-600">Total clicks</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Payments -->
    @php
        $pendingPayments = \App\Models\Payment::with('user')->where('status', 'pending')->latest()->take(5)->get();
    @endphp
    
    @if($pendingPayments->count() > 0)
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Pending Payments</h2>
                <p class="text-gray-600">Payments awaiting approval</p>
            </div>
            <a href="{{ route('admin.payments.pending') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                View All
            </a>
        </div>

        <div class="space-y-4">
            @foreach($pendingPayments as $payment)
                <div class="flex items-center space-x-4 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-medium text-gray-900">{{ $payment->user->name }}</h4>
                        <p class="text-sm text-gray-600">{{ ucfirst($payment->payment_method) }} - ৳{{ number_format($payment->amount, 2) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-900">{{ $payment->created_at->format('M d') }}</p>
                        <p class="text-sm text-gray-600">{{ $payment->created_at->format('h:i A') }}</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.payments.show', $payment) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Review
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Properties -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Recent Properties</h2>
                    <p class="text-gray-600">Latest property listings</p>
                </div>
                <a href="{{ route('dashboard.properties') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    View All
                </a>
            </div>

            <div class="space-y-4">
                @forelse(\App\Models\Property::with('owner')->latest()->take(5)->get() as $property)
                    <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-gray-900">{{ $property->title }}</h4>
                            <p class="text-sm text-gray-600">{{ $property->owner->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900">৳{{ number_format($property->rent_amount, 2) }}</p>
                            <p class="text-sm text-gray-600">{{ $property->created_at->format('M d') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No properties found</h3>
                        <p class="mt-1 text-sm text-gray-500">No properties have been listed yet.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Recent Users</h2>
                    <p class="text-gray-600">Latest user registrations</p>
                </div>
                <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">
                    View All
                </a>
            </div>

            <div class="space-y-4">
                @forelse(\App\Models\User::latest()->take(5)->get() as $user)
                    <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-gray-900">{{ $user->name }}</h4>
                            <p class="text-sm text-gray-600">{{ $user->email }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900">{{ ucfirst($user->role) }}</p>
                            <p class="text-sm text-gray-600">{{ $user->created_at->format('M d') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No users found</h3>
                        <p class="mt-1 text-sm text-gray-500">No users have registered yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Admin Actions -->
    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Admin Actions</h2>
                <p class="text-gray-600">Quick access to admin functions</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('dashboard.properties') }}" class="bg-blue-50 border border-blue-200 rounded-lg p-6 hover:bg-blue-100 transition duration-200">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-blue-600 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Manage Properties</h3>
                        <p class="text-sm text-gray-600">Approve, reject, and manage property listings</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('admin.users.index') }}" class="bg-green-50 border border-green-200 rounded-lg p-6 hover:bg-green-100 transition duration-200">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-green-600 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Manage Users</h3>
                        <p class="text-sm text-gray-600">View and manage user accounts</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('dashboard.ads') }}" class="bg-purple-50 border border-purple-200 rounded-lg p-6 hover:bg-purple-100 transition duration-200">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-purple-600 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m0 0V1a1 1 0 011-1h2a1 1 0 011 1v18a1 1 0 01-1 1H4a1 1 0 01-1-1V1a1 1 0 011-1h2a1 1 0 011 1v3m0 0h8m-8 0v16a1 1 0 001 1h6a1 1 0 001-1V4H7z"></path>
                    </svg>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Manage Ads</h3>
                        <p class="text-sm text-gray-600">Create and manage advertisements</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <h3 class="text-lg font-medium text-gray-900 mb-6">Admin Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.properties.index') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-6 w-6 text-blue-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900">Manage Properties</p>
                    <p class="text-sm text-gray-500">Approve/reject listings</p>
                </div>
            </a>

            <a href="{{ route('admin.users.index') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-6 w-6 text-green-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900">Manage Users</p>
                    <p class="text-sm text-gray-500">View user accounts</p>
                </div>
            </a>

            <a href="{{ route('admin.payments.index') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-6 w-6 text-purple-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900">Payment Management</p>
                    <p class="text-sm text-gray-500">Approve/reject payments</p>
                </div>
            </a>

            <a href="{{ route('dashboard.ads') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-6 w-6 text-yellow-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m0 0V1a1 1 0 011-1h2a1 1 0 011 1v18a1 1 0 01-1 1H4a1 1 0 01-1-1V1a1 1 0 011-1h2a1 1 0 011 1v3m0 0h8m-8 0v16a1 1 0 001 1h6a1 1 0 001-1V4H7z" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900">Manage Ads</p>
                    <p class="text-sm text-gray-500">Create and manage ads</p>
                </div>
            </a>
        </div>
    </div>

    <!-- System Overview -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <h3 class="text-lg font-medium text-gray-900 mb-6">System Overview</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <div class="text-2xl font-bold text-blue-600">{{ \App\Models\Property::where('status', 'pending')->count() }}</div>
                <div class="text-sm text-gray-600">Pending Approvals</div>
            </div>
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <div class="text-2xl font-bold text-green-600">{{ \App\Models\Property::where('status', 'approved')->count() }}</div>
                <div class="text-sm text-gray-600">Active Listings</div>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-lg">
                <div class="text-2xl font-bold text-purple-600">{{ \App\Models\Payment::where('status', 'completed')->sum('amount') }}</div>
                <div class="text-sm text-gray-600">Total Revenue (৳)</div>
            </div>
            <div class="text-center p-4 bg-yellow-50 rounded-lg">
                <div class="text-2xl font-bold text-yellow-600">{{ \App\Models\Message::where('is_read', false)->count() }}</div>
                <div class="text-sm text-gray-600">Unread Messages</div>
            </div>
        </div>
    </div>

    <!-- Recent Messages -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Recent Messages</h2>
                <p class="text-gray-600">Latest tenant-owner communications</p>
            </div>
            <a href="{{ route('dashboard.messages') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                View All
            </a>
        </div>

        <div class="space-y-4">
            @forelse(\App\Models\Message::with(['tenant', 'owner', 'property'])->latest()->take(5)->get() as $message)
                <div class="border-l-4 border-blue-500 pl-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $message->property->title }}</p>
                            <p class="text-sm text-gray-600 truncate">{{ Str::limit($message->message, 50) }}</p>
                            <p class="text-xs text-gray-500">{{ $message->tenant->name }} → {{ $message->owner->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</p>
                            @if(!$message->is_read)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Unread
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
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No messages yet</h3>
                    <p class="mt-1 text-sm text-gray-500">Messages between tenants and owners will appear here.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Pending Approvals -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Pending Approvals</h2>
                <p class="text-gray-600">Properties awaiting approval</p>
            </div>
            <a href="{{ route('admin.properties.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                Manage All Properties
            </a>
        </div>

        <div class="space-y-4">
            @forelse(\App\Models\Property::where('status', 'pending')->with('owner')->latest()->take(5)->get() as $property)
                <div class="border-l-4 border-yellow-500 pl-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $property->title }}</p>
                            <p class="text-sm text-gray-600">{{ $property->location }}</p>
                            <p class="text-xs text-gray-500">Owner: {{ $property->owner->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900">{{ $property->formatted_rent }}</p>
                            <p class="text-xs text-gray-500">{{ $property->created_at->diffForHumans() }}</p>
                            <div class="flex space-x-2 mt-2">
                                <a href="{{ route('properties.show', $property) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-md transition-colors">
                                    View Details
                                </a>
                                <form method="POST" action="{{ route('properties.approve', $property) }}" class="inline" onsubmit="return confirm('Are you sure you want to approve this property?')">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-800 text-sm font-medium bg-green-50 hover:bg-green-100 px-3 py-1 rounded-md transition-colors">
                                        Approve
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('properties.reject', $property) }}" class="inline" onsubmit="return confirm('Are you sure you want to reject this property?')">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium bg-red-50 hover:bg-red-100 px-3 py-1 rounded-md transition-colors">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No pending approvals</h3>
                    <p class="mt-1 text-sm text-gray-500">All properties have been reviewed.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Revenue Analytics -->
    <div class="bg-white rounded-lg shadow-md p-8">
        <h3 class="text-lg font-medium text-gray-900 mb-6">Revenue Analytics</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <div class="text-2xl font-bold text-green-600">৳{{ number_format(\App\Models\Payment::where('status', 'completed')->whereMonth('created_at', now()->month)->sum('amount'), 2) }}</div>
                <div class="text-sm text-gray-600">This Month</div>
            </div>
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <div class="text-2xl font-bold text-blue-600">৳{{ number_format(\App\Models\Payment::where('status', 'completed')->whereYear('created_at', now()->year)->sum('amount'), 2) }}</div>
                <div class="text-sm text-gray-600">This Year</div>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-lg">
                <div class="text-2xl font-bold text-purple-600">{{ \App\Models\Payment::where('status', 'completed')->count() }}</div>
                <div class="text-sm text-gray-600">Total Transactions</div>
            </div>
        </div>
    </div>
</div>