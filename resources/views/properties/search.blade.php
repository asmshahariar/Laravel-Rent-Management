<x-app-layout>
    <x-slot name="title">Search Results</x-slot>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Search Results</h1>
                    <p class="text-gray-600 mt-2">
                        @if(request()->hasAny(['location', 'property_type', 'max_rent', 'bedrooms']))
                            Found {{ $properties->total() }} properties matching your criteria
                        @else
                            Showing all available properties
                        @endif
                    </p>
                </div>
                <a href="{{ route('properties.index') }}" class="bg-gray-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-md hover:bg-gray-700 transition duration-200 text-center">
                    View All Properties
                </a>
            </div>
        </div>

        <!-- Search Filters -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form action="{{ route('search') }}" method="GET">
                <!-- Basic Search Filters (Available to All Users) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                        <input type="text" name="location" value="{{ request('location') }}" placeholder="Enter area or location" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Property Type</label>
                        <select name="property_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                            <option value="">Any Type</option>
                            <option value="apartment" {{ request('property_type') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                            <option value="house" {{ request('property_type') == 'house' ? 'selected' : '' }}>House</option>
                            <option value="flat" {{ request('property_type') == 'flat' ? 'selected' : '' }}>Flat</option>
                            <option value="duplex" {{ request('property_type') == 'duplex' ? 'selected' : '' }}>Duplex</option>
                            <option value="villa" {{ request('property_type') == 'villa' ? 'selected' : '' }}>Villa</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Max Rent</label>
                        <select name="max_rent" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                            <option value="">Any Budget</option>
                            <option value="10000" {{ request('max_rent') == '10000' ? 'selected' : '' }}>৳10,000</option>
                            <option value="15000" {{ request('max_rent') == '15000' ? 'selected' : '' }}>৳15,000</option>
                            <option value="20000" {{ request('max_rent') == '20000' ? 'selected' : '' }}>৳20,000</option>
                            <option value="25000" {{ request('max_rent') == '25000' ? 'selected' : '' }}>৳25,000</option>
                            <option value="30000" {{ request('max_rent') == '30000' ? 'selected' : '' }}>৳30,000</option>
                            <option value="50000" {{ request('max_rent') == '50000' ? 'selected' : '' }}>৳50,000+</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Basic budget filter</p>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                            Search
                        </button>
                    </div>
                </div>

                <!-- Advanced Search Filters (Pro Users Only) -->
                @auth
                    @if(Auth::user()->isPro())
                        <div class="border-t border-gray-200 pt-4">
                            <div class="flex items-center mb-4">
                                <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900">Advanced Filters (Pro)</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                                <!-- Bedrooms -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Bedrooms</label>
                                    <select name="bedrooms" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                        <option value="">Any</option>
                                        <option value="1" {{ request('bedrooms') == '1' ? 'selected' : '' }}>1 Bedroom</option>
                                        <option value="2" {{ request('bedrooms') == '2' ? 'selected' : '' }}>2 Bedrooms</option>
                                        <option value="3" {{ request('bedrooms') == '3' ? 'selected' : '' }}>3 Bedrooms</option>
                                        <option value="4" {{ request('bedrooms') == '4' ? 'selected' : '' }}>4+ Bedrooms</option>
                                    </select>
                                </div>

                                <!-- Bathrooms -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Bathrooms</label>
                                    <select name="bathrooms" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                        <option value="">Any</option>
                                        <option value="1" {{ request('bathrooms') == '1' ? 'selected' : '' }}>1 Bathroom</option>
                                        <option value="2" {{ request('bathrooms') == '2' ? 'selected' : '' }}>2 Bathrooms</option>
                                        <option value="3" {{ request('bathrooms') == '3' ? 'selected' : '' }}>3+ Bathrooms</option>
                                    </select>
                                </div>

                                <!-- Furnished -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Furnishing</label>
                                    <select name="is_furnished" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                        <option value="">Any</option>
                                        <option value="1" {{ request('is_furnished') == '1' ? 'selected' : '' }}>Furnished</option>
                                        <option value="0" {{ request('is_furnished') == '0' ? 'selected' : '' }}>Unfurnished</option>
                                    </select>
                                </div>

                                <!-- Parking -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Parking</label>
                                    <select name="has_parking" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                        <option value="">Any</option>
                                        <option value="1" {{ request('has_parking') == '1' ? 'selected' : '' }}>With Parking</option>
                                        <option value="0" {{ request('has_parking') == '0' ? 'selected' : '' }}>No Parking</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Price and Size Range -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <!-- Price Range -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Price Range (৳)</label>
                                    <div class="flex space-x-2">
                                        <input type="number" name="min_rent" value="{{ request('min_rent') }}" placeholder="Min" 
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                        <span class="flex items-center text-gray-500">to</span>
                                        <input type="number" name="max_rent_advanced" value="{{ request('max_rent_advanced') }}" placeholder="Max" 
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                    </div>
                                </div>

                                <!-- Size Range -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Size Range (sq ft)</label>
                                    <div class="flex space-x-2">
                                        <input type="number" name="min_size" value="{{ request('min_size') }}" placeholder="Min" 
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                        <span class="flex items-center text-gray-500">to</span>
                                        <input type="number" name="max_size" value="{{ request('max_size') }}" placeholder="Max" 
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                    </div>
                                </div>
                            </div>

                            <!-- Amenities -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Amenities</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="amenities[]" value="elevator" {{ in_array('elevator', request('amenities', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-2 text-sm text-gray-700">Elevator</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="amenities[]" value="generator" {{ in_array('generator', request('amenities', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-2 text-sm text-gray-700">Generator</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="amenities[]" value="security" {{ in_array('security', request('amenities', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-2 text-sm text-gray-700">Security</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="amenities[]" value="swimming_pool" {{ in_array('swimming_pool', request('amenities', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-2 text-sm text-gray-700">Swimming Pool</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Free User Upgrade Prompt -->
                        <div class="border-t border-gray-200 pt-4">
                            <div class="bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-200 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                        <div>
                                            <h4 class="text-sm font-medium text-blue-800">Unlock Advanced Search</h4>
                                            <p class="text-sm text-blue-700">Get access to advanced filters, price ranges, amenities, and more!</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('subscriptions.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 text-sm font-medium">
                                        Upgrade to Pro
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                @else
                    <!-- Guest User Login Prompt -->
                    <div class="border-t border-gray-200 pt-4">
                        <div class="bg-gradient-to-r from-gray-50 to-blue-50 border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-gray-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-800">Sign in for Advanced Search</h4>
                                        <p class="text-sm text-gray-700">Login to access advanced filters and save your searches!</p>
                                    </div>
                                </div>
                                <a href="{{ route('login') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200 text-sm font-medium">
                                    Sign In
                                </a>
                            </div>
                        </div>
                    </div>
                @endauth
            </form>
        </div>

        @if($properties->count() > 0)
        <!-- Properties Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach($properties as $property)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                <div class="relative">
                    @if($property->main_image)
                        <img src="{{ Storage::url($property->main_image) }}" alt="{{ $property->title }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-400">No Image</span>
                        </div>
                    @endif
                    @if($property->is_featured)
                        <div class="absolute top-4 left-4 bg-yellow-500 text-white px-2 py-1 rounded text-sm font-medium">
                            Featured
                        </div>
                    @endif
                    <div class="absolute top-4 right-4 bg-white text-gray-800 px-2 py-1 rounded text-sm font-bold">
                        {{ $property->formatted_rent }}
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $property->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ $property->location }}, {{ $property->area }}</p>
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                        <span>{{ $property->bedrooms }} Bed</span>
                        <span>{{ $property->bathrooms }} Bath</span>
                        <span>{{ ucfirst($property->property_type) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">{{ $property->created_at->diffForHumans() }}</span>
                        <a href="{{ route('properties.show', $property) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 text-sm">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mb-8">
            {{ $properties->links() }}
        </div>

        <!-- Sidebar Content (Below Properties) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Sidebar Ad -->
            <div class="lg:col-span-1">
                <x-ad-display placement="sidebar" />
            </div>
            
            <!-- Pro Upgrade Prompt for Free Users -->
            <div class="lg:col-span-2">
                @auth
                    @if(Auth::user()->isFree())
                        <div class="bg-gradient-to-br from-blue-50 to-purple-50 border border-blue-200 rounded-lg p-6">
                            <div class="flex items-center">
                                <div class="text-blue-600 mr-4">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Upgrade to Pro</h3>
                                    <p class="text-gray-600 mb-4">Remove ads and unlock advanced search features</p>
                                    <a href="{{ route('subscriptions.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition duration-200 font-medium">
                                        Upgrade Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                @else
                    <!-- Guest User Sign Up Prompt -->
                    <div class="bg-gradient-to-br from-green-50 to-blue-50 border border-green-200 rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="text-green-600 mr-4">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">Join Our Platform</h3>
                                <p class="text-gray-600 mb-4">Sign up to save searches and remove ads</p>
                                <a href="{{ route('register') }}" class="bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition duration-200 font-medium">
                                    Sign Up Free
                                </a>
                            </div>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
        @else
        <!-- No Properties -->
        <div class="text-center py-12 bg-white rounded-lg shadow-md">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <h3 class="mt-2 text-lg font-medium text-gray-900">No properties found</h3>
            <p class="mt-1 text-sm text-gray-500">Try adjusting your search criteria or browse all properties.</p>
            <div class="mt-6">
                <a href="{{ route('properties.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                    Browse All Properties
                </a>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>