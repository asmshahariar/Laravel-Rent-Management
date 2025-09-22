<x-app-layout>
    <x-slot name="title">Home</x-slot>
    
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Find Your Perfect Home in Sylhet
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-blue-100">
                    Discover thousands of rental properties from trusted owners
                </p>
                
                <!-- Search Form -->
                <div class="max-w-6xl mx-auto">
                    <form action="{{ route('search') }}" method="GET" class="bg-white rounded-lg shadow-lg p-6">
                        <!-- Basic Search (Available to All Users) -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                                <input type="text" name="location" placeholder="Enter area or location" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Property Type</label>
                                <select name="property_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                    <option value="">Any Type</option>
                                    <option value="apartment">Apartment</option>
                                    <option value="house">House</option>
                                    <option value="flat">Flat</option>
                                    <option value="duplex">Duplex</option>
                                    <option value="villa">Villa</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Max Rent</label>
                                <select name="max_rent" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                    <option value="">Any Budget</option>
                                    <option value="10000">৳10,000</option>
                                    <option value="15000">৳15,000</option>
                                    <option value="20000">৳20,000</option>
                                    <option value="25000">৳25,000</option>
                                    <option value="30000">৳30,000</option>
                                    <option value="50000">৳50,000+</option>
                                </select>
                                <p class="text-xs text-gray-500 mt-1">Basic budget filter</p>
                            </div>
                            <div class="flex items-end">
                                <button type="submit" class="w-full bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                                    Search Properties
                                </button>
                            </div>
                        </div>

                        <!-- Advanced Search (Pro Users Only) -->
                        @auth
                            @if(Auth::user()->isPro())
                                <div class="border-t border-gray-200 pt-4">
                                    <div class="flex items-center mb-4">
                                        <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <h3 class="text-lg font-semibold text-gray-900">Advanced Search (Pro Feature)</h3>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                        <!-- Bedrooms -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Bedrooms</label>
                                            <select name="bedrooms" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                                <option value="">Any</option>
                                                <option value="1">1 Bedroom</option>
                                                <option value="2">2 Bedrooms</option>
                                                <option value="3">3 Bedrooms</option>
                                                <option value="4">4+ Bedrooms</option>
                                            </select>
                                        </div>

                                        <!-- Bathrooms -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Bathrooms</label>
                                            <select name="bathrooms" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                                <option value="">Any</option>
                                                <option value="1">1 Bathroom</option>
                                                <option value="2">2 Bathrooms</option>
                                                <option value="3">3+ Bathrooms</option>
                                            </select>
                                        </div>

                                        <!-- Furnished -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Furnishing</label>
                                            <select name="is_furnished" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                                <option value="">Any</option>
                                                <option value="1">Furnished</option>
                                                <option value="0">Unfurnished</option>
                                            </select>
                                        </div>

                                        <!-- Parking -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Parking</label>
                                            <select name="has_parking" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                                <option value="">Any</option>
                                                <option value="1">With Parking</option>
                                                <option value="0">No Parking</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Additional Pro Features -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                        <!-- Price Range -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Price Range (৳)</label>
                                            <div class="flex space-x-2">
                                                <input type="number" name="min_rent" placeholder="Min" 
                                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                                <span class="flex items-center text-gray-500">to</span>
                                                <input type="number" name="max_rent_advanced" placeholder="Max" 
                                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                            </div>
                                        </div>

                                        <!-- Size Range -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Size Range (sq ft)</label>
                                            <div class="flex space-x-2">
                                                <input type="number" name="min_size" placeholder="Min" 
                                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                                <span class="flex items-center text-gray-500">to</span>
                                                <input type="number" name="max_size" placeholder="Max" 
                                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Amenities -->
                                    <div class="mt-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Amenities</label>
                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                                            <label class="flex items-center">
                                                <input type="checkbox" name="amenities[]" value="elevator" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <span class="ml-2 text-sm text-gray-700">Elevator</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="checkbox" name="amenities[]" value="generator" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <span class="ml-2 text-sm text-gray-700">Generator</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="checkbox" name="amenities[]" value="security" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <span class="ml-2 text-sm text-gray-700">Security</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="checkbox" name="amenities[]" value="swimming_pool" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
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
            </div>
        </div>
    </div>

    <!-- Banner Ad -->
    <div class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-ad-display placement="header" />
        </div>
    </div>

    <!-- Stats Section -->
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-blue-600 mb-2">{{ isset($stats) ? number_format($stats['total_properties']) : '0' }}</div>
                    <div class="text-gray-600">Total Properties</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-green-600 mb-2">{{ isset($stats) ? number_format($stats['featured_properties']) : '0' }}</div>
                    <div class="text-gray-600">Featured Properties</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-purple-600 mb-2">{{ isset($stats) ? number_format($stats['total_owners']) : '0' }}</div>
                    <div class="text-gray-600">Trusted Owners</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Properties -->
    @if(isset($featuredProperties) && $featuredProperties->count() > 0)
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Featured Properties</h2>
                <p class="text-gray-600">Handpicked premium properties in prime locations</p>
            </div>
            
            <!-- Featured Properties Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredProperties as $property)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-200 border border-gray-200">
                    <div class="relative">
                        @if($property->main_image)
                            <img src="{{ Storage::url($property->main_image) }}" alt="{{ $property->title }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span class="text-gray-500 text-sm">No Image</span>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Featured Badge -->
                        <div class="absolute top-3 left-3 bg-yellow-500 text-white px-2 py-1 rounded text-xs font-medium">
                            Featured
                        </div>
                        
                        <!-- Price Badge -->
                        <div class="absolute top-3 right-3 bg-white text-gray-800 px-2 py-1 rounded text-sm font-medium border">
                            {{ $property->formatted_rent }}
                        </div>
                    </div>
                    
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $property->title }}</h3>
                        
                        <p class="text-gray-600 mb-3 text-sm">
                            {{ $property->location }}
                        </p>
                        
                        <!-- Property Details -->
                        <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                            <span>{{ $property->bedrooms }} Bed</span>
                            <span>{{ $property->bathrooms }} Bath</span>
                            <span>{{ $property->property_type }}</span>
                        </div>
                        
                        <a href="{{ route('properties.show', $property) }}" class="block w-full bg-blue-600 text-white text-center py-2 rounded hover:bg-blue-700 transition-colors duration-200 font-medium">
                            View Details
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('properties.index') }}" class="inline-flex items-center bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium shadow-md">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    View All Properties
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- In-Content Ad -->
    <div class="bg-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-ad-display placement="in-content" />
        </div>
    </div>

    <!-- Latest Properties -->
    @if(isset($latestProperties) && $latestProperties->count() > 0)
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Latest Properties</h2>
                <p class="text-gray-600">Recently added properties in Sylhet</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($latestProperties as $property)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                    <div class="relative">
                        @if($property->main_image)
                            <img src="{{ Storage::url($property->main_image) }}" alt="{{ $property->title }}" class="w-full h-40 object-cover">
                        @else
                            <div class="w-full h-40 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400">No Image</span>
                            </div>
                        @endif
                        <div class="absolute top-2 right-2 bg-white text-gray-800 px-2 py-1 rounded text-sm font-bold">
                            {{ $property->formatted_rent }}
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">{{ $property->title }}</h3>
                        <p class="text-gray-600 text-sm mb-3">{{ $property->location }}</p>
                        <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                            <span>{{ $property->bedrooms }} Bed</span>
                            <span>{{ $property->bathrooms }} Bath</span>
                            <span>{{ $property->property_type }}</span>
                        </div>
                        <a href="{{ route('properties.show', $property) }}" class="block w-full bg-gray-800 text-white text-center py-2 rounded-md hover:bg-gray-900 transition duration-200 text-sm">
                            View Details
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('properties.index') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-md hover:bg-blue-700 transition duration-200">
                    View All Properties
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- CTA Section -->
    <div class="bg-blue-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold mb-4">Ready to Find Your Home?</h2>
            <p class="text-xl mb-8 text-blue-100">Join thousands of satisfied tenants and property owners</p>
            <div class="space-x-4">
                @auth
                    <a href="{{ route('dashboard.index') }}" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-md hover:bg-gray-100 transition duration-200 font-medium">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-md hover:bg-gray-100 transition duration-200 font-medium">
                        Get Started
                    </a>
                @endauth
                <a href="{{ route('properties.index') }}" class="inline-block border-2 border-white text-white px-8 py-3 rounded-md hover:bg-white hover:text-blue-600 transition duration-200 font-medium">
                    Browse Properties
                </a>
            </div>
        </div>
    </div>

</x-app-layout>
