<x-app-layout>
    <x-slot name="title">All Properties</x-slot>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">All Properties</h1>
                    <p class="text-gray-600 mt-2">Find your perfect home in Sylhet</p>
                </div>
                @auth
                    @if(Auth::user()->isOwner())
                        <a href="{{ route('properties.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition duration-200">
                            Add Property
                        </a>
                    @endif
                @endauth
            </div>
        </div>

        <!-- Search Filters -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form action="{{ route('search') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                    <input type="text" name="location" value="{{ request('location') }}" placeholder="Enter area or location" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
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
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                        Search
                    </button>
                </div>
            </form>
        </div>

        <!-- Banner Ad -->
        <x-ads placement="banner" size="large" />

        @if($properties->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($properties as $index => $property)
                @if($index == 3)
                    <!-- In-Content Ad after 3rd property -->
                    <div class="md:col-span-2 lg:col-span-3">
                        <x-ads placement="in-content" size="large" />
                    </div>
                @endif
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
        <div class="mt-8 flex justify-center">
            {{ $properties->links() }}
        </div>
        @else
        <!-- No Properties -->
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No properties found</h3>
            <p class="mt-1 text-sm text-gray-500">Try adjusting your search criteria.</p>
        </div>
        @endif
    </div>
</x-app-layout>